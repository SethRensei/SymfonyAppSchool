<?php

namespace App\Enum;

enum Periodicity : string
{
    case YEARLY = 'YEARLY';
    case MONTHLY = 'MONTHLY';
    case BI_MONTHLY = 'BI MONTHLY';
    case WEEKLY = 'WEEKLY';
    case DAILY = 'DAILY';
    case HOURLY = 'HOURLY';
    case ONE_TIME = 'ONE TIME';

    public function label(): string
    {
        return match($this) {
            self::YEARLY => 'Annuel',
            self::MONTHLY => 'Mensuel',
            self::BI_MONTHLY => 'Bimensuel',
            self::WEEKLY => 'Hebdomadaire',
            self::DAILY => 'Journalier',
            self::HOURLY => 'Horaire',
            self::ONE_TIME => 'Ponctuel',
        };
    }

}
