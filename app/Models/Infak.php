<?php

namespace App\Models;

use App\Enums\AksiAudit;
use App\Support\NomorKuitansi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Infak extends Model
{
    protected $table = 'infak';

    protected $fillable = [
        'santri_id',
        'nominal',
        'tanggal_infak',
        'catatan',
        'admin_id',
        'no_kuitansi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_infak' => 'date',
        ];
    }

    public function santri()
    {
        // Kuitansi infak tetap bisa dibaca walau santri sudah di-soft delete.
        return $this->belongsTo(Santri::class)->withTrashed();
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Catat infak dan audit keuangannya dalam satu transaksi.
     */
    public static function catat(
        Santri $santri,
        int $nominal,
        string $tanggalInfak,
        ?string $catatan,
        User $admin
    ): self {
        return DB::transaction(function () use ($santri, $nominal, $tanggalInfak, $catatan, $admin) {
            $infak = static::create([
                'santri_id' => $santri->id,
                'nominal' => $nominal,
                'tanggal_infak' => $tanggalInfak,
                'catatan' => $catatan,
                'admin_id' => $admin->id,
                'no_kuitansi' => NomorKuitansi::buat($tanggalInfak),
            ]);

            AuditLog::catat(
                $admin,
                AksiAudit::InfakDicatat->value,
                'Infak',
                $infak->id,
                'Infak '.$infak->no_kuitansi.' sebesar Rp '
                    .number_format($nominal, 0, ',', '.').' dari '.$santri->nama_lengkap.'.',
                [
                    'no_kuitansi' => $infak->no_kuitansi,
                    'nominal' => $nominal,
                    'santri_id' => $santri->id,
                    'santri_nama' => $santri->nama_lengkap,
                    'catatan' => $catatan,
                ]
            );

            return $infak;
        });
    }
}
