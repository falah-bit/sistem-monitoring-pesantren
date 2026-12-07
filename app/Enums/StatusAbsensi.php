<?php

namespace App\Enums;

enum StatusAbsensi: string
{
    case Hadir = 'HADIR';
    case Izin = 'IZIN';
    case Sakit = 'SAKIT';
    case Alpa = 'ALPA';

    public function label(): string
    {
        return match ($this) {
            self::Hadir => 'Hadir',
            self::Izin => 'Izin',
            self::Sakit => 'Sakit',
            self::Alpa => 'Alpa',
        };
    }
}
