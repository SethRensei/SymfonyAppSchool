<?php

namespace App\Form;

use App\Enum\Gender;
use App\Entity\{Classe, Location, ParentStudent, SchoolYear, Student};
use Symfony\Component\Form\AbstractType;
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
                'choice_label' => fn(Gender $gender) => $gender->label(),
                'choice_value' => fn(?Gender $gender) => $gender?->value,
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
                'query_builder' => fn(\Doctrine\ORM\EntityRepository $er) => $er->createQueryBuilder('ps')
                ->orderBy('ps.lastname', 'ASC')
                ->addOrderBy('ps.firstname', 'ASC'),
            ])
            ->add('classe', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => 'name',
                'label' => 'Classe *',
                'required' => false,
                'placeholder' => 'Sélectionnez une classe',
            ])
            ->add('location', EntityType::class, [
                'label' => 'Site *',
                'class' => Location::class,
                'required' => false,
                'choice_label' => fn(Location $location) => $location->getName() . ' - ' . $location->getAddress(),
                'placeholder' => 'Sélectionnez un site',
            ])
            ->add('school_year', EntityType::class, [
                'class' => SchoolYear::class,
                'required' => false,
                'choice_label' => 'label',
                'placeholder' => 'Choissez l\'année scolaire',
                'label' => 'Année scolaire *',
                'query_builder' => fn (\Doctrine\ORM\EntityRepository $er) => $er->createQueryBuilder('sy')
                        ->orderBy('sy.label', 'DESC'),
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
