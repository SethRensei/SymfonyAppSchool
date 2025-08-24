<?php

namespace App\Entity;

use App\Enum\Periodicity;
use App\Repository\StaffAndRolesRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StaffAndRolesRepository::class)]
#[UniqueEntity(fields: ['staff', 'roles'], message: 'Ce personnel dispose déjà cette fonction.')]
class StaffAndRoles
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'staffAndRoles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Staff $staff = null;

    #[ORM\ManyToOne(inversedBy: 'staffAndRoles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?StaffRoles $roles = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'Le salaire est obligatoire.')]
    #[Assert\Positive(message: 'Le salaire doit être positif.')]
    #[Assert\Regex(
        pattern: '/^\d+(\.\d{1,2})?$/',
        message: 'Le salaire doit être un nombre valide avec au maximum deux décimales.'
    )]
    private ?string $salary = null;

    #[ORM\Column(nullable: true, enumType: Periodicity::class)]
    private ?Periodicity $periodicity = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStaff(): ?Staff
    {
        return $this->staff;
    }

    public function setStaff(?Staff $staff): static
    {
        $this->staff = $staff;

        return $this;
    }

    public function getRoles(): ?StaffRoles
    {
        return $this->roles;
    }

    public function setRoles(?StaffRoles $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getSalary(): ?string
    {
        return $this->salary;
    }

    public function setSalary(string $salary): static
    {
        $this->salary = $salary;

        return $this;
    }

    public function getPeriodicity(): ?Periodicity
    {
        return $this->periodicity;
    }

    public function setPeriodicity(?Periodicity $periodicity): static
    {
        $this->periodicity = $periodicity;

        return $this;
    }
}
