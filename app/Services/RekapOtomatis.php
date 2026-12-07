<?php

namespace App\Services;

use App\Enums\StatusTindakLanjut;
use App\Enums\TingkatPelanggaran;
use App\Models\Absensi;
use App\Models\Pelanggaran;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

class RekapOtomatis
{
    /**
     * Rekap bulanan dihitung langsung dari data, tanpa menyimpan tabel baru.
     * Satu pintu query dipakai halaman dan export agar hasilnya identik.
     *
     * @param  array{q: string|null, kelas_id: int|null, bulan: string|null}  $filter
     * @return Collection<int, array<string, mixed>>
     */
    public function data(array $filter): Collection
    {
        [$dari, $sampai] = $this->rentang($filter['bulan'] ?? null);

        return Santri::query()
            ->with('kelas')
            ->cari($filter['q'] ?? null)
            ->diKelas($filter['kelas_id'] ?? null)
            ->with([
                'setoranHafalan' => fn (Relation $q) => $q->when(
                    $dari,
                    fn (Builder $s) => $s->whereBetween('tanggal', [$dari, $sampai])
                ),
                'absensi' => fn (Relation $q) => $q->when(
                    $dari,
                    fn (Builder $a) => $a->whereBetween('tanggal', [$dari, $sampai])
                ),
                'pelanggaran' => fn (Relation $q) => $q->when(
                    $dari,
                    fn (Builder $p) => $p->whereBetween('tanggal', [$dari, $sampai])
                ),
                'dataSpp' => fn (Relation $q) => $q->when(
                    $filter['bulan'] ?? null,
                    fn (Builder $s, string $bulan) => $s->where('bulan_tagihan', $bulan)
                ),
            ])
            ->get()
            ->map(fn (Santri $santri) => $this->ringkas($santri))
            ->sortBy('nama')
            ->values();
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $data
     * @return array<string, int|float>
     */
    public function ringkasan(Collection $data): array
    {
        $totalAbsensi = $data->sum('total_absensi');
        $totalHadir = $data->sum('hadir');

        return [
            'jumlah_santri' => $data->count(),
            'total_setoran' => $data->sum('jumlah_setoran'),
            'rata_rata_kehadiran' => $totalAbsensi > 0
                ? round($totalHadir / $totalAbsensi * 100, 1)
                : 0,
            'total_pelanggaran' => $data->sum('jumlah_pelanggaran'),
            'total_sisa_tagihan' => $data->sum('sisa_tagihan'),
        ];
    }

    /**
     * Daftar bulan diambil dari seluruh sumber data yang ikut direkap.
     * Normalisasi di PHP agar tidak memakai fungsi tanggal spesifik database.
     *
     * @return Collection<int, string>
     */
    public function bulanOptions(): Collection
    {
        return SetoranHafalan::query()->get(['tanggal'])->pluck('tanggal')
            ->merge(Absensi::query()->get(['tanggal'])->pluck('tanggal'))
            ->merge(Pelanggaran::query()->get(['tanggal'])->pluck('tanggal'))
            ->filter()
            ->map(fn ($tanggal) => $tanggal instanceof CarbonInterface
                ? $tanggal->format('Y-m')
                : Carbon::parse($tanggal)->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();
    }

    /**
     * @return array{0: string|null, 1: string|null}
     */
    private function rentang(?string $bulan): array
    {
        if (! $bulan) {
            return [null, null];
        }

        $awal = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();

        return [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()];
    }

    /**
     * @return array<string, mixed>
     */
    private function ringkas(Santri $santri): array
    {
        $setoran = $santri->setoranHafalan;
        $absensi = $santri->absensi;
        $pelanggaran = $santri->pelanggaran;
        $tagihan = $santri->dataSpp;

        $totalAbsensi = $absensi->count();
        $hadir = $absensi->where('status', 'HADIR')->count();
        $totalTagihan = $tagihan->sum('nominal_tagihan');
        $totalDibayar = $tagihan->sum('total_dibayar');
        $pelanggaranTerakhir = $pelanggaran->sortByDesc('tanggal')->first();

        return [
            'santri' => $santri,
            'nama' => $santri->nama_lengkap,
            'nis' => $santri->nis,
            'kelas' => $santri->kelas?->nama_kelas ?? '-',
            'jumlah_setoran' => $setoran->count(),
            'total_ayat' => $setoran->sum(fn ($item) => $item->ayat_selesai - $item->ayat_mulai + 1),
            'hadir' => $hadir,
            'total_absensi' => $totalAbsensi,
            'persentase_hadir' => $totalAbsensi > 0 ? round($hadir / $totalAbsensi * 100, 1) : 0,
            'jumlah_pelanggaran' => $pelanggaran->count(),
            'jumlah_pelanggaran_berat' => $pelanggaran->where('tingkat', TingkatPelanggaran::Berat->value)->count(),
            'status_tindak_terakhir' => $pelanggaranTerakhir
                ? (StatusTindakLanjut::tryFrom((string) $pelanggaranTerakhir->status)?->label() ?? $pelanggaranTerakhir->status)
                : '-',
            'total_tagihan' => $totalTagihan,
            'total_dibayar' => $totalDibayar,
            'sisa_tagihan' => $totalTagihan - $totalDibayar,
        ];
    }
}
