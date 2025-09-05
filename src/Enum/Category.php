<?php

namespace App\Enum;

enum Category : string
{
    case PASS = 'PASS';
    case EXAM = 'EXAM';

    public function label(): string
    {
        return match($this) {
            self::PASS => 'Classe de passage',
            self::EXAM => 'Classe d\'examen',
        };
    }
}
