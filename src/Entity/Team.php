<?php

namespace App\Entity;

use App\Repository\TeamRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: TeamRepository::class)]
#[UniqueEntity(fields: ['fullname'], message: 'Membre déjà ajouté.')]
#[UniqueEntity(fields: ['position'], message: 'Position déjà occupée.')]
#[UniqueEntity(fields: ['fullname', 's_role'], message: 'Membre déjà ajouté.')]
#[Vich\Uploadable]
class Team
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 150, maxMessage: 'Le nom complet ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $fullname = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[Vich\UploadableField(mapping: 'team_images', fileNameProperty: 'photo')]
    #[Assert\File(
        maxSize: '3M',
        maxSizeMessage: 'L\'image ne doit pas dépasser {{ limit }}Mo.',
        mimeTypes: ['image/jpeg', 'image/png', 'image/gif'],
        mimeTypesMessage: 'Veuillez télécharger une image valide {{ types }}.'
    )]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    private ?File $imageFile = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 80, maxMessage: 'La fonction ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $s_role = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Positive(message: 'La position être un nombre positif.')]
    #[Assert\LessThanOrEqual(
        value: 6,
        message: 'La valeur ne doit pas dépasser 6.'
    )]
    private ?int $position = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updated_at = null;

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
        $this->updated_at = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullname(): ?string
    {
        return $this->fullname;
    }

    public function setFullname(?string $fullname): static
    {
        $this->fullname = $fullname;
        return $this;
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

    public function getSRole(): ?string
    {
        return $this->s_role;
    }

    public function setSRole(?string $s_role): static
    {
        $this->s_role = ucfirst($s_role);
        return $this;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(?int $position): static
    {
        $this->position = $position;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updated_at): static
    {
        $this->updated_at = $updated_at;
        return $this;
    }
}
