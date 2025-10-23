<?php

namespace App\Enum;

enum Cycle : string
{
    case KINDERGARTEN = 'Kindergarten';
    case ELEMENTARY_SCHOOL = 'ElementarySchool';
    case MIDDLE_SCHOOL = 'MiddleSchool';
    case HIGH_SCHOOL = 'HighSchool';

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
