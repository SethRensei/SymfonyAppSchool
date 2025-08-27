<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use App\Entity\{Classe, Enrollment, SchoolYear};
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\FormEvents;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormEvent;

class EnrollmentType extends AbstractType
{
    public function __construct(
        private EntityManagerInterface $em
    ){}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('amount', MoneyType::class, [
                'currency' => 'XAF',
                'label' => 'Montant',
                'required' => false,
                'scale' => 2,
            ])
            ->add('is_free', CheckboxType::class, [
                'label' => 'Elève gratuit?',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input',
                    'role' => 'switch'
                ],
                'label_attr' => ['class' => 'form-check-label']
            ])
            ->add('is_new_enroll', CheckboxType::class, [
                'label' => 'Inscription/ Réinscription',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input',
                    'role' => 'switch'
                ],
                'label_attr' => ['class' => 'form-check-label']
            ])
            ->add('date_enroll', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date (Ins./Réins.) *',
            ])
            ->add('observation', TextareaType::class, [
                'label' => 'Observation',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => "Ajoutez des notes à propos de l'étudiant. Par exemple une maladie, un comportement quelconque...",
                    'rows' => 3
                ]
            ])
            ->add('reduction', TextType::class, [
                'label' => 'Réduction',
                'required' => false,
            ])
            ->add('classe', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => 'name',
                'label' => 'Classe *',
            ])
            ->add('school_year', EntityType::class, [
                'class' => SchoolYear::class,
                'choice_label' => 'label',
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
            'data_class' => Enrollment::class,
        ]);
    }
}
