<?php

namespace App\Enum;

enum ExamEnum : string
{
    case FIRST_QUATER = '1st Quater';
    case SECOND_QUATER = '2nd Quater';
    case THIRD_QUATER = '3rd Quater';

    public function label(): string
    {
        return match ($this) {
            ExamEnum::FIRST_QUATER => '1ER TRIMESTRE',
            ExamEnum::SECOND_QUATER => '2EME TRIMESTRE',
            ExamEnum::THIRD_QUATER => '3EME TRIMESTRE',
        };
    }
}
