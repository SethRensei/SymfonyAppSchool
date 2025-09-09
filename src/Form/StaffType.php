<?php

namespace App\Form;

use App\Entity\Staff;
use App\Enum\Gender;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class StaffType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lastname', TextType::class, [
                'label' => 'Nom(s) *',
                'required' => false,
            ])
            ->add('firstname', TextType::class, [
                'label' => 'Prénom(s) *',
                'required' => false,
            ])
            ->add('imageFile', VichImageType::class, [
                'label' => 'Photo',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'Supprimer la photo'
            ])
            ->add('staffAndRoles', CollectionType::class, [
                'entry_type' => StaffAndRolesType::class,
                'entry_options' => ['label' => false],
                'label' => false,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
            ])
            ->add('staffSections', CollectionType::class, [
                'entry_type' => StaffSectionsType::class,
                'entry_options' => ['label' => false],
                'label' => false,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
            ])
            ->add('birthday', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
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
            ->add('phone_number_1', TextType::class, [
                'label' => 'Tel 1 *',
                'required' => false,
            ])
            ->add('phone_number_2', TextType::class, [
                'label' => 'Tel 2',
                'required' => false,
            ])
            ->add('email', TextType::class, [
                'label' => 'Email',
                'required' => false,
            ])
            ->add('marital_status', ChoiceType::class, [
                'label' => 'Statut matrimonial *',
                'choices' => [
                    'Célibataire' => 'Célibataire',
                    'Marié(e)' => 'Marié(e)',
                    'Divorcé(e)' => 'Divorcé(e)',
                    'Veuf(ve)' => 'Veuf(ve)',
                ],
            ])
            ->add('emc_name', TextType::class, [
                'label' => 'Nom & Prénom',
                'required' => false,
            ])
            ->add('emc_phone', TextType::class, [
                'label' => 'Téléphone',
                'required' => false,
            ])
            ->add('bank_name', TextType::class, [
                'label' => 'Nom de la Banque',
                'required' => false,
            ])
            ->add('bank_account', TextType::class, [
                'label' => 'No. du compte',
                'required' => false,
            ])
            ->add('bank_RIB', TextType::class, [
                'label' => 'RIB (Relevé d\'Identité Bancaire)',
                'required' => false,
            ])
            ->add('hiring_date', DateType::class, [
                'label' => 'Date de Recrutement',
                'required' => false,
                'data' => new \DateTimeImmutable(), // valeur par défaut : aujourd'hui
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Staff::class,
        ]);
    }
}
