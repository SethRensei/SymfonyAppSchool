<?php

namespace App\Form;

use App\Entity\Classe;
use App\Enum\{Category, Cycle};
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class ClasseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'required' => false,
            ])
            ->add('cycle', ChoiceType::class, [
                'choices' => Cycle::cases(),
                'choice_label' => fn(Cycle $cycle) => ucfirst($cycle->label()),
                'choice_value' => fn(?Cycle $cycle) => $cycle?->value
            ])
            ->add('category', ChoiceType::class, [
                'choices' => Category::cases(),
                'choice_label' => fn(Category $category) => ucfirst($category->label()),
                'choice_value' => fn(?Category $category) => $category?->value
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Classe::class,
        ]);
    }
}
