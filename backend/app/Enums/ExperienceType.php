<?php

namespace App\Enums;

enum ExperienceType: int
{
    case Yes = 1;
    case No = 2;

    public function label(): string
    {
        return match ($this) {
            self::Yes => 'あり',
            self::No => 'なし'
        };
    }
}
