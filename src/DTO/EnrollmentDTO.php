<?php

namespace App\DTO;

use App\Entity\Location;
use App\Enum\Gender;
use DateTime;
use Symfony\Component\Validator\Constraints as Assert;

class EnrollmentDTO
{
    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 120, maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.')]
    public string $lastname = '';

    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 100, maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères.')]
    public string $firstname = '';

    public ?DateTime $birthDate = null;

    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    public ?Gender $gender = null;

    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    public string $classe = '';

    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    public ?Location $location = null;

    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 120, maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.')]
    public string $p_lastname = '';

    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 100, maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères.')]
    public string $p_firstname = '';

    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Length(max: 20, maxMessage: 'Le numéro de téléphone ne peut pas dépasser {{ limit }} caractères.')]
    #[Assert\Regex(
        pattern: '/^(?:\+)?[0-9 ]+$/',
        message: 'Format de numéro incorrect.'
    )]
    public string $phone_number = '';

    #[Assert\NotBlank(message: 'Ce champ ne doit pas être vide.')]
    #[Assert\Email(message: 'L\'adresse email n\'est pas valide.')]
    public string $email = '';

    #[Assert\Length(max: 100, maxMessage: 'La profession ne peut pas dépasser {{ limit }} caractères.')]
    public string $profession = '';
}
