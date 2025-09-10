<?php

namespace App\Service;

use App\Entity\{Note, ReportCard, Student};
use Doctrine\ORM\EntityManagerInterface;

class ReportCardService
{
    public function __construct(
        private EntityManagerInterface $em,
    ){}

    public function createOrLoad(Student $student): ReportCard
    {
        $repo = $this->em->getRepository(ReportCard::class);

        $report_card = $repo->findOneBy(['student' => 'student']);

        if (!$report_card) {
            $report_card = new ReportCard();
            $report_card->setStudent($student)
            ->setSchoolYear($student->getSchoolYear());

            foreach ($student->getClasse()->getClasseSubjects() as $classe_subj) {
                $note = (new Note)->setStudent($student)
                ->setClasseSubject($classe_subj);
                $report_card->addNote($note);
            }
        }
        return $report_card;
    }
}
