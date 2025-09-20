<?php

namespace App\Entity;

use App\Repository\NoteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: NoteRepository::class)]
class Note
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'notes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Student $student = null;

    #[ORM\ManyToOne(inversedBy: 'notes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ClasseSubject $classeSubjects = null;

    #[ORM\Column]
    private ?float $homework = 0.0;

    #[ORM\Column]
    private ?float $departmental_duty = 0.0;

    #[ORM\Column]
    private ?float $composition = 0.0;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\ManyToOne(inversedBy: 'notes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ReportCard $reportCard = null;

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;
        return $this;
    }

    public function getClasseSubject(): ?ClasseSubject
    {
        return $this->classeSubjects;
    }

    public function setClasseSubject(?ClasseSubject $classeSubjects): static
    {
        $this->classeSubjects = $classeSubjects;
        return $this;
    }

    public function getHomework(): ?float
    {
        return $this->homework;
    }

    public function setHomework(?float $homework): static
    {
        $this->homework = $homework;
        return $this;
    }

    public function getDepartmentalDuty(): ?float
    {
        return $this->departmental_duty;
    }

    public function setDepartmentalDuty(?float $departmental_duty): static
    {
        $this->departmental_duty = $departmental_duty;
        return $this;
    }

    public function getComposition(): ?float
    {
        return $this->composition;
    }

    public function setComposition(?float $composition): static
    {
        $this->composition = $composition;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(?\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;
        return $this;
    }

    public function getReportCard(): ?ReportCard
    {
        return $this->reportCard;
    }

    public function setReportCard(?ReportCard $reportCard): static
    {
        $this->reportCard = $reportCard;
        return $this;
    }

    public function calculateAverage(): float
    {
        $sum = 0;
        $count = 0;

        if ($this->homework !== null) {
            $sum += $this->homework;
            $count++;
        }
        if ($this->departmental_duty !== null) {
            $sum += $this->departmental_duty;
            $count++;
        }

        if ($count === 0) {
            return 0.0; // éviter division par zéro
        }

        $c_moy = ($sum / $count);

        if ($this->composition !== null) {
            $g_moy = $c_moy + $this->composition;
        }

        // ⚠️ Si tu veux appliquer le coefficient de la matière :
        $coeff = $this->classeSubjects?->getCoeff() ?? 1;

        return round(($g_moy / 2) * $coeff, 2);
    }

}
