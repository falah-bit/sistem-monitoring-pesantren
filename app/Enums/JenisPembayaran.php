<?php

namespace App\Enums;

enum JenisPembayaran: string
{
    case Lunas = 'LUNAS';
    case Cicilan = 'CICILAN';

    public function label(): string
    {
        return match ($this) {
            self::Lunas => 'Lunas',
            self::Cicilan => 'Cicilan',
        };
    }
}
