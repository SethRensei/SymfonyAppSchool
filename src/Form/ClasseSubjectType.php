<?php

namespace App\Form;

use App\Entity\Classe;
use App\Entity\ClasseSubject;
use App\Entity\Staff;
use App\Entity\Subjects;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClasseSubjectType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('classe', EntityType::class, [
            'label' => 'Classe *', 
            'class' => Classe::class,
            'choice_label' => 'name',
            'query_builder' => fn(\Doctrine\ORM\EntityRepository $er) => $er->createQueryBuilder('c')
                ->orderBy('c.name', 'ASC')
        ])
        ->add('subject', EntityType::class, [
            'label' => 'Matière *',
            'class' => Subjects::class,
            'choice_label' => 'name',
            'query_builder' => fn(\Doctrine\ORM\EntityRepository $er) => $er->createQueryBuilder('s')
                ->orderBy('s.name', 'ASC')
        ])
            ->add('staff', EntityType::class, [
                    'label' => 'Prof',
                    'class' => Staff::class,
                    'required' => false,
                    'choice_label' => fn(Staff $staff) => $staff->getLastname() . " " . $staff->getFirstname(),
                    'query_builder' => fn(\Doctrine\ORM\EntityRepository $er) => $er->createQueryBuilder('s')
                        ->orderBy('s.lastname', 'ASC')
                ])
                ->add('coeff', IntegerType::class, [
                    'label' => 'Coef *',
                    'required' => false,
                    'attr' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClasseSubject::class,
        ]);
    }
}
