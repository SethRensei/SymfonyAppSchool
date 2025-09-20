<?php

namespace App\Entity;

use App\Repository\ReportCardRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use \App\Enum\ExamEnum;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: ReportCardRepository::class)]
#[UniqueEntity(fields: ['student', 'school_year', 'exam_type'], message: "Ce bulletin de note a déjà été enregistré.")]
class ReportCard
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'reportCards')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Student $student = null;

    #[ORM\ManyToOne(inversedBy: 'reportCards')]
    #[ORM\JoinColumn(nullable: false)]
    private ?SchoolYear $school_year = null;

    /**
     * @var Collection<int, Note>
     */
    #[ORM\OneToMany(targetEntity: Note::class, mappedBy: 'reportCard', cascade: ['persist', 'remove'])]
    private Collection $notes;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(enumType: ExamEnum::class)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?ExamEnum $exam_type = null;
    
    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
        $this->notes = new ArrayCollection();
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

    public function getSchoolYear(): ?SchoolYear
    {
        return $this->school_year;
    }

    public function setSchoolYear(?SchoolYear $school_year): static
    {
        $this->school_year = $school_year;
        return $this;
    }

    /**
     * @return Collection<int, Note>
     */
    public function getNotes(): Collection
    {
        return $this->notes;
    }

    public function addNote(Note $note): static
    {
        if (!$this->notes->contains($note)) {
            $this->notes->add($note);
            $note->setReportCard($this);
        }

        return $this;
    }

    public function removeNote(Note $note): static
    {
        if ($this->notes->removeElement($note)) {
            // set the owning side to null (unless already changed)
            if ($note->getReportCard() === $this) {
                $note->setReportCard(null);
            }
        }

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

    public function getExamType(): ?ExamEnum
    {
        return $this->exam_type;
    }

    public function setExamType(?ExamEnum $exam_type): static
    {
        $this->exam_type = $exam_type;
        return $this;
    }

    public function calculateGeneralAverage(): float
    {
        $sum = 0;
        $coeffSum = 0;

        foreach ($this->getNotes() as $note) {
            $coeff = $note->getClasseSubject()?->getCoeff() ?? 1;
            $sum += $note->calculateAverage(); // déjà pondéré par coeff
            $coeffSum += $coeff;
        }

        return $coeffSum > 0 ? round($sum / $coeffSum, 2) : 0.0;
    }

}
