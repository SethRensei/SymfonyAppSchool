<?php

namespace App\Form;

use App\Enum\Gender;
use App\Entity\Student;
use App\Entity\ParentStudent;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class StudentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lastname', TextType::class, [
                'label' => 'Nom *',
                'required' => false,
            ])
            ->add('firstname', TextType::class, [
                'label' => 'Prénom *',
                'required' => false,
            ])
            ->add('birthday', DateType::class, [
                'widget' => 'single_text',
                'label' => 'DDN',
                'required' => false,
            ])
            ->add('birthplace', TextType::class, [
                'label' => 'Lieu de naissance',
                'required' => false,
            ])
            ->add('gender', ChoiceType::class, [
                'label' => 'Sexe *',
                'choices' => Gender::cases(),
                'choice_label' => fn(Gender $gender) => $gender->value,
                'choice_value' => fn(?Gender $gender) => $gender?->name,
            ])
            ->add('nationality', TextType::class, [
                'label' => 'Nationalité',
                'required' => false,
            ])
            ->add('address', TextType::class, [
                'label' => 'Adresse *',
                'required' => false,
            ])
            ->add('phone_number', TextType::class, [
                'label' => 'N° Tel',
                'required' => false,
            ])
            ->add('home_institution', TextType::class, [
                'label' => 'Établissement d\'origine',
                'required' => false,
            ])
            ->add('email', TextType::class, [
                'label' => 'Email',
                'required' => false,
            ])
            ->add('is_orphan', CheckboxType::class, [
                'label' => 'orphelin?',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input',
                    'role' => 'switch'
                ],
                'label_attr' => ['class' => 'form-check-label']
            ])
            ->add('sector', TextType::class, [
                'label' => 'Secteur',
                'required' => false,
            ])
            ->add('his_parent', EntityType::class, [
                'label' => 'Parent',
                'required' => false,
                'class' => ParentStudent::class,
                'choice_label' => fn(ParentStudent $parent) => $parent->getLastname() . ' ' . $parent->getFirstname() . ' ' . $parent->getPhoneNumber(),
            ])
            ->add('enrollments', CollectionType::class, [
                'entry_type' => EnrollmentType::class,
                'entry_options' => ['label' => false],
                'label' => false,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Student::class,
        ]);
    }
}
