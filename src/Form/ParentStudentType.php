<?php

namespace App\Form;

use App\Entity\ParentStudent;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ParentStudentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lastname', TextType::class, [
                'label' => 'Nom *',
                'required' => false,
                'attr' => ['placeholder' => 'Nom de famille']
            ])
            ->add('firstname', TextType::class, [
                'label' => 'Prénom *',
                'required' => false,
                'attr' => ['placeholder' => 'Prénom']
            ])
            ->add('address', TextType::class, [
                'label' => 'Adresse *',
                'required' => false,
                'attr' => ['placeholder' => 'Adresse']
            ])
            ->add('phone_number', TextType::class, [
                'label' => 'Téléphone *',
                'required' => false,
                'attr' => ['placeholder' => 'Numéro de téléphone']
            ])
            ->add('email', TextType::class, [
                'label' => 'Email',
                'required' => false,
                'attr' => ['placeholder' => 'Email']
            ])
            ->add('profession', TextType::class, [
                'label' => 'Profession',
                'required' => false,
                'attr' => ['placeholder' => 'Profession']
            ])
            ->add('emergency_contact', TextType::class, [
                'label' => 'Contact d\'urgence',
                'required' => false,
                'attr' => ['placeholder' => 'Contact d\'urgence']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ParentStudent::class,
        ]);
    }
}
