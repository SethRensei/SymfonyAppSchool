<?php

namespace App\Entity;

use App\Repository\SchoolYearRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SchoolYearRepository::class)]
class SchoolYear
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 12, unique: true)]
    private ?string $label = null;

    #[ORM\Column(type: 'integer',unique: true)]
    private ?int $ongoing = 2;
    
    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    /**
     * @var Collection<int, Payment>
     */
    #[ORM\OneToMany(targetEntity: Payment::class, mappedBy: 'school_year')]
    private Collection $payments;

    /**
     * @var Collection<int, Student>
     */
    #[ORM\OneToMany(targetEntity: Student::class, mappedBy: 'school_year')]
    private Collection $students;

    /**
     * @var Collection<int, ReportCard>
     */
    #[ORM\OneToMany(targetEntity: ReportCard::class, mappedBy: 'school_year')]
    private Collection $reportCards;


    public function __construct()
    {
        $this->ongoing = 2;
        $this->created_at = new \DateTimeImmutable();
        $this->payments = new ArrayCollection();
        $this->students = new ArrayCollection();
        $this->reportCards = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): static
    {
        $this->label = $label;
        return $this;
    }

    public function getOngoing(): ?int
    {
        return $this->ongoing;
    }

    public function setOngoing(int $ongoing): static
    {
        $this->ongoing = $ongoing;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;
        return $this;
    }

    /**
     * @return Collection<int, Payment>
     */
    public function getPayments(): Collection
    {
        return $this->payments;
    }

    public function addPayment(Payment $payment): static
    {
        if (!$this->payments->contains($payment)) {
            $this->payments->add($payment);
            $payment->setSchoolYear($this);
        }

        return $this;
    }

    public function removePayment(Payment $payment): static
    {
        if ($this->payments->removeElement($payment)) {
            // set the owning side to null (unless already changed)
            if ($payment->getSchoolYear() === $this) {
                $payment->setSchoolYear(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Student>
     */
    public function getStudents(): Collection
    {
        return $this->students;
    }

    public function addStudent(Student $student): static
    {
        if (!$this->students->contains($student)) {
            $this->students->add($student);
            $student->setSchoolYear($this);
        }

        return $this;
    }

    public function removeStudent(Student $student): static
    {
        if ($this->students->removeElement($student)) {
            // set the owning side to null (unless already changed)
            if ($student->getSchoolYear() === $this) {
                $student->setSchoolYear(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ReportCard>
     */
    public function getReportCards(): Collection
    {
        return $this->reportCards;
    }

    public function addReportCard(ReportCard $reportCard): static
    {
        if (!$this->reportCards->contains($reportCard)) {
            $this->reportCards->add($reportCard);
            $reportCard->setSchoolYear($this);
        }

        return $this;
    }

    public function removeReportCard(ReportCard $reportCard): static
    {
        if ($this->reportCards->removeElement($reportCard)) {
            // set the owning side to null (unless already changed)
            if ($reportCard->getSchoolYear() === $this) {
                $reportCard->setSchoolYear(null);
            }
        }

        return $this;
    }

}
