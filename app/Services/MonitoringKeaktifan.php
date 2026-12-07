<?php

namespace App\Services;

use App\Enums\StatusAbsensi;
use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;

class MonitoringKeaktifan
{
    /**
     * Ringkasan keaktifan dari setoran hafalan dan absensi, dihitung per santri.
     * Satu pintu query dipakai halaman monitoring agar angka ringkasan dan
     * tabel selalu berasal dari data yang sama.
     *
     * @param  array{q: string|null, kelas_id: int|null, bulan: string|null}  $filter
     * @return array{data: LengthAwarePaginator, ringkasan: array<string, int|float>}
     */
    public function laporan(array $filter, int $halaman = 1, int $perHalaman = 15): array
    {
        [$dari, $sampai] = $this->rentang($filter['bulan'] ?? null);

        $semua = Santri::query()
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
            ])
            ->get()
            ->map(fn (Santri $santri) => $this->ringkas($santri))
            // Sort stabil: nama dipakai sebagai urutan kedua untuk tanggal yang sama.
            ->sortBy('nama')
            ->sortByDesc('tanggal_aktif_terakhir')
            ->values();

        $totalAbsensi = $semua->sum('total_absensi');
        $totalHadir = $semua->sum('hadir');

        $ringkasan = [
            'jumlah_santri' => $semua->count(),
            'total_setoran' => $semua->sum('jumlah_setoran'),
            'total_absensi' => $totalAbsensi,
            'total_hadir' => $totalHadir,
            'rata_rata_kehadiran' => $totalAbsensi > 0
                ? round($totalHadir / $totalAbsensi * 100, 1)
                : 0,
            'tanpa_aktivitas' => $semua->filter(fn ($item) => $item['tanggal_aktif_terakhir'] === '')->count(),
        ];

        $halaman = max(1, $halaman);
        $data = new Paginator(
            $semua->forPage($halaman, $perHalaman),
            $semua->count(),
            $perHalaman,
            $halaman
        );

        return ['data' => $data, 'ringkasan' => $ringkasan];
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

        $jumlahStatus = [];

        foreach (StatusAbsensi::cases() as $status) {
            $jumlahStatus[$status->value] = $absensi->where('status', $status->value)->count();
        }

        $totalAbsensi = $absensi->count();
        $hadir = $jumlahStatus[StatusAbsensi::Hadir->value];

        $tanggalSetoran = $setoran->max('tanggal');
        $tanggalAbsensi = $absensi->max('tanggal');

        if ($tanggalSetoran && $tanggalAbsensi) {
            $terakhir = max($tanggalSetoran, $tanggalAbsensi);
        } else {
            $terakhir = $tanggalSetoran ?? $tanggalAbsensi;
        }

        return [
            'santri' => $santri,
            'nama' => $santri->nama_lengkap,
            'nis' => $santri->nis,
            'kelas' => $santri->kelas?->nama_kelas ?? '-',
            'jumlah_setoran' => $setoran->count(),
            'total_ayat' => $setoran->sum(fn ($item) => $item->ayat_selesai - $item->ayat_mulai + 1),
            'jumlah_status' => $jumlahStatus,
            'hadir' => $hadir,
            'total_absensi' => $totalAbsensi,
            'persentase_hadir' => $totalAbsensi > 0 ? round($hadir / $totalAbsensi * 100, 1) : 0,
            'tanggal_aktif_terakhir' => $terakhir?->toDateString() ?? '',
        ];
    }
}
