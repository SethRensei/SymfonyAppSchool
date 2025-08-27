<?php

namespace App\Entity;

use App\Repository\EnrollmentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EnrollmentRepository::class)]
class Enrollment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'enrollments')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?Student $student = null;

    #[ORM\ManyToOne(inversedBy: 'enrollments')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?Classe $classe = null;

    #[ORM\ManyToOne(inversedBy: 'enrollments')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?SchoolYear $school_year = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Assert\Regex(
        pattern: '/^\d+(\.\d{1,2})?$/',
        message: 'Le montant doit être un nombre valide avec au maximum deux décimales.'
    )]
    private ?string $amount = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?bool $is_free = false;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?bool $is_new_enroll = false;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?\DateTime $date_enroll = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $reduction = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    public function __construct()
    {
        $this->is_free = false;
        $this->is_new_enroll = false;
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

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function setClasse(?Classe $classe): static
    {
        $this->classe = $classe;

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

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function setAmount(?string $amount): static
    {
        $this->amount = $amount;
        return $this;
    }

    public function isFree(): ?bool
    {
        return $this->is_free;
    }

    public function setIsFree(?bool $is_free): static
    {
        $this->is_free = $is_free;
        return $this;
    }

    public function isNewEnroll(): ?bool
    {
        return $this->is_new_enroll;
    }

    public function setIsNewEnroll(?bool $is_new_enroll): static
    {
        $this->is_new_enroll = $is_new_enroll;
        return $this;
    }

    public function getDateEnroll(): ?\DateTime
    {
        return $this->date_enroll;
    }

    public function setDateEnroll(?\DateTime $date_enroll): static
    {
        $this->date_enroll = $date_enroll;
        return $this;
    }

    public function getObservation(): ?string
    {
        return $this->observation;
    }

    public function setObservation(?string $observation): static
    {
        $this->observation = $observation;
        return $this;
    }

    public function getReduction(): ?string
    {
        return $this->reduction;
    }

    public function setReduction(?string $reduction): static
    {
        $this->reduction = $reduction;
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

}
