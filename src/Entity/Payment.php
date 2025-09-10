<?php

namespace App\Entity;

use App\Enum\STransaction;
use App\Repository\PaymentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PaymentRepository::class)]
#[UniqueEntity(fields: ['student', 'school_year', 'type', 'period'], message: 'Un paiement avec ces informations existe déjà.')]
class Payment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'payments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Student $student = null;

    #[ORM\ManyToOne(inversedBy: 'payments')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?SchoolYear $school_year = null;

    #[ORM\Column(enumType: STransaction::class)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?STransaction $type = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'Le montant est obligatoire.')]
    #[Assert\Positive(message: 'Le montant doit être positif.')]
    #[Assert\Regex(
        pattern: '/^\d+(\.\d{1,2})?$/',
        message: 'Le montant doit être un nombre valide avec au maximum deux décimales.'
    )]
    private ?string $amount = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $period = null;

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
    }

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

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

    public function getType(): ?STransaction
    {
        return $this->type;
    }

    public function setType(?STransaction $type): static
    {
        $this->type = $type;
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

    public function getPeriod(): ?string
    {
        return $this->period;
    }

    public function setPeriod(?string $period): static
    {
        $this->period = $period;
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
