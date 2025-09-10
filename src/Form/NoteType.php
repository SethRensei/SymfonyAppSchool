<?php

namespace App\Form;

use App\Entity\ClasseSubject;
use App\Entity\Note;
use App\Entity\Student;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NoteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('homework', NumberType::class, [
                'required' => false,
                'label' => 'Devoir'
            ])
            ->add('departmental_duty', NumberType::class, [
                'required' => false,
                'label' => 'Devoir Dep'
            ])
            ->add('composition', NumberType::class, [
                'required' => false,
                'label' => 'Composition'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Note::class,
        ]);
    }
}
