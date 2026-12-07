<?php

namespace App\Models;

use App\Support\DaftarSurah;
use Illuminate\Database\Eloquent\Model;

class RekapHafalan extends Model
{
    protected $table = 'rekap_hafalan';

    protected $fillable = [
        'santri_id',
        'total_setoran',
        'total_ayat',
        'tanggal_terakhir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terakhir' => 'date',
        ];
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    /**
     * Hitung ulang rekap dari seluruh setoran santri.
     */
    public static function perbarui(Santri $santri): self
    {
        $setoran = $santri->setoranHafalan()->get(['surah', 'surah_mulai', 'surah_selesai', 'ayat_mulai', 'ayat_selesai', 'tanggal']);

        $rekap = static::firstOrCreate(['santri_id' => $santri->id]);
        $rekap->total_setoran = $setoran->count();
        $rekap->total_ayat = $setoran->sum(function ($item) {
            $sm = $item->surah_mulai ?: $item->surah;
            $ss = $item->surah_selesai ?: $sm;

            return DaftarSurah::hitungJumlahAyat($sm, $item->ayat_mulai, $ss, $item->ayat_selesai);
        });
        $rekap->tanggal_terakhir = $setoran->max('tanggal');
        $rekap->save();

        return $rekap;
    }
}
