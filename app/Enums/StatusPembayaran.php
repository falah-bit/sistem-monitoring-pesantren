<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case BelumBayar = 'BELUM_BAYAR';
    case Cicilan = 'CICILAN';
    case Lunas = 'LUNAS';

    public function label(): string
    {
        return match ($this) {
            self::BelumBayar => 'Belum bayar',
            self::Cicilan => 'Cicilan',
            self::Lunas => 'Lunas',
        };
    }
}
