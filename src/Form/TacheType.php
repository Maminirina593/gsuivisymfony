<?php
namespace App\Form;

use App\Entity\Tache;
use App\Entity\Individu;
use App\Entity\Equipe;
use App\Entity\Direction;
use App\Entity\Statut;
use App\Entity\Projet;
use App\Enum\ExecutionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;

class TacheType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var EntityManagerInterface $entityManager */
        $entityManager = $options['em'];

        // Récupérer le statut "En cours" depuis la base
        $statutEnCours = $entityManager->getRepository(Statut::class)->findOneBy(['libelleS' => 'En cours']);

        $builder
            ->add('projet', EntityType::class, [
                'class' => Projet::class,
                'choice_label' => 'nomP',
                'label' => 'Nom du Projet',
                'placeholder' => 'Sélectionner un projet',
                'required' => false,
            ])
            ->add('nomT', TextType::class, [
                'label' => 'Nom de la Tâche',
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la tâche est obligatoire.'])
                ]
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (en jours)',
                'attr' => ['min' => 1],
                'required' => false,
            ])
            ->add('dateDebut', DateType::class, [
                'label' => 'Date de Début',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('dateFin', DateType::class, [
                'label' => 'Date de Fin',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('typeDirectionFilter', ChoiceType::class, [
                'label' => 'Type de Direction',
                'choices' => [
                    'Interne' => 'interne',
                    'Externe' => 'externe',
                ],
                'expanded' => true,
                'multiple' => false,
                'mapped' => false,
                'required' => true,
            ])
            ->add('direction', EntityType::class, [
                'class' => Direction::class,
                'choice_label' => 'nomDirection',
                'label' => 'Nom de la Direction',
                'placeholder' => 'Sélectionner une direction',
                'required' => true,
            ])
            ->add('execution', EnumType::class, [
                'class' => ExecutionType::class,
                'label' => 'Exécution',
                'choice_label' => fn($choice) => ucfirst($choice->value),
                'expanded' => true,
                'multiple' => false,
                'constraints' => [
                    new NotBlank(['message' => 'Le type d\'exécution est obligatoire.'])
                ]
            ])


            ->add('statut', EntityType::class, [
                'class' => Statut::class,
                'choice_label' => 'libelleS',
                'label' => 'Statut',
                'placeholder' => 'Sélectionner un statut',
                'required' => false,
                'data' => $statutEnCours, // Valeur par défaut ici
            ])
            ->add('complexite', ChoiceType::class, [
                'label' => 'Complexité',
                'choices' => [
                    'Faible' => 'faible',
                    'Moyenne' => 'moyenne',
                    'Élevée' => 'élevée',
                ],
                'placeholder' => 'Sélectionner une complexité',
                'required' => false,
            ])
            
            ->add('avancement', RangeType::class, [
                'label' => 'Avancement (%)',
                'attr' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 1,
                ],
                'required' => false,
                'data' => 0, // Valeur par défaut à 0
            ]);

        // Gestion dynamique du champ executor
        $formModifier = function (FormEvent $event) use ($entityManager) {
            $form = $event->getForm();
            $data = $event->getData();

            $executionType = null;
            if (is_array($data)) {
                $executionType = $data['execution'] ?? null;
            } elseif ($data instanceof Tache) {
                $executionType = $data->getExecution()?->value;
            }

            $choices = [];
            if ($executionType === ExecutionType::INDIVIDU->value) {
                $individus = $entityManager->getRepository(Individu::class)->findAll();
                foreach ($individus as $individu) {
                    $choices[$individu->getFullName()] = $individu->getId();
                }
            } elseif ($executionType === ExecutionType::EQUIPE->value) {
                $equipes = $entityManager->getRepository(Equipe::class)->findAll();
                foreach ($equipes as $equipe) {
                    $choices[$equipe->getNomEquipe()] = $equipe->getId();
                }
            }

            $form->add('executor', ChoiceType::class, [
                'label' => 'Exécuteur',
                'placeholder' => 'Sélectionner un exécuteur',
                'choices' => $choices,
                'mapped' => false,
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner un exécuteur.'])
                ]
            ]);
        };

        $builder->addEventListener(FormEvents::PRE_SET_DATA, $formModifier);
        $builder->addEventListener(FormEvents::PRE_SUBMIT, $formModifier);

        // Affecter l’exécuteur à l’entité Tache après soumission
        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) use ($entityManager) {
            /** @var Tache $tache */
            $tache = $event->getData();
            $form = $event->getForm();

            $executorId = $form->get('executor')->getData();
            $executionType = $tache->getExecution();

            if ($executorId && $executionType === ExecutionType::INDIVIDU) {
                $individu = $entityManager->getRepository(Individu::class)->find($executorId);
                $tache->addIndividu($individu);
                $tache->setEquipe(null);
            } elseif ($executorId && $executionType === ExecutionType::EQUIPE) {
                $equipe = $entityManager->getRepository(Equipe::class)->find($executorId);
                $tache->setEquipe($equipe);

                foreach ($tache->getIndividus() as $indivindu) {
                    $tache->removeIndividu($indivindu);
                }
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Tache::class,
            'em' => null,
            'validation_groups' => ['Default', 'execution'],
        ]);

        $resolver->setRequired('em');
    }
}
