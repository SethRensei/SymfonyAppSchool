<?php

namespace App\Entity;

use App\Repository\ClasseSubjectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClasseSubjectRepository::class)]
#[UniqueEntity(fields: ['classe', 'subject'], message: 'Matière déjà associée à la classe.')]
class ClasseSubject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'classeSubjects')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?Classe $classe = null;

    #[ORM\ManyToOne(inversedBy: 'classeSubjects')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?Subjects $subject = null;

    #[ORM\ManyToOne(inversedBy: 'classeSubjects')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Staff $staff = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Positive(message: 'Le coefficient doit être un nombre positif.')]
    #[Assert\Type(type: 'integer', message: 'Le coefficient doit être un nombre entier.')]
    private ?int $coeff = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    /**
     * @var Collection<int, Note>
     */
    #[ORM\OneToMany(targetEntity: Note::class, mappedBy: 'classe_subject')]
    private Collection $notes;

    public function __construct() {
        $this->created_at = new \DateTimeImmutable();
        $this->notes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getSubject(): ?Subjects
    {
        return $this->subject;
    }

    public function setSubject(?Subjects $subject): static
    {
        $this->subject = $subject;
        return $this;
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

    public function getCoeff(): ?int
    {
        return $this->coeff;
    }

    public function setCoeff(?int $coeff): static
    {
        $this->coeff = $coeff;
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
            $note->setClasseSubject($this);
        }

        return $this;
    }

    public function removeNote(Note $note): static
    {
        if ($this->notes->removeElement($note)) {
            // set the owning side to null (unless already changed)
            if ($note->getClasseSubject() === $this) {
                $note->setClasseSubject(null);
            }
        }

        return $this;
    }
}
