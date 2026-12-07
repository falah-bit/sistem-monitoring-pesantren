<?php

namespace App\Enums;

enum StatusTindakLanjut: string
{
    case Dilaporkan = 'DILAPORKAN';
    case Ditindaklanjuti = 'DITINDAKLANJUTI';
    case Selesai = 'SELESAI';

    public function label(): string
    {
        return match ($this) {
            self::Dilaporkan => 'Dilaporkan',
            self::Ditindaklanjuti => 'Ditindaklanjuti',
            self::Selesai => 'Selesai',
        };
    }
}
