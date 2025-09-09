<?php

namespace App\Form;

use App\DTO\EnrollmentDTO;
use App\Entity\Location;
use App\Enum\Gender;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\{ChoiceType, DateType, TextType};
use Symfony\Component\OptionsResolver\OptionsResolver;

class EnrollmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('lastname', TextType::class, [
                'label' => 'Nom *',
                'required' => false,
                'empty_data' => '',
            ])
            ->add('firstname', TextType::class, [
                'label' => 'Prénom *',
                'required' => false,
                'empty_data' => '',
            ])
            ->add('birthDate', DateType::class, [
                'label' => 'Date de naissance',
                'required' => false,
                'widget' => 'single_text',
                'empty_data' => '',
            ])
            ->add('gender', ChoiceType::class, [
                'label' => 'Sexe *',
                'choices' => Gender::cases(),
                'choice_label' => fn(Gender $gender) => $gender->label(),
                'choice_value' => fn(?Gender $gender) => $gender?->value,
                'placeholder' => 'Sélectionnez un sexe',
                'required' => false,
                'empty_data' => '',
            ])
            ->add('classe', ChoiceType::class, [
                'label' => 'Classe *',
                'placeholder' => 'Sélectionnez une classe',
                'required' => false,
                'choices' => [
                    'CP' => 'CP',
                    'CE1' => 'CE1',
                    'CE2' => 'CE2',
                    'CM1' => 'CM1',
                    'CM2' => 'CM2',
                    '6ème' => '6ème',
                    '5ème' => '5ème',
                    '4ème' => '4ème',
                    '3ème' => '3ème',
                    '2nde A' => '2nde A',
                    '2nde S' => '2nde S',
                    '1ère A' => '1ère A',
                    '1ère C' => '1ère C',
                    '1ère D' => '1ère D',
                    'Tle A' => 'Terminale A',
                    'Tle C' => 'Terminale C',
                    'Tle D' => 'Terminale D',
                ],
                'empty_data' => '',
            ])
            ->add('p_lastname', TextType::class, [
                'label' => 'Nom du parent *',
                'required' => false,
                'empty_data' => '',
            ])
            ->add('p_firstname', TextType::class, [
                'label' => 'Prénom *',
                'required' => false,
                'empty_data' => '',
            ])
            ->add('phone_number', TextType::class, [
                'label' => 'Tel *',
                'required' => false,
                'empty_data' => '',
            ])
            ->add('email', TextType::class, [
                'label' => 'E-mail *',
                'required' => false,
                'empty_data' => '',
            ])
            ->add('profession', TextType::class, [
                'label' => 'Profession',
                'required' => false,
                'empty_data' => '',
            ])
            ->add('location', EntityType::class, [
                'label' => 'Site *',
                'class' => Location::class,
                'required' => false,
                'choice_label' => fn(Location $location) => $location->getName() . ' - ' . $location->getAddress(),
                'placeholder' => 'Sélectionnez un site',
                'empty_data' => '',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EnrollmentDTO::class,
        ]);
    }
}
