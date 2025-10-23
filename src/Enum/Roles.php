<?php

namespace App\Enum;

enum Roles : string
{
    case ROLE_RECEPTIONIST = 'ROLE_RECEPTIONIST';
    case ROLE_MANAGER = 'ROLE_MANAGER';
    case ROLE_DIRECTOR = 'ROLE_DIRECTOR';
    case ROLE_ADVISOR = 'ROLE_ADVISOR';
    case ROLE_ADMIN = 'ROLE_ADMIN';

    public function label(): string
    {
        return match($this) {
            self::ROLE_RECEPTIONIST => 'Réceptionniste',
            self::ROLE_MANAGER => 'Gestionnaire',
            self::ROLE_DIRECTOR => 'Directeur',
            self::ROLE_ADVISOR => 'Promoteur',
            self::ROLE_ADMIN => 'Administrateur',
        };
    }
}
