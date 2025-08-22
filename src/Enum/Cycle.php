<?php

namespace App\Enum;

enum Cycle : string
{
    case KINDERGARTEN = 'Maternelle';
    case ELEMENTARY_SCHOOL = 'Primaire';
    case MIDDLE_SCHOOL = 'Collège';
    case HIGH_SCHOOL = 'Lycée';
}
