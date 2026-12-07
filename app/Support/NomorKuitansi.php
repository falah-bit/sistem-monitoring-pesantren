<?php

namespace App\Support;

use App\Models\Infak;
use App\Models\Pembayaran;

/**
 * Satu seri penomoran untuk seluruh transaksi keuangan (SPP dan infak),
 * sehingga kuitansi tidak bisa memiliki nomor yang sama lintas tabel.
 */
final class NomorKuitansi
{
    public static function buat(string $tanggalTransaksi): string
    {
        $awalan = 'KW/'.substr($tanggalTransaksi, 0, 4).'/'
            .substr($tanggalTransaksi, 5, 2).'/'
            .substr($tanggalTransaksi, 8, 2);

        $nomor = $awalan;
        $urutan = 1;

        while (self::sudahDipakai($nomor)) {
            $urutan++;
            $nomor = $awalan.'-'.str_pad((string) $urutan, 2, '0', STR_PAD_LEFT);
        }

        return $nomor;
    }

    private static function sudahDipakai(string $nomor): bool
    {
        return Pembayaran::where('no_kuitansi', $nomor)->exists()
            || Infak::where('no_kuitansi', $nomor)->exists();
    }
}
