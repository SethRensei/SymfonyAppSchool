<?php

namespace App\Form;

use App\DTO\ContactDTO;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'empty_data' => '',
                'label' => 'Nom *',
                'required' => false,
            ])
            ->add('email', TextType::class, [
                'empty_data' => '',
                'label' => 'Email *',
                'required' => false,
            ])
            ->add('subject', TextType::class, [
                'empty_data' => '',
                'label' => 'Sujet *',
                'required' => false,
            ])
            ->add('phone', TextType::class, [
                'empty_data' => '',
                'label' => 'N° Tel *',
                'required' => false,
            ])
            ->add('message', TextareaType::class, [
                'empty_data' => '',
                'label' => 'Votre message *',
                'required' => false,
                'attr' => [
                    'rows' => 5
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContactDTO::class,
        ]);
    }
}
