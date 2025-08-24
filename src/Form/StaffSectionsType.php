<?php

namespace App\Form;

use App\Entity\Sections;
use App\Entity\Staff;
use App\Entity\StaffSections;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StaffSectionsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('amount', MoneyType::class, [
                'currency' => 'XAF',
                'label' => 'Montant',
                'required' => false,
                'scale' => 2,
            ])
            ->add('section', EntityType::class, [
                'class' => Sections::class,
                'choice_label' => fn(Sections $s) => strtoupper($s->getName()) . ' -> ' . strtoupper($s->getType()->value),
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StaffSections::class,
        ]);
    }
}
