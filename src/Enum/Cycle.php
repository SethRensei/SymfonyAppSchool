<?php

namespace App\Enum;

enum Cycle : string
{
    case KINDERGARTEN = 'KINDERGARTEN';
    case ELEMENTARY_SCHOOL = 'ELEMENTARY SCHOOL';
    case MIDDLE_SCHOOL = 'MIDDLE SCHOOL';
    case HIGH_SCHOOL = 'HIGH SCHOOL';

    public function label(): string
    {
        return match($this) {
            self::KINDERGARTEN => 'Maternelle',
            self::ELEMENTARY_SCHOOL => 'Primaire',
            self::MIDDLE_SCHOOL => 'Collège',
            self::HIGH_SCHOOL => 'Lycée',
        };
    }
}
