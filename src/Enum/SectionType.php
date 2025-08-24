<?php

namespace App\Enum;

enum SectionType : string
{
    case GAIN = 'GAIN';
    case BONUS = 'PRIME';
    case DEDUCTION = 'DEDUCTION';
    case LOSS = 'RETENUE';
}
