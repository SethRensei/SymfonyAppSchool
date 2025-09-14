<?php

namespace App\Form;

use App\Entity\Note;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class NoteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('homework', NumberType::class, [
                'required' => false,
                'label' => false,
                'constraints' => [
                    new Assert\Positive(message: 'Ceci doit être un nombre positif.'),
                    new Assert\LessThanOrEqual(
                        value: 20,
                        message: 'La valeur ne doit pas dépasser 20.'
                    ),
                ]
            ])
            ->add('departmental_duty', NumberType::class, [
                'required' => false,
                'label' => false,
                'constraints' => [
                    new Assert\Positive(message: 'Ceci doit être un nombre positif.'),
                    new Assert\LessThanOrEqual(
                        value: 20,
                        message: 'La valeur ne doit pas dépasser 20.'
                    ),
                ]
            ])
            ->add('composition', NumberType::class, [
                'required' => false,
                'label' => false,
                'constraints' => [
                    new Assert\Positive(message: 'Ceci doit être un nombre positif.'),
                    new Assert\LessThanOrEqual(
                        value: 20,
                        message: 'La valeur ne doit pas dépasser 20.'
                    ),
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Note::class,
        ]);
    }
}
