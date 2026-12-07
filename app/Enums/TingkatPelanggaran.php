<?php

namespace App\Enums;

enum TingkatPelanggaran: string
{
    case Ringan = 'RINGAN';
    case Sedang = 'SEDANG';
    case Berat = 'BERAT';

    public function label(): string
    {
        return match ($this) {
            self::Ringan => 'Ringan',
            self::Sedang => 'Sedang',
            self::Berat => 'Berat',
        };
    }
}
