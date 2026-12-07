<?php

namespace App\Models;

use App\Enums\StatusTindakLanjut;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $table = 'pelanggaran';

    protected $fillable = [
        'santri_id',
        'pengampu_id',
        'tanggal',
        'kategori',
        'tingkat',
        'deskripsi',
        'tindak_lanjut',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
        ];
    }

    public function santri()
    {
        // Riwayat pelanggaran tetap bisa dibaca walau santri sudah di-soft delete.
        return $this->belongsTo(Santri::class)->withTrashed();
    }

    public function pengampu()
    {
        return $this->belongsTo(User::class, 'pengampu_id');
    }

    /**
     * Wali hanya melihat pelanggaran anaknya; admin dan pengampu melihat semua.
     * Pemeriksaan role dilakukan oleh controller/route sebelum scope ini dipakai.
     */
    public function scopeTerlihatOleh(Builder $query, User $user): Builder
    {
        return $user->hasRole('wali_santri')
            ? $query->whereHas('santri', fn (Builder $q) => $q->milikWali($user->id))
            : $query;
    }

    /**
     * Satu pintu pencatatan pelanggaran oleh pengampu.
     *
     * @param  array<string, mixed>  $data
     */
    public static function catat(array $data, Santri $santri, User $pengampu): self
    {
        return static::create([
            'santri_id' => $santri->id,
            'pengampu_id' => $pengampu->id,
            'tanggal' => $data['tanggal'],
            'kategori' => $data['kategori'],
            'tingkat' => $data['tingkat'],
            'deskripsi' => $data['deskripsi'],
            'status' => StatusTindakLanjut::Dilaporkan->value,
        ]);
    }

    /**
     * Perbarui tindak lanjut beserta statusnya tanpa mengubah data pelanggaran.
     *
     * @param  array{status: string, tindak_lanjut?: string|null}  $data
     */
    public function catatTindakLanjut(array $data): self
    {
        $this->status = $data['status'];
        $this->tindak_lanjut = $data['tindak_lanjut'] ?? null;
        $this->save();

        return $this;
    }
}
