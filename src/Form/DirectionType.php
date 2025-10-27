<?php

namespace App\Form;

use App\Entity\Direction;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class DirectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomDirection', TextType::class, [
                'label' => 'Nom de la Direction',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le nom de la direction',
                ],
            ])
            ->add('typeDirection', ChoiceType::class, [
                'label' => 'Type de Direction',
                'choices' => [
                    'Interne' => 'interne',
                    'Externe' => 'externe',
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Direction::class,
        ]);
    }
}