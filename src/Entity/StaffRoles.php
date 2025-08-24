<?php

namespace App\Entity;

use App\Repository\StaffRolesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StaffRolesRepository::class)]
#[UniqueEntity(fields: ['name'], message: 'Cette fonction existe déjà.')]
class StaffRoles
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le nom de la fonction doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le nom de la fonction ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(min: 5, max: 200, minMessage: 'La description doit contenir au moins {{ limit }} caractères.', maxMessage: 'La description ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    /**
     * @var Collection<int, StaffAndRoles>
     */
    #[ORM\OneToMany(targetEntity: StaffAndRoles::class, mappedBy: 'roles', orphanRemoval: true)]
    private Collection $staffAndRoles;

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
        $this->staffAndRoles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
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

    /**
     * @return Collection<int, StaffAndRoles>
     */
    public function getStaffAndRoles(): Collection
    {
        return $this->staffAndRoles;
    }

    public function addStaffAndRole(StaffAndRoles $staffAndRole): static
    {
        if (!$this->staffAndRoles->contains($staffAndRole)) {
            $this->staffAndRoles->add($staffAndRole);
            $staffAndRole->setRoles($this);
        }

        return $this;
    }

    public function removeStaffAndRole(StaffAndRoles $staffAndRole): static
    {
        if ($this->staffAndRoles->removeElement($staffAndRole)) {
            // set the owning side to null (unless already changed)
            if ($staffAndRole->getRoles() === $this) {
                $staffAndRole->setRoles(null);
            }
        }

        return $this;
    }
}
