<?php

namespace App\Enum;

enum STransaction: string
{
    case SCHOOL_FEES = 'school fees';
    case REGISTRATION = 'registration';
    case RE_REGISTRATION = 're-registration';
    case TRANSFER = 'transfer';

    public function label(): string
    {
        return match($this) {
            self::SCHOOL_FEES => 'Frais Scolaires',
            self::REGISTRATION => 'Inscription',
            self::RE_REGISTRATION => 'Réinscription',
            self::TRANSFER => 'Transfert',
        };
    }
}
