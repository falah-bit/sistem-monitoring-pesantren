<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'santri_id',
        'guru_id',
        'tanggal',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
        ];
    }

    public function santri()
    {
        // Riwayat absensi tetap bisa dibaca walau santri sudah di-soft delete.
        return $this->belongsTo(Santri::class)->withTrashed();
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Satu santri hanya punya satu catatan per hari. Input ulang oleh guru
     * dipakai untuk memperbaiki status/catatan hari yang sama.
     *
     * @param  array<string, mixed>  $data
     */
    public static function simpan(array $data, Santri $santri, User $guru): self
    {
        return static::updateOrCreate(
            ['santri_id' => $santri->id, 'tanggal' => $data['tanggal']],
            [
                'guru_id' => $guru->id,
                'status' => $data['status'],
                'catatan' => $data['catatan'] ?? null,
            ]
        );
    }
}
