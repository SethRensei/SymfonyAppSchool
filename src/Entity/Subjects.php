<?php

namespace App\Entity;

use App\Repository\SubjectsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SubjectsRepository::class)]
#[UniqueEntity(fields: ['name'], message: 'Cette matière existe déjà.')]
class Subjects
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le nom de matière doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le nom de matière ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $name = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    /**
     * @var Collection<int, ClasseSubject>
     */
    #[ORM\OneToMany(targetEntity: ClasseSubject::class, mappedBy: 'subject', orphanRemoval: true)]
    private Collection $classeSubjects;

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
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
            $classeSubject->setSubject($this);
        }

        return $this;
    }

    public function removeClasseSubject(ClasseSubject $classeSubject): static
    {
        if ($this->classeSubjects->removeElement($classeSubject)) {
            // set the owning side to null (unless already changed)
            if ($classeSubject->getSubject() === $this) {
                $classeSubject->setSubject(null);
            }
        }

        return $this;
    }
}
