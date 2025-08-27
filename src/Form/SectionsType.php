<?php

namespace App\Form;

use App\Entity\Sections;
use App\Enum\SectionType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class SectionsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom *',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le nom de la rubrique'
                ]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez une description pour la rubrique (optionnel)',
                    'rows' => 4
                ]
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Type *',
                'choices' => SectionType::cases(),
                'choice_label' => fn(?SectionType $type) => $type?->value,
                'attr' => [
                    'class' => 'form-control'
                ],
                'choice_value' => fn(?SectionType $type) => $type?->name
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sections::class,
        ]);
    }
}
