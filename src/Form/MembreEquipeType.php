<?php

namespace App\Form;

use App\Entity\MembreEquipe;
use App\Entity\Equipe;
use App\Entity\Fonction; // Assurez-vous d'importer l'entité Fonction
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

/**
 * Formulaire pour l'entité MembreEquipe.
 */
class MembreEquipeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Champ pour le nom
            ->add('nom', TextType::class, [
                'label' => 'Nom', // Nom du membre
                'attr' => [
                    'class' => 'form-control', // Classe CSS pour le champ
                    'placeholder' => 'Entrez le nom du membre', // Placeholder
                ],
            ])
            // Champ pour le prénom
            ->add('prenom', TextType::class, [
                'label' => 'Prénom', // Prénom du membre
                'attr' => [
                    'class' => 'form-control', // Classe CSS pour le champ
                    'placeholder' => 'Entrez le prénom du membre', // Placeholder
                ],
            ])
            // Champ pour l'équipe (liste déroulante)
            ->add('equipe', EntityType::class, [
                'class' => Equipe::class, // L'entité liée est Equipe
                'choice_label' => 'nomEquipe', // Affiche le nom de l'équipe
                'placeholder' => 'Sélectionnez une équipe', // Texte par défaut
                'label' => 'Équipe', // Étiquette pour le champ
                'attr' => [
                    'class' => 'form-control', // Classe CSS pour le champ
                ],
            ])
            // Champ pour la fonction (liste déroulante)
            ->add('fonction', EntityType::class, [
                'class' => Fonction::class, // L'entité liée est Fonction
                'choice_label' => 'nomF', // Affiche le nom de la fonction
                'placeholder' => 'Sélectionnez une fonction', // Texte par défaut
                'label' => 'Fonction', // Étiquette pour le champ
                'attr' => [
                    'class' => 'form-control', // Classe CSS pour le champ
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MembreEquipe::class, // L'entité associée au formulaire
        ]);
    }
}