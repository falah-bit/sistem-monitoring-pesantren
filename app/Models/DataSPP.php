<?php

namespace App\Models;

use App\Enums\StatusPembayaran;
use App\Enums\StatusSantri;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DataSPP extends Model
{
    protected $table = 'data_spp';

    protected $fillable = [
        'santri_id',
        'bulan_tagihan',
        'nominal_tagihan',
        'total_dibayar',
        'status',
    ];

    public function santri()
    {
        // Riwayat tagihan tetap perlu dibaca walau santri sudah di-soft delete.
        return $this->belongsTo(Santri::class)->withTrashed();
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'data_spp_id');
    }

    public function hitungSisaTagihan(): int
    {
        return $this->nominal_tagihan - $this->total_dibayar;
    }

    public function scopeMenunggak(Builder $query): Builder
    {
        return $query->whereColumn('data_spp.total_dibayar', '<', 'data_spp.nominal_tagihan');
    }

    public function scopeSantriTidakTerhapus(Builder $query): Builder
    {
        // Relasi santri() memakai withTrashed(), sehingga filter deleted_at ditulis eksplisit.
        return $query->whereHas('santri', fn (Builder $s) => $s->whereNull('santri.deleted_at'));
    }

    /**
     * Satu pintu query laporan tunggakan, dipakai halaman dan export agar
     * keduanya memakai filter serta kriteria yang identik.
     *
     * @param  array{q?: string|null, bulan?: string|null, kelas_id?: int|null, status?: string|null}  $filter
     */
    public static function laporanTunggakan(array $filter): Builder
    {
        $keyword = trim((string) ($filter['q'] ?? ''));
        $operator = static::query()->getQuery()->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return static::query()
            ->with(['santri.kelas'])
            ->santriTidakTerhapus()
            ->menunggak()
            ->when($keyword !== '', fn (Builder $q) => $q->whereHas('santri', fn (Builder $s) => $s
                ->where('nama_lengkap', $operator, "%{$keyword}%")
                ->orWhere('nis', $operator, "%{$keyword}%")))
            ->when($filter['bulan'] ?? null, fn (Builder $q, string $bulan) => $q->where('data_spp.bulan_tagihan', $bulan))
            ->when($filter['kelas_id'] ?? null, fn (Builder $q, int $kelasId) => $q
                ->whereHas('santri', fn (Builder $s) => $s->where('kelas_id', $kelasId)))
            ->when($filter['status'] ?? null, fn (Builder $q, string $status) => $q->where('data_spp.status', $status));
    }

    /**
     * Perbarui total dibayar dan status tagihan setelah pembayaran tersimpan.
     */
    public function updateTunggakan(int $nominalBayar): void
    {
        $this->total_dibayar += $nominalBayar;

        $this->status = match (true) {
            $this->total_dibayar >= $this->nominal_tagihan => StatusPembayaran::Lunas->value,
            $this->total_dibayar > 0 => StatusPembayaran::Cicilan->value,
            default => StatusPembayaran::BelumBayar->value,
        };

        $this->save();
    }

    /**
     * Pastikan seorang santri punya tagihan untuk bulan tertentu.
     */
    public static function pastikanTagihan(Santri $santri, string $bulan): self
    {
        return static::firstOrCreate(
            ['santri_id' => $santri->id, 'bulan_tagihan' => $bulan],
            [
                'nominal_tagihan' => (int) config('spp.tarif', 300000),
                'total_dibayar' => 0,
                'status' => StatusPembayaran::BelumBayar->value,
            ]
        );
    }

    /**
     * Buat tagihan bulanan otomatis untuk seluruh santri aktif yang belum punya.
     *
     * @return int Jumlah tagihan baru yang dibuat
     */
    public static function generateTagihan(string $bulan): int
    {
        return DB::transaction(function () use ($bulan) {
            $jumlah = 0;

            Santri::where('status', StatusSantri::Aktif->value)
                ->pluck('id')
                ->each(function (int $santriId) use ($bulan, &$jumlah) {
                    $santri = Santri::findOrFail($santriId);
                    $tagihan = static::pastikanTagihan($santri, $bulan);

                    if ($tagihan->wasRecentlyCreated) {
                        $jumlah++;
                    }
                });

            return $jumlah;
        });
    }
}
