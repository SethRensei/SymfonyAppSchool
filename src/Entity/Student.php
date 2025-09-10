<?php

namespace App\Entity;

use App\Enum\Gender;
use App\Repository\StudentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StudentRepository::class)]
#[UniqueEntity(fields: ['matricule'], message: 'Elève déjà inscrit.')]
#[UniqueEntity(fields: ['lastname', 'firstname'], message: 'Elève déjà inscrit.')]
#[UniqueEntity(fields: ['email'], message: 'Cet email existe déjà.')]
#[UniqueEntity(fields: ['phone_number'], message: 'Ce numéro de téléphone existe déjà.')]
class Student
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $matricule = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 120, maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $lastname = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 100, maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $firstname = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Assert\LessThanOrEqual("today", message: "La date de naissance ne peut pas être dans le futur.")]
    private ?\DateTime $birthday = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $birthplace = null;

    #[ORM\Column(enumType: Gender::class)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?Gender $gender = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nationality = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 200, maxMessage: 'L\'adresse ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $address = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 20, maxMessage: 'Le numéro de téléphone ne peut pas dépasser {{ limit }} caractères.')]
    #[Assert\Regex(
        pattern: '/^(?:\+)?[0-9 ]+$/',
        message: 'Format de numéro incorrect.'
    )]
    private ?string $phone_number = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $home_institution = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'L\'adresse email n\'est pas valide.')]
    private ?string $email = null;

    #[ORM\Column]
    private ?bool $is_orphan = false;

    #[ORM\ManyToOne(inversedBy: 'students')]
    private ?ParentStudent $his_parent = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $sector = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\ManyToOne(inversedBy: 'students')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?Classe $classe = null;

    /**
     * @var Collection<int, Payment>
     */
    #[ORM\OneToMany(targetEntity: Payment::class, mappedBy: 'student')]
    private Collection $payments;

    #[ORM\ManyToOne(inversedBy: 'students')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?Location $location = null;

    #[ORM\ManyToOne(inversedBy: 'students')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Un choix est obligatoire.')]
    private ?SchoolYear $school_year = null;

    /**
     * @var Collection<int, Note>
     */
    #[ORM\OneToMany(targetEntity: Note::class, mappedBy: 'student')]
    private Collection $notes;

    /**
     * @var Collection<int, ReportCard>
     */
    #[ORM\OneToMany(targetEntity: ReportCard::class, mappedBy: 'student')]
    private Collection $reportCards;

    public function __construct()
    {
        $this->is_orphan = false;
        $this->created_at = new \DateTimeImmutable();
        $this->payments = new ArrayCollection();
        $this->notes = new ArrayCollection();
        $this->reportCards = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatricule(): ?string
    {
        return $this->matricule;
    }

    public function setMatricule(?string $matricule): static
    {
        $this->matricule = strtoupper($matricule);
        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): static
    {
        $this->lastname = strtoupper($lastname);
        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): static
    {
        $this->firstname = ucwords($firstname);
        return $this;
    }

    public function getBirthday(): ?\DateTime
    {
        return $this->birthday;
    }

    public function setBirthday(?\DateTime $birthday): static
    {
        $this->birthday = $birthday;
        return $this;
    }

    public function getBirthplace(): ?string
    {
        return $this->birthplace;
    }

    public function setBirthplace(?string $birthplace): static
    {
        $this->birthplace = $birthplace;
        return $this;
    }

    public function getGender(): ?Gender
    {
        return $this->gender;
    }

    public function setGender(Gender $gender): static
    {
        $this->gender = $gender;
        return $this;
    }

    public function getNationality(): ?string
    {
        return $this->nationality;
    }

    public function setNationality(?string $nationality): static
    {
        $this->nationality = $nationality;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address;
        return $this;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phone_number;
    }

    public function setPhoneNumber(?string $phone_number): static
    {
        $this->phone_number = $phone_number;
        return $this;
    }

    public function getHomeInstitution(): ?string
    {
        return $this->home_institution;
    }

    public function setHomeInstitution(?string $home_institution): static
    {
        $this->home_institution = $home_institution;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function isOrphan(): ?bool
    {
        return $this->is_orphan;
    }

    public function setIsOrphan(?bool $is_orphan): static
    {
        $this->is_orphan = $is_orphan;
        return $this;
    }

    public function getHisParent(): ?ParentStudent
    {
        return $this->his_parent;
    }

    public function setHisParent(?ParentStudent $his_parent): static
    {
        $this->his_parent = $his_parent;
        return $this;
    }

    public function getSector(): ?string
    {
        return $this->sector;
    }

    public function setSector(?string $sector): static
    {
        $this->sector = $sector;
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

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function setClasse(?Classe $classe): static
    {
        $this->classe = $classe;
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
            $payment->setStudent($this);
        }

        return $this;
    }

    public function removePayment(Payment $payment): static
    {
        if ($this->payments->removeElement($payment)) {
            // set the owning side to null (unless already changed)
            if ($payment->getStudent() === $this) {
                $payment->setStudent(null);
            }
        }

        return $this;
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location): static
    {
        $this->location = $location;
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
            $note->setStudent($this);
        }

        return $this;
    }

    public function removeNote(Note $note): static
    {
        if ($this->notes->removeElement($note)) {
            // set the owning side to null (unless already changed)
            if ($note->getStudent() === $this) {
                $note->setStudent(null);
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
            $reportCard->setStudent($this);
        }

        return $this;
    }

    public function removeReportCard(ReportCard $reportCard): static
    {
        if ($this->reportCards->removeElement($reportCard)) {
            // set the owning side to null (unless already changed)
            if ($reportCard->getStudent() === $this) {
                $reportCard->setStudent(null);
            }
        }

        return $this;
    }

}
