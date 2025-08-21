<?php

namespace App\Enum;

enum Cycle : string
{
    case MATERNEL = 'maternelle';
    case PRIMAIRE = 'primaire';
    case COLLEGE = 'college';
    case LYCEE = 'lycee';
}
