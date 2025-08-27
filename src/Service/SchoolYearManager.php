<?php

namespace App\Service;

use App\Entity\SchoolYear;
use App\Repository\SchoolYearRepository;
use Doctrine\ORM\EntityManagerInterface;

class SchoolYearManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private SchoolYearRepository $rep
    ) {}

    public function newSchoolYear(): ?SchoolYear
    {
        $lastSchoolYear = $this->rep->lastSchoolYear();
        if (!$lastSchoolYear) {
            $start = (int) date('Y');
            $end = $start + 1;
            $label = "$start-$end";
            $ongoing = 2;
        } else {
            [$start, $end] = explode('-', $lastSchoolYear->getLabel());
            $start = (int) $end;
            $end = $start + 1;
            $label = "$start-$end";
            $ongoing = $lastSchoolYear->getOngoing() + 2;
        }
        // Vérification de la limite d'année
        if ($start > (int)date('Y')) {
            throw new \RuntimeException("Impossible d'ouvrir une année scolaire avec une date de début supérieure à " . (int)date('Y'));
        }

        $schoolYear = new SchoolYear();
        $schoolYear->setLabel($label);
        $schoolYear->setOngoing($ongoing);
        $this->em->persist($schoolYear);
        $this->em->flush();

        return $schoolYear;
    }
}
