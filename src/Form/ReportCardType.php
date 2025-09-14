<?php

namespace App\Form;

use App\Entity\ReportCard;
use App\Entity\SchoolYear;
use App\Entity\Student;
use App\Enum\ExamEnum;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReportCardType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('notes', CollectionType::class, [
                'entry_type' => NoteType::class,
                'by_reference' => false
            ])
            ->add('exam_type', ChoiceType::class, [
                'label' => 'Examen *',
                'required' => false,
                'choices' => ExamEnum::cases(),
                'choice_label' => fn(ExamEnum $ex) => $ex->label(),
                'choice_value' => fn(?ExamEnum $ex) => $ex?->value,
                'placeholder' => "Choississez le type d'examen",
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ReportCard::class,
        ]);
    }
}
