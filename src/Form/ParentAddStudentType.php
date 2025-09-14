<?php

namespace App\Form;

use App\Enum\Gender;
use App\Entity\{Classe, Location, SchoolYear, Student};
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\{CheckboxType, ChoiceType, DateType, TextType};

class ParentAddStudentType extends AbstractType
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
                'required' => false,
                'placeholder' => 'Choissez le sexe',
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
            ->add('sector', TextType::class, [
                'label' => 'Secteur',
                'required' => false,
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
                'placeholder' => 'Sélectionnez le site',
            ])
            ->add('school_year', EntityType::class, [
                'class' => SchoolYear::class,
                'choice_label' => 'label',
                'required' => false,
                'placeholder' => 'Choissez l\'année scolaire',
                'label' => 'Année scolaire *',
                'query_builder' => function (\Doctrine\ORM\EntityRepository $er) {
                    return $er->createQueryBuilder('sy')
                        ->orderBy('sy.label', 'DESC');
                },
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
