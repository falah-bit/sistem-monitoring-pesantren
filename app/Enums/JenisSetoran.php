<?php

namespace App\Enums;

enum JenisSetoran: string
{
    case Ziyadah = 'ZIYADAH';
    case Murajaah = 'MURAJAAH';
    case Takhtim = 'TAKHTIM';

    public function label(): string
    {
        return match ($this) {
            self::Ziyadah => 'Ziyadah',
            self::Murajaah => 'Murajaah',
            self::Takhtim => 'Takhtim',
        };
    }
}
