<?php

namespace App\Entity;

use App\Enum\{Category, Cycle};
use App\Repository\ClasseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClasseRepository::class)]
#[UniqueEntity(fields: ['name'], message: 'Cette classe existe déjà.')]
class Classe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le nom de la classe doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le nom de la classe ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $name = null;

    #[ORM\Column(enumType: Cycle::class)]
    private ?Cycle $cycle = null;

    #[ORM\Column(enumType: Category::class)]
    private ?Category $category = null;

    /**
     * @var Collection<int, Enrollment>
     */
    #[ORM\OneToMany(targetEntity: Enrollment::class, mappedBy: 'classe')]
    private Collection $enrollments;

    /**
     * @var Collection<int, ClasseSubject>
     */
    #[ORM\OneToMany(targetEntity: ClasseSubject::class, mappedBy: 'classe', orphanRemoval: true)]
    private Collection $classeSubjects;

    public function __construct()
    {
        $this->enrollments = new ArrayCollection();
        $this->classeSubjects = new ArrayCollection();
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

    public function getCycle(): ?Cycle
    {
        return $this->cycle;
    }

    public function setCycle(?Cycle $cycle): static
    {
        $this->cycle = $cycle;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    /**
     * @return Collection<int, Enrollment>
     */
    public function getEnrollments(): Collection
    {
        return $this->enrollments;
    }

    public function addEnrollment(Enrollment $enrollment): static
    {
        if (!$this->enrollments->contains($enrollment)) {
            $this->enrollments->add($enrollment);
            $enrollment->setClasse($this);
        }

        return $this;
    }

    public function removeEnrollment(Enrollment $enrollment): static
    {
        if ($this->enrollments->removeElement($enrollment)) {
            // set the owning side to null (unless already changed)
            if ($enrollment->getClasse() === $this) {
                $enrollment->setClasse(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ClasseSubject>
     */
    public function getClasseSubjects(): Collection
    {
        return $this->classeSubjects;
    }

    public function addClasseSubject(ClasseSubject $classeSubject): static
    {
        if (!$this->classeSubjects->contains($classeSubject)) {
            $this->classeSubjects->add($classeSubject);
            $classeSubject->setClasse($this);
        }

        return $this;
    }

    public function removeClasseSubject(ClasseSubject $classeSubject): static
    {
        if ($this->classeSubjects->removeElement($classeSubject)) {
            // set the owning side to null (unless already changed)
            if ($classeSubject->getClasse() === $this) {
                $classeSubject->setClasse(null);
            }
        }

        return $this;
    }
}
