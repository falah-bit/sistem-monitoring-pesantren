<?php

namespace App\Enums;

enum StatusSantri: string
{
    case Aktif = 'AKTIF';
    case NonAktif = 'NONAKTIF';
    case Lulus = 'LULUS';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::NonAktif => 'Nonaktif',
            self::Lulus => 'Lulus',
        };
    }
}
