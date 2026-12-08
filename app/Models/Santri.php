<?php

namespace App\Models;

use App\Enums\StatusSantri;
use App\Services\WaliBaru;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Santri extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'santri';

    protected $fillable = [
        'nis',
        'nama_lengkap',
        'kelas_id',
        'status',
        'wali_id',
    ];

    public function alamat()
    {
        return $this->hasOne(Alamat::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function wali()
    {
        return $this->belongsTo(User::class, 'wali_id');
    }

    public function setoranHafalan()
    {
        return $this->hasMany(SetoranHafalan::class);
    }

    public function rekapHafalan()
    {
        return $this->hasOne(RekapHafalan::class);
    }

    public function dataSpp()
    {
        return $this->hasMany(DataSPP::class);
    }

    public function infak()
    {
        return $this->hasMany(Infak::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function pelanggaran()
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function scopeMilikWali(Builder $query, int $waliId): Builder
    {
        return $query->where('wali_id', $waliId);
    }

    public function scopeDiKelasGuru(Builder $query, int $guruId): Builder
    {
        return $query->whereHas('kelas', fn (Builder $q) => $q->where('guru_id', $guruId));
    }

    public function scopeDiTahunAjaran(Builder $query, ?string $tahunAjaran): Builder
    {
        return $tahunAjaran === null
            ? $query
            : $query->whereHas('kelas', fn (Builder $q) => $q->where('tahun_ajaran', $tahunAjaran));
    }

    /**
     * Jumlah santri per status untuk kartu ringkasan halaman data santri.
     *
     * @return array<string, int>
     */
    public static function statistikStatus(): array
    {
        $hasil = [];

        foreach (StatusSantri::cases() as $status) {
            $hasil[$status->value] = static::where('status', $status->value)->count();
        }

        return $hasil;
    }

    /**
     * Satu pintu pengambilan daftar santri (lihat SPEC.md §9 poin 3).
     */
    public static function daftar(): Builder
    {
        return static::query()->with(['kelas', 'alamat', 'wali']);
    }

    /**
     * Pencarian nama/NIS. Operator disesuaikan agar case-insensitive di PostgreSQL
     * dan tetap kompatibel dengan SQLite saat test.
     */
    public function scopeCari(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        $operator = $query->getQuery()->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return $query->where(fn (Builder $q) => $q
            ->where('nama_lengkap', $operator, "%{$keyword}%")
            ->orWhere('nis', $operator, "%{$keyword}%"));
    }

    public function scopeDiKelas(Builder $query, ?int $kelasId): Builder
    {
        return $kelasId ? $query->where('kelas_id', $kelasId) : $query;
    }

    public function scopeBerdasarkanStatus(Builder $query, ?string $status): Builder
    {
        return filled($status) ? $query->where('status', $status) : $query;
    }

    /**
     * Simpan santri berikut alamatnya dalam satu transaksi.
     *
     * @param  array<string, mixed>  $dataSantri
     * @param  array<string, mixed>  $dataAlamat
     */
    public static function simpan(array $dataSantri, array $dataAlamat, ?string $waliNama = null): self
    {
        return DB::transaction(function () use ($dataSantri, $dataAlamat, $waliNama) {
            if (filled($waliNama)) {
                $dataSantri['wali_id'] = WaliBaru::buat($waliNama)->id;
            }

            $santri = static::create($dataSantri);
            $santri->alamat()->create($dataAlamat);
            DataSPP::pastikanTagihan($santri, now()->format('Y-m'));

            return $santri;
        });
    }

    /**
     * Perbarui santri berikut alamatnya dalam satu transaksi.
     *
     * @param  array<string, mixed>  $dataSantri
     * @param  array<string, mixed>  $dataAlamat
     */
    public function perbarui(array $dataSantri, array $dataAlamat, ?string $waliNama = null): self
    {
        return DB::transaction(function () use ($dataSantri, $dataAlamat, $waliNama) {
            if (filled($waliNama)) {
                $dataSantri['wali_id'] = WaliBaru::buat($waliNama)->id;
            }

            $this->update($dataSantri);
            Alamat::updateOrCreate(['santri_id' => $this->id], $dataAlamat);

            return $this;
        });
    }

    /**
     * Tagihan SPP tanpa transaksi pembayaran (mis. tagihan otomatis saat input santri)
     * tidak menahan penghapusan permanen apabila santri belum memiliki riwayat lain.
     */
    public function memilikiRiwayat(): bool
    {
        $punyaPembayaranSpp = $this->dataSpp()
            ->where(fn (Builder $q) => $q
                ->where('total_dibayar', '>', 0)
                ->orWhereHas('pembayaran'))
            ->exists();

        return $this->setoranHafalan()->exists() || $punyaPembayaranSpp
            || $this->infak()->exists() || $this->absensi()->exists()
            || $this->pelanggaran()->exists();
    }

    /**
     * Hapus santri dengan aman: yang punya riwayat dinonaktifkan + soft delete,
     * yang tanpa riwayat dihapus permanen beserta alamat dan tagihan kosongnya.
     *
     * @return string 'dinonaktifkan' atau 'dihapus'
     */
    public function hapusDenganAman(): string
    {
        return DB::transaction(function () {
            if ($this->memilikiRiwayat()) {
                $this->status = StatusSantri::NonAktif->value;
                $this->save();
                $this->delete();

                return 'dinonaktifkan';
            }

            $this->dataSpp()->delete();
            $this->alamat?->delete();
            $this->forceDelete();

            return 'dihapus';
        });
    }
}
