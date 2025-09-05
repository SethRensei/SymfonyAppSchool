<?php

namespace App\Form;

use App\Entity\{Payment, SchoolYear};
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\{ChoiceType, MoneyType, TextType};
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'label' => 'Type de paiement *',
                'choices' => \App\Enum\STransaction::cases(),
                'choice_label' => fn($type) => ucfirst($type->label()),
                'choice_value' => fn(?\App\Enum\STransaction $type) => $type?->value
            ])
            ->add('amount', MoneyType::class, [
                'currency' => 'XAF',
                'label' => 'Montant *',
                'required' => false,
                'scale' => 2,
            ])
            ->add('period', TextType::class, [
                'label' => 'Période',
                'required' => false,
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
            'data_class' => Payment::class,
        ]);
    }
}
