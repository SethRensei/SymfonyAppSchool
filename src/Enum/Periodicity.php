<?php

namespace App\Enum;

enum Periodicity : string
{
    case YEARLY = 'Annuel';
    case MONTHLY = 'Mensuel';
    case BI_MONTHLY = 'Bimensuel';
    case WEEKLY = 'Hebdomadaire';
    case DAILY = 'Journalier';
    case HOURLY = 'Horaire';
    case ONE_TIME = 'Ponctuel';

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
