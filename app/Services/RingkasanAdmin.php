<?php

namespace App\Services;

use App\Enums\StatusSantri;
use App\Models\DataSPP;
use App\Models\Pelanggaran;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use Illuminate\Support\Collection;

/**
 * Menyiapkan data ringkasan halaman admin. Semua agregasi dan perakitan
 * aktivitas dilakukan di sini supaya controller tetap tipis dan view tidak
 * memanggil model/query secara langsung.
 */
class RingkasanAdmin
{
    /**
     * @return array<string, mixed>
     */
    public function dashboard(): array
    {
        $tagihan = DataSPP::query()->santriTidakTerhapus()->get(['nominal_tagihan', 'total_dibayar']);
        $jumlahTagihan = $tagihan->count();
        $tagihanLunas = $tagihan->filter(
            fn (DataSPP $item) => $item->hitungSisaTagihan() <= 0
        )->count();

        return [
            'totalSantri' => Santri::count(),
            'santriAktif' => Santri::where('status', StatusSantri::Aktif->value)->count(),
            'santriNonaktif' => Santri::where('status', StatusSantri::NonAktif->value)->count(),
            'setoranHariIni' => SetoranHafalan::whereDate('tanggal', today())->count(),
            'totalTunggakan' => (int) $tagihan->sum(
                fn (DataSPP $item) => max(0, $item->hitungSisaTagihan())
            ),
            'tagihanLunas' => $tagihanLunas,
            'tagihanMenunggak' => $jumlahTagihan - $tagihanLunas,
            'persentaseLunas' => $jumlahTagihan > 0
                ? (int) round($tagihanLunas / $jumlahTagihan * 100)
                : 0,
            'pembayaranBulanIni' => (int) Pembayaran::whereYear('tanggal_bayar', now()->year)
                ->whereMonth('tanggal_bayar', now()->month)
                ->sum('nominal_bayar'),
            'hafalanBulanan' => $this->hafalanBulanan(),
            'aktivitas' => $this->aktivitas(),
        ];
    }

    /**
     * Jumlah setoran enam bulan terakhir, dihitung per bulan.
     *
     * @return array<int, array{bulan: string, jumlah: int}>
     */
    private function hafalanBulanan(): array
    {
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $mulai = now()->subMonths(5)->startOfMonth()->toDateString();

        $perBulan = SetoranHafalan::where('tanggal', '>=', $mulai)
            ->get(['tanggal'])
            ->groupBy(fn (SetoranHafalan $item) => $item->tanggal->format('Y-m'));

        $hasil = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $hasil[] = [
                'bulan' => $namaBulan[(int) $bulan->format('n') - 1],
                'jumlah' => $perBulan->get($bulan->format('Y-m'))?->count() ?? 0,
            ];
        }

        return $hasil;
    }

    /**
     * Gabungan aktivitas santri, setoran, pembayaran, dan pelanggaran.
     *
     * @return Collection<int, array{waktu: mixed, judul: string, detail: string, url: string}>
     */
    private function aktivitas(): Collection
    {
        $aktivitas = collect();

        $aktivitas = $aktivitas->merge(
            Santri::latest()->take(3)->get()->map(fn (Santri $santri) => [
                'waktu' => $santri->created_at,
                'judul' => 'Santri baru ditambahkan',
                'detail' => $santri->nama_lengkap.' ('.$santri->nis.')',
                'url' => route('santri.edit', $santri),
            ])
        );

        $aktivitas = $aktivitas->merge(
            SetoranHafalan::with('santri')->latest('tanggal')->take(3)->get()->map(fn (SetoranHafalan $setoran) => [
                'waktu' => $setoran->tanggal,
                'judul' => 'Setoran hafalan diinput',
                'detail' => ($setoran->santri?->nama_lengkap ?? 'Santri')
                    .' — '.$setoran->surah.' (Hal. '.$setoran->ayat_mulai.')',
                'url' => route('monitoring.keaktifan'),
            ])
        );

        $aktivitas = $aktivitas->merge(
            Pembayaran::with('dataSpp.santri')->latest()->take(3)->get()->map(fn (Pembayaran $pembayaran) => [
                'waktu' => $pembayaran->tanggal_bayar,
                'judul' => 'Pembayaran SPP diterima',
                'detail' => ($pembayaran->dataSpp?->santri?->nama_lengkap ?? 'Santri')
                    .' — Rp '.number_format($pembayaran->nominal_bayar, 0, ',', '.'),
                'url' => route('spp.cari'),
            ])
        );

        $aktivitas = $aktivitas->merge(
            Pelanggaran::with('santri')->latest('tanggal')->take(2)->get()->map(fn (Pelanggaran $pelanggaran) => [
                'waktu' => $pelanggaran->tanggal,
                'judul' => 'Pelanggaran baru',
                'detail' => ($pelanggaran->santri?->nama_lengkap ?? 'Santri')
                    .' — '.$pelanggaran->kategori,
                'url' => route('pelanggaran.index'),
            ])
        );

        return $aktivitas->sortByDesc('waktu')->take(6)->values();
    }
}
