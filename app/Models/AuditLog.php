<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'aksi',
        'entitas',
        'entitas_id',
        'deskripsi',
        'metadata',
        'created_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Catat aktivitas keuangan. Dipanggil dari dalam transaksi yang sama dengan
     * perubahan data yang diaudit, sehingga ikut rollback bila transaksi gagal.
     *
     * @param  array<string, mixed>  $metadata
     */
    public static function catat(
        User $user,
        string $aksi,
        string $entitas,
        int|string|null $entitasId,
        string $deskripsi,
        array $metadata = []
    ): self {
        return static::create([
            'user_id' => $user->id,
            'aksi' => $aksi,
            'entitas' => $entitas,
            'entitas_id' => $entitasId,
            'deskripsi' => $deskripsi,
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }
}
