<?php

namespace App\Services;

use App\Enums\StatusPembayaran;
use App\Models\DataSPP;
use App\Models\Infak;
use App\Models\Pembayaran;
use App\Models\Santri;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Agregasi untuk halaman keuangan admin. Semua angka diambil dari data nyata,
 * tidak ada angka contoh seperti pada mockup UI.
 */
class RingkasanKeuangan
{
    /**
     * @return array<string, mixed>
     */
    public function spp(?string $bulan, ?int $kelasId): array
    {
        [$tahun, $bulanAngka] = $this->pecahBulan($bulan);
        $bulanTagihan = sprintf('%04d-%02d', $tahun, $bulanAngka);

        $tagihan = $this->queryTagihan($bulanTagihan, $kelasId)->get([
            'status',
            'nominal_tagihan',
            'total_dibayar',
        ]);

        $totalTagihan = (int) $tagihan->sum('nominal_tagihan');
        $sudahDibayar = (int) $tagihan->sum('total_dibayar');

        return [
            'bulan' => sprintf('%04d-%02d', $tahun, $bulanAngka),
            'pembayaranBulanIni' => (int) Pembayaran::whereYear('tanggal_bayar', now()->year)
                ->whereMonth('tanggal_bayar', now()->month)
                ->sum('nominal_bayar'),
            'lunas' => $tagihan->where('status', StatusPembayaran::Lunas->value)->count(),
            'cicilan' => $tagihan->where('status', StatusPembayaran::Cicilan->value)->count(),
            'belumBayar' => $tagihan->where('status', StatusPembayaran::BelumBayar->value)->count(),
            'totalTagihan' => $totalTagihan,
            'sudahDibayar' => $sudahDibayar,
            'sisaTagihan' => max(0, $totalTagihan - $sudahDibayar),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function infak(?string $bulan, ?int $kelasId): array
    {
        [$tahun, $bulanAngka] = $this->pecahBulan($bulan);

        $query = Infak::whereYear('tanggal_infak', $tahun)
            ->whereMonth('tanggal_infak', $bulanAngka);

        if ($kelasId !== null) {
            $query->whereHas('santri', fn ($q) => $q->where('kelas_id', $kelasId));
        }

        $riwayat = $query->get(['nominal', 'santri_id']);
        $santriBerinfaq = $riwayat->pluck('santri_id')->filter()->unique()->count();

        $santriQuery = Santri::query();
        if ($kelasId !== null) {
            $santriQuery->where('kelas_id', $kelasId);
        }
        $totalSantri = $santriQuery->count();

        $terkumpul = (int) $riwayat->sum('nominal');

        return [
            'bulan' => sprintf('%04d-%02d', $tahun, $bulanAngka),
            'terkumpul' => $terkumpul,
            'transaksi' => $riwayat->count(),
            'santriBerinfaq' => $santriBerinfaq,
            'belumBerinfaq' => max(0, $totalSantri - $santriBerinfaq),
            'totalSantri' => $totalSantri,
        ];
    }

    /**
     * Gabungkan kuitansi SPP dan infak dalam satu daftar yang siap dipaginasi.
     * Filter memakai data nyata; tidak ada kolom "status cetak" fiktif.
     *
     * @param  array{q?: string|null, bulan?: string|null, jenis?: string|null}  $filter
     * @return Collection<int, array<string, mixed>>
     */
    public function daftarKuitansi(array $filter): Collection
    {
        [$tahun, $bulanAngka] = $this->pecahBulan($filter['bulan'] ?? null);
        $keyword = trim((string) ($filter['q'] ?? ''));
        $jenis = $filter['jenis'] ?? null;
        $operator = Pembayaran::query()->getQuery()->getConnection()->getDriverName() === 'pgsql'
            ? 'ilike'
            : 'like';

        $daftar = collect();

        if ($jenis !== 'infaq') {
            $daftar = $daftar->merge(
                Pembayaran::with(['dataSpp.santri.kelas', 'dataSpp.pembayaran'])
                    ->whereYear('tanggal_bayar', $tahun)
                    ->whereMonth('tanggal_bayar', $bulanAngka)
                    ->when($keyword !== '', fn (Builder $q) => $q
                        ->where('no_kuitansi', $operator, "%{$keyword}%")
                        ->orWhereHas('dataSpp.santri', fn (Builder $s) => $s
                            ->where('nama_lengkap', $operator, "%{$keyword}%")
                            ->orWhere('nis', $operator, "%{$keyword}%")))
                    ->get()
                    ->map(function (Pembayaran $item) {
                        $allPayments = $item->dataSpp?->pembayaran?->sortBy('id') ?? collect();
                        $dibayarSebelumnya = (int) $allPayments->where('id', '<', $item->id)->sum('nominal_bayar');
                        $tagihanNominal = (int) ($item->dataSpp?->nominal_tagihan ?? 0);
                        $sisaSebelumnya = max(0, $tagihanNominal - $dibayarSebelumnya);
                        $sisaSetelahnya = max(0, $sisaSebelumnya - (int) $item->nominal_bayar);

                        return [
                            'tipe' => 'spp',
                            'id' => $item->id,
                            'no_kuitansi' => (string) $item->no_kuitansi,
                            'tanggal' => $item->tanggal_bayar?->format('d/m/Y') ?? '-',
                            'urutan' => $item->tanggal_bayar?->toDateString() ?? '',
                            'nama' => $item->dataSpp?->santri?->nama_lengkap ?? '-',
                            'nis' => $item->dataSpp?->santri?->nis ?? '-',
                            'kelas' => $item->dataSpp?->santri?->kelas?->nama_kelas ?? '-',
                            'jenis' => 'SPP',
                            'nominal' => (int) $item->nominal_bayar,
                            'sisa_sebelumnya' => $dibayarSebelumnya > 0 ? $sisaSebelumnya : null,
                            'sisa_sebelumnya_format' => $dibayarSebelumnya > 0 ? 'Rp '.number_format($sisaSebelumnya, 0, ',', '.') : null,
                            'sisa_setelahnya' => $sisaSetelahnya,
                            'sisa_setelahnya_format' => 'Rp '.number_format($sisaSetelahnya, 0, ',', '.'),
                        ];
                    })
            );
        }

        if ($jenis !== 'spp') {
            $daftar = $daftar->merge(
                Infak::with('santri.kelas')
                    ->whereYear('tanggal_infak', $tahun)
                    ->whereMonth('tanggal_infak', $bulanAngka)
                    ->when($keyword !== '', fn (Builder $q) => $q
                        ->where('no_kuitansi', $operator, "%{$keyword}%")
                        ->orWhereHas('santri', fn (Builder $s) => $s
                            ->where('nama_lengkap', $operator, "%{$keyword}%")
                            ->orWhere('nis', $operator, "%{$keyword}%")))
                    ->get()
                    ->map(fn (Infak $item) => [
                        'tipe' => 'infaq',
                        'id' => $item->id,
                        'no_kuitansi' => (string) $item->no_kuitansi,
                        'tanggal' => $item->tanggal_infak?->format('d/m/Y') ?? '-',
                        'urutan' => $item->tanggal_infak?->toDateString() ?? '',
                        'nama' => $item->santri?->nama_lengkap ?? '-',
                        'nis' => $item->santri?->nis ?? '-',
                        'kelas' => $item->santri?->kelas?->nama_kelas ?? '-',
                        'jenis' => 'Infak',
                        'nominal' => (int) $item->nominal,
                        'sisa_sebelumnya' => null,
                        'sisa_sebelumnya_format' => null,
                        'sisa_setelahnya' => null,
                        'sisa_setelahnya_format' => null,
                    ])
            );
        }

        return $daftar->sortByDesc('urutan')->values();
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $daftar
     * @return array<string, mixed>
     */
    public function ringkasKuitansi(Collection $daftar, ?string $bulan): array
    {
        [$tahun, $bulanAngka] = $this->pecahBulan($bulan);

        return [
            'bulan' => sprintf('%04d-%02d', $tahun, $bulanAngka),
            'total' => $daftar->count(),
            'spp' => $daftar->where('tipe', 'spp')->count(),
            'infaq' => $daftar->where('tipe', 'infaq')->count(),
            'nominal' => (int) $daftar->sum('nominal'),
        ];
    }

    /**
     * Halaman kuitansi memakai koleksi gabungan, bukan query database langsung.
     *
     * @param  Collection<int, array<string, mixed>>  $daftar
     */
    public function halamanKuitansi(Collection $daftar, int $halaman, int $perHalaman): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $daftar->forPage($halaman, $perHalaman),
            $daftar->count(),
            $perHalaman,
            $halaman
        );
    }

    /**
     * Ringkasan empat angka utama halaman Laporan, diambil dari data nyata.
     *
     * @return array<string, mixed>
     */
    public function laporan(?string $bulan): array
    {
        [$tahun, $bulanAngka] = $this->pecahBulan($bulan);
        $bulanTagihan = sprintf('%04d-%02d', $tahun, $bulanAngka);

        $tagihan = DataSPP::where('bulan_tagihan', $bulanTagihan)
            ->santriTidakTerhapus()
            ->get(['status', 'nominal_tagihan', 'total_dibayar']);

        return [
            'bulan' => $bulanTagihan,
            'spp' => (int) Pembayaran::whereYear('tanggal_bayar', $tahun)
                ->whereMonth('tanggal_bayar', $bulanAngka)
                ->sum('nominal_bayar'),
            'infaq' => (int) Infak::whereYear('tanggal_infak', $tahun)
                ->whereMonth('tanggal_infak', $bulanAngka)
                ->sum('nominal'),
            'tunggakan' => (int) $tagihan->sum(fn (DataSPP $item) => $item->hitungSisaTagihan()),
            'totalSantri' => Santri::count(),
            'status' => [
                StatusPembayaran::Lunas->value => $tagihan->where('status', StatusPembayaran::Lunas->value)->count(),
                StatusPembayaran::Cicilan->value => $tagihan->where('status', StatusPembayaran::Cicilan->value)->count(),
                StatusPembayaran::BelumBayar->value => $tagihan->where('status', StatusPembayaran::BelumBayar->value)->count(),
            ],
        ];
    }

    /**
     * Ringkasan laporan tunggakan, termasuk panel bantuan di samping tabel.
     *
     * @param  array{q?: string|null, bulan?: string|null, kelas_id?: int|null, status?: string|null}  $filter
     * @return array<string, mixed>
     */
    public function tunggakan(array $filter): array
    {
        $query = DataSPP::laporanTunggakan($filter);

        $totalTagihan = (clone $query)->sum('nominal_tagihan');
        $totalDibayar = (clone $query)->sum('total_dibayar');

        $status = (clone $query)
            ->selectRaw('data_spp.status as status, COUNT(*) as jumlah')
            ->groupBy('data_spp.status')
            ->pluck('jumlah', 'status');

        $perKelas = (clone $query)
            ->withoutEagerLoads()
            ->join('santri', 'santri.id', '=', 'data_spp.santri_id')
            ->join('kelas', 'kelas.id', '=', 'santri.kelas_id')
            ->selectRaw('kelas.nama_kelas, COUNT(*) as jumlah')
            ->groupBy('kelas.nama_kelas')
            ->orderByDesc('jumlah')
            ->pluck('jumlah', 'nama_kelas');

        $pengingat = (clone $query)
            ->orderBy('bulan_tagihan')
            ->orderBy('id')
            ->limit(3)
            ->with('santri')
            ->get(['id', 'santri_id', 'bulan_tagihan', 'nominal_tagihan', 'total_dibayar'])
            ->map(fn (DataSPP $item) => [
                'nama' => $item->santri?->nama_lengkap ?? '-',
                'bulan' => $item->bulan_tagihan,
                'sisa' => $item->hitungSisaTagihan(),
            ]);

        $teksPengingat = '';
        foreach ($pengingat as $item) {
            $baris = $item['nama'].' — '.$item['bulan'].' — sisa Rp '.number_format($item['sisa'], 0, ',', '.');
            $teksPengingat .= ($teksPengingat === '' ? '' : "\n").$baris;
        }

        return [
            'jumlah' => (clone $query)->count(),
            'total_tagihan' => (int) $totalTagihan,
            'total_dibayar' => (int) $totalDibayar,
            'total_sisa' => (int) ($totalTagihan - $totalDibayar),
            'status' => [
                StatusPembayaran::BelumBayar->value => (int) ($status[StatusPembayaran::BelumBayar->value] ?? 0),
                StatusPembayaran::Cicilan->value => (int) ($status[StatusPembayaran::Cicilan->value] ?? 0),
            ],
            'perKelas' => $perKelas,
            'pengingat' => $pengingat,
            'pengingatTeks' => $teksPengingat,
        ];
    }

    /**
     * @return array{int, int}
     */
    private function pecahBulan(?string $bulan): array
    {
        if ($bulan !== null && preg_match('/^(\d{4})-(\d{2})$/', $bulan, $cocok) === 1) {
            return [(int) $cocok[1], (int) $cocok[2]];
        }

        return [now()->year, now()->month];
    }

    private function queryTagihan(string $bulan, ?int $kelasId): Builder
    {
        return DataSPP::where('bulan_tagihan', $bulan)
            ->santriTidakTerhapus()
            ->when($kelasId !== null, fn (Builder $q) => $q
                ->whereHas('santri', fn (Builder $s) => $s->where('kelas_id', $kelasId)));
    }
}
