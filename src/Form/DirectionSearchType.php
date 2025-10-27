<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DirectionSearchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('nomDirection', TextType::class, [
                'required' => false,
                'label' => 'Nom de la Direction',
            ])
            ->add('typeDirection', ChoiceType::class, [
                'choices' => [
                    'Interne' => 'interne',
                    'Externe' => 'externe',
                ],
                'required' => false,
                'label' => 'Type de Direction',
                'placeholder' => 'Sélectionnez un type',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([]);
    }
}