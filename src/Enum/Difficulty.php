<?php

namespace App\Enum;

enum Difficulty: string
{
    case FACILE = 'facile';
    case MOYEN = 'moyen';
    case DIFFICILE = 'difficile';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}