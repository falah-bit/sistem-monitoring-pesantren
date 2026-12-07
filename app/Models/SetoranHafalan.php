<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SetoranHafalan extends Model
{
    protected $table = 'setoran_hafalan';

    protected $fillable = [
        'santri_id',
        'guru_id',
        'tanggal',
        'surah',
        'surah_mulai',
        'surah_selesai',
        'ayat_mulai',
        'ayat_selesai',
        'jenis',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function getRincianAyatAttribute(): string
    {
        if ($this->surah_mulai && $this->surah_selesai && $this->surah_mulai !== $this->surah_selesai) {
            return "{$this->surah_mulai}: {$this->ayat_mulai} s.d. {$this->surah_selesai}: {$this->ayat_selesai}";
        }

        return ($this->surah_mulai ?: $this->surah).' ('.$this->ayat_mulai.'–'.$this->ayat_selesai.')';
    }

    /**
     * Simpan setoran dan perbarui rekap santri dalam satu transaksi.
     *
     * @param  array<string, mixed>  $data
     */
    public static function simpan(array $data, Santri $santri, User $guru): self
    {
        return DB::transaction(function () use ($data, $santri, $guru) {
            $surahMulai = $data['surah_mulai'] ?? ($data['surah'] ?? null);
            $surahSelesai = $data['surah_selesai'] ?? $surahMulai;
            $surah = $data['surah'] ?? ($surahMulai === $surahSelesai ? $surahMulai : "{$surahMulai} - {$surahSelesai}");

            $setoran = static::create(array_merge(
                Arr::except($data, ['santri_id']),
                [
                    'santri_id' => $santri->id,
                    'guru_id' => $guru->id,
                    'surah' => $surah,
                    'surah_mulai' => $surahMulai,
                    'surah_selesai' => $surahSelesai,
                ]
            ));

            RekapHafalan::perbarui($santri);

            return $setoran;
        });
    }
}
