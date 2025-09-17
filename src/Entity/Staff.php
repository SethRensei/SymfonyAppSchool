<?php

namespace App\Entity;

use App\Enum\Gender;
use App\Repository\StaffRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: StaffRepository::class)]
#[UniqueEntity(fields: ['lastname', 'firstname'], message: 'Il existe déjà un membre du personnel avec ce nom et ce prénom.')]
#[UniqueEntity(fields: ['email'], message: 'Cet email existe déjà.')]
#[UniqueEntity(fields: ['phone_number_1'], message: 'Ce numéro de téléphone existe déjà.')]
#[UniqueEntity(fields: ['phone_number_2'], message: 'Ce numéro de téléphone existe déjà.')]
#[Vich\Uploadable]
class Staff
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 120, maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $lastname = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 100, maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $firstname = null;

    #[Vich\UploadableField(mapping: 'staff_images', fileNameProperty: 'photo')]
    #[Assert\File(
        maxSize: '3M',
        maxSizeMessage: 'L\'image ne doit pas dépasser {{ limit }}Mo.',
        mimeTypes: ['image/jpeg', 'image/png', 'image/gif'],
        mimeTypesMessage: 'Veuillez télécharger une image valide {{ types }}.'
    )]
    private ?File $imageFile = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Assert\LessThanOrEqual("today", message: "La date de naissance ne peut pas être dans le futur.")]
    private ?\DateTime $birthday = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $birthplace = null;

    #[ORM\Column(enumType: Gender::class)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?Gender $gender = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nationality = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 200, maxMessage: 'L\'adresse ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $address = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 20, maxMessage: 'Le numéro de téléphone ne peut pas dépasser {{ limit }} caractères.')]
    #[Assert\Regex(
        pattern: '/^(?:\+)?[0-9 ]+$/',
        message: 'Format de numéro incorrect.'
    )]
    private ?string $phone_number_1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 20, maxMessage: 'Le numéro de téléphone ne peut pas dépasser {{ limit }} caractères.')]
    #[Assert\Regex(
        pattern: '/^(?:\+)?[0-9 ]+$/',
        message: 'Format de numéro incorrect.'
    )]
    private ?string $phone_number_2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'L\'adresse email n\'est pas valide.')]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?string $marital_status = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $emc_name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $emc_phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bank_name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bank_account = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bank_RIB = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Assert\LessThanOrEqual("today", message: "La date de recrutement ne peut pas être dans le futur.")]
    private ?\DateTime $hiring_date = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;
    
    #[ORM\Column]
    private ?\DateTimeImmutable $updated_at = null;

    /**
     * @var Collection<int, StaffSections>
     */
    #[ORM\OneToMany(targetEntity: StaffSections::class, mappedBy: 'staff', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $staffSections;

    /**
     * @var Collection<int, StaffAndRoles>
     */
    #[ORM\OneToMany(targetEntity: StaffAndRoles::class, mappedBy: 'staff', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $staffAndRoles;

    /**
     * @var Collection<int, ClasseSubject>
     */
    #[ORM\OneToMany(targetEntity: ClasseSubject::class, mappedBy: 'staff')]
    private Collection $classeSubjects;


    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
        $this->updated_at = new \DateTimeImmutable();
        $this->staffSections = new ArrayCollection();
        $this->staffAndRoles = new ArrayCollection();
        $this->classeSubjects = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    /**
     *
     * @param File|\Symfony\Component\HttpFoundation\File\UploadedFile|null $imageFile
     */
    public function setImageFile(?File $imageFile = null): void
    {
        $this->imageFile = $imageFile;

        if (null !== $imageFile) {
            $this->updated_at = new \DateTimeImmutable();
        }
    }

    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;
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

    public function setGender(?Gender $gender): static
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

    public function getPhoneNumber1(): ?string
    {
        return $this->phone_number_1;
    }

    public function setPhoneNumber1(?string $phone_number_1): static
    {
        $this->phone_number_1 = $phone_number_1;
        return $this;
    }

    public function getPhoneNumber2(): ?string
    {
        return $this->phone_number_2;
    }

    public function setPhoneNumber2(?string $phone_number_2): static
    {
        $this->phone_number_2 = $phone_number_2;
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

    public function getMaritalStatus(): ?string
    {
        return $this->marital_status;
    }

    public function setMaritalStatus(?string $marital_status): static
    {
        $this->marital_status = $marital_status;
        return $this;
    }

    public function getEmcName(): ?string
    {
        return $this->emc_name;
    }

    public function setEmcName(?string $emc_name): static
    {
        $this->emc_name = $emc_name;
        return $this;
    }

    public function getEmcPhone(): ?string
    {
        return $this->emc_phone;
    }

    public function setEmcPhone(?string $emc_phone): static
    {
        $this->emc_phone = $emc_phone;
        return $this;
    }

    public function getBankName(): ?string
    {
        return $this->bank_name;
    }

    public function setBankName(?string $bank_name): static
    {
        $this->bank_name = $bank_name;
        return $this;
    }

    public function getBankAccount(): ?string
    {
        return $this->bank_account;
    }

    public function setBankAccount(?string $bank_account): static
    {
        $this->bank_account = $bank_account;
        return $this;
    }

    public function getBankRIB(): ?string
    {
        return $this->bank_RIB;
    }

    public function setBankRIB(?string $bank_RIB): static
    {
        $this->bank_RIB = $bank_RIB;
        return $this;
    }

    public function getHiringDate(): ?\DateTime
    {
        return $this->hiring_date;
    }

    public function setHiringDate(?\DateTime $hiring_date): static
    {
        $this->hiring_date = $hiring_date;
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

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(\DateTimeImmutable $updated_at): static
    {
        $this->updated_at = $updated_at;
        return $this;
    }

    /**
     * @return Collection<int, StaffSections>
     */
    public function getStaffSections(): Collection
    {
        return $this->staffSections;
    }

    public function addStaffSection(StaffSections $staffSection): static
    {
        if (!$this->staffSections->contains($staffSection)) {
            $this->staffSections->add($staffSection);
            $staffSection->setStaff($this);
        }

        return $this;
    }

    public function removeStaffSection(StaffSections $staffSection): static
    {
        if ($this->staffSections->removeElement($staffSection)) {
            // set the owning side to null (unless already changed)
            if ($staffSection->getStaff() === $this) {
                $staffSection->setStaff(null);
            }
        }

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
            $staffAndRole->setStaff($this);
        }

        return $this;
    }

    public function removeStaffAndRole(StaffAndRoles $staffAndRole): static
    {
        if ($this->staffAndRoles->removeElement($staffAndRole)) {
            // set the owning side to null (unless already changed)
            if ($staffAndRole->getStaff() === $this) {
                $staffAndRole->setStaff(null);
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
            $classeSubject->setStaff($this);
        }

        return $this;
    }

    public function removeClasseSubject(ClasseSubject $classeSubject): static
    {
        if ($this->classeSubjects->removeElement($classeSubject)) {
            // set the owning side to null (unless already changed)
            if ($classeSubject->getStaff() === $this) {
                $classeSubject->setStaff(null);
            }
        }

        return $this;
    }

}
