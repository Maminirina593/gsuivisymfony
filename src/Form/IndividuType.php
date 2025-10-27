<?php

namespace App\Form;

use App\Entity\Individu;
use App\Entity\Fonction;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class IndividuType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            // Champ pour le nom
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'attr' => [
                    'placeholder' => 'Entrez le nom de l\'individu',
                ],
            ])

            // Champ pour le prénom
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'attr' => [
                    'placeholder' => 'Entrez le prénom de l\'individu',
                ],
            ])

            // Champ pour la fonction (liste déroulante)
            ->add('fonction', EntityType::class, [
                'label' => 'Fonction',
                'class' => Fonction::class, // Entité cible
                'choice_label' => 'nomF', // Champ à afficher dans la liste déroulante
                'placeholder' => 'Sélectionnez une fonction', // Texte par défaut
                'attr' => [
                    'class' => 'form-control', // Classe CSS optionnelle
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Individu::class, // Entité associée au formulaire
        ]);
    }
}