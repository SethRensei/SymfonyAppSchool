<?php

namespace App\Enum;

enum Gender : string
{
    case MALE = "MALE";
    case FEMALE = "FEMALE";

    public function label(): string
    {
        return match($this) {
            Gender::MALE => "Masculin",
            Gender::FEMALE => "Féminin",
        };
    
    }
}
