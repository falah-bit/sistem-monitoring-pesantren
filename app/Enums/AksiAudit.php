<?php

namespace App\Enums;

enum AksiAudit: string
{
    case PembayaranDicatat = 'PEMBAYARAN_DICATAT';
    case InfakDicatat = 'INFAK_DICATAT';

    public function label(): string
    {
        return match ($this) {
            self::PembayaranDicatat => 'Pembayaran dicatat',
            self::InfakDicatat => 'Infak dicatat',
        };
    }
}
