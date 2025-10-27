<?php

namespace App\Form;

use App\Entity\Projet;
use App\Entity\Statut;
use App\Entity\Categorie;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjetType extends AbstractType
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        // Récupérer le statut "En cours" par défaut
        $defaultStatut = $this->entityManager->getRepository(Statut::class)->findOneBy(['libelleS' => 'En cours']);

        $builder
            ->add('nomP', TextType::class, [
                'label' => 'Nom du projet',
                'attr' => [
                    'placeholder' => 'Entrez le nom du projet'
                ]
            ])
            ->add('description', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'placeholder' => 'Description du projet',
                    'rows' => 5
                ]
            ])
            ->add('duree', NumberType::class, [
                'required' => false,
                'label' => 'Durée en jours',
                'html5' => true,
                'attr' => [
                    'placeholder' => 'Saisissez la durée en jours',
                    'min' => 0,
                    'step' => 1
                ],
                'scale' => 0 // Force un nombre entier
            ])
            ->add('dateDebut', DateType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'html5' => true,
                'label' => 'Date de début',
                'attr' => [
                    'class' => 'datepicker'
                ]
            ])
            ->add('dateFin', DateType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'html5' => true,
                'label' => 'Date de fin',
                'attr' => [
                    'class' => 'datepicker'
                ]
            ])
            ->add('statut', EntityType::class, [
                'class' => Statut::class,
                'choice_label' => 'libelleS',
                'label' => 'Statut',
                'placeholder' => 'Sélectionnez un statut',
                'data' => $defaultStatut, // Définir "En cours" par défaut
            ])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'libelleC',
                'label' => 'Catégorie',
                'placeholder' => 'Sélectionnez une catégorie'
            ])
            ->add('avancement', NumberType::class, [
                'label' => 'Avancement (%)',
                'html5' => true,
                'attr' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 0.1
                ],
                'scale' => 1
            ]);

        // Écouteur pour changer le statut à "Terminé" si avancement = 100
        $builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event) {
            $data = $event->getData();
            $form = $event->getForm();

            if (isset($data['avancement']) && (float)$data['avancement'] >= 100) {
                $statutTermine = $this->entityManager->getRepository(Statut::class)->findOneBy(['libelleS' => 'Terminé']);
                if ($statutTermine) {
                    $data['statut'] = (string)$statutTermine->getId();
                    $event->setData($data);
                }
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Projet::class,
        ]);
    }
}