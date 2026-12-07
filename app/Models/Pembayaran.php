<?php

namespace App\Models;

use App\Enums\AksiAudit;
use App\Support\NomorKuitansi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'data_spp_id',
        'nominal_bayar',
        'tanggal_bayar',
        'jenis',
        'admin_id',
        'no_kuitansi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
        ];
    }

    public function dataSpp()
    {
        return $this->belongsTo(DataSPP::class, 'data_spp_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Format KW/TAHUN/BULAN/HARI. Bila ada lebih dari satu transaksi pada hari
     * yang sama, diberi akhiran urutan -02, -03, dst. agar tetap unik.
     */
    public static function buatNoKuitansi(string $tanggalBayar): string
    {
        return NomorKuitansi::buat($tanggalBayar);
    }

    /**
     * Catat pembayaran lalu perbarui tunggakan secara berurutan dalam satu transaksi.
     */
    public static function catat(
        DataSPP $dataSpp,
        int $nominalBayar,
        string $tanggalBayar,
        string $jenis,
        User $admin
    ): self {
        return DB::transaction(function () use ($dataSpp, $nominalBayar, $tanggalBayar, $jenis, $admin) {
            $pembayaran = static::create([
                'data_spp_id' => $dataSpp->id,
                'nominal_bayar' => $nominalBayar,
                'tanggal_bayar' => $tanggalBayar,
                'jenis' => $jenis,
                'admin_id' => $admin->id,
                'no_kuitansi' => static::buatNoKuitansi($tanggalBayar),
            ]);

            $dataSpp->updateTunggakan($nominalBayar);

            $santri = $dataSpp->santri;
            $santriNama = $santri?->nama_lengkap ?? '-';
            $deskripsi = 'Pembayaran SPP '.$pembayaran->no_kuitansi.' sebesar Rp '
                .number_format($nominalBayar, 0, ',', '.').' untuk '.$santriNama
                .' ('.$dataSpp->bulan_tagihan.').';

            AuditLog::catat(
                $admin,
                AksiAudit::PembayaranDicatat->value,
                'Pembayaran',
                $pembayaran->id,
                $deskripsi,
                [
                    'no_kuitansi' => $pembayaran->no_kuitansi,
                    'nominal_bayar' => $nominalBayar,
                    'data_spp_id' => $dataSpp->id,
                    'santri_id' => $santri?->id,
                    'santri_nama' => $santriNama,
                    'bulan_tagihan' => $dataSpp->bulan_tagihan,
                ]
            );

            return $pembayaran;
        });
    }
}
