<?php

namespace App\Form;

use App\Entity\Positionnement;
use App\Entity\Tache;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\EntityType;

class PositionnementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tache', EntityType::class, [
                'class' => Tache::class,
                'choice_label' => 'nomT', // Afficher le nom de la tâche
                'label' => 'Tâche associée',
            ])
            ->add('progression', NumberType::class, [
                'label' => 'Progression (%)',
                'scale' => 2,
                'attr' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 0.1,
                ],
            ])
            ->add('datePositionnement', DateType::class, [
                'label' => 'Date du Positionnement',
                'widget' => 'single_text',
            ])
            ->add('description', TextType::class, [
                'label' => 'Description',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Positionnement::class,
        ]);
    }
}
