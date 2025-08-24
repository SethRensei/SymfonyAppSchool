<?php

namespace App\Form;

use App\Entity\Staff;
use App\Entity\StaffAndRoles;
use App\Entity\StaffRoles;
use App\Enum\Periodicity;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Choice;

class StaffAndRolesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('salary', MoneyType::class, [
                'currency' => 'XAF',
                'label' => 'Salaire',
                'required' => false,
                'scale' => 2,
            ])
            ->add('periodicity', ChoiceType::class, [
                'label' => 'Périodicité',
                'choices' => Periodicity::cases(),
                'choice_label' => fn(Periodicity $periodicity) => $periodicity->value,
                'choice_value' => fn(?Periodicity $periodicity) => $periodicity?->name,
            ])
            ->add('roles', EntityType::class, [
                'class' => StaffRoles::class,
                'choice_label' => 'name',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StaffAndRoles::class,
        ]);
    }
}
