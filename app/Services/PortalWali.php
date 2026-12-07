<?php

namespace App\Services;

use App\Enums\StatusAbsensi;
use App\Enums\StatusPembayaran;
use App\Enums\StatusSantri;
use App\Enums\StatusTindakLanjut;
use App\Models\Absensi;
use App\Models\Pelanggaran;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\User;
use App\Support\DaftarSurah;
use Illuminate\Support\Collection;

class PortalWali
{
    /**
     * Ringkasan dashboard khusus role wali_santri (hanya untuk anak-anak milik wali).
     *
     * @return array<string, mixed>
     */
    public function dashboard(User $wali): array
    {
        $anak = $this->ringkasan($wali);
        $santriIds = $anak->map(fn (array $item) => $item['santri']->id)->values();

        $totalSetoran = $anak->sum('total_setoran');
        $totalAyat = $anak->sum('total_ayat');
        $hadir = $anak->sum('hadir');
        $totalAbsensi = $anak->sum('total_absensi');

        $setoranTerbaru = $santriIds->isNotEmpty()
            ? SetoranHafalan::with(['santri.kelas', 'guru'])
                ->whereIn('santri_id', $santriIds)
                ->latest('tanggal')
                ->latest('id')
                ->take(5)
                ->get()
                ->each(function (SetoranHafalan $item): void {
                    $sm = $item->surah_mulai ?: $item->surah;
                    $ss = $item->surah_selesai ?: $sm;
                    $item->setAttribute(
                        'jumlah_ayat_terhitung',
                        DaftarSurah::hitungJumlahAyat($sm, $item->ayat_mulai, $ss, $item->ayat_selesai)
                    );
                })
            : collect();

        $absensiTerbaru = $santriIds->isNotEmpty()
            ? Absensi::with(['santri.kelas'])
                ->whereIn('santri_id', $santriIds)
                ->latest('tanggal')
                ->latest('id')
                ->take(5)
                ->get()
            : collect();

        $pelanggaranTerbaru = $santriIds->isNotEmpty()
            ? Pelanggaran::with(['santri.kelas'])
                ->whereIn('santri_id', $santriIds)
                ->latest('tanggal')
                ->latest('id')
                ->take(3)
                ->get()
            : collect();

        return [
            'anak' => $anak,
            'jumlahAnak' => $anak->count(),
            'totalSetoran' => $totalSetoran,
            'totalAyat' => $totalAyat,
            'hadir' => $hadir,
            'totalAbsensi' => $totalAbsensi,
            'rataKehadiran' => $totalAbsensi > 0 ? round($hadir / $totalAbsensi * 100, 1) : 0,
            'totalPelanggaran' => $anak->sum('jumlah_pelanggaran'),
            'totalSisaTagihan' => $anak->sum('total_sisa_tagihan'),
            'setoranTerbaru' => $setoranTerbaru,
            'absensiTerbaru' => $absensiTerbaru,
            'pelanggaranTerbaru' => $pelanggaranTerbaru,
        ];
    }

    /**
     * Ringkasan read-only untuk seluruh anak milik seorang wali.
     * Scope wali dipakai di sini agar tidak mungkin melihat santri lain.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function ringkasan(User $wali): Collection
    {
        return Santri::milikWali($wali->id)
            ->with(['kelas', 'setoranHafalan', 'absensi', 'pelanggaran', 'dataSpp'])
            ->orderBy('nama_lengkap')
            ->get()
            ->map(fn (Santri $santri) => $this->ringkas($santri));
    }

    /**
     * @return array<string, mixed>
     */
    private function ringkas(Santri $santri): array
    {
        $setoran = $santri->setoranHafalan;
        $absensi = $santri->absensi;
        $pelanggaran = $santri->pelanggaran;
        $tagihan = $santri->dataSpp->sortByDesc('bulan_tagihan');
        $tagihanTerbaru = $tagihan->first();

        $totalAbsensi = $absensi->count();
        $hadir = $absensi->where('status', StatusAbsensi::Hadir->value)->count();
        $absensiTerakhir = $absensi->sortByDesc('tanggal')->first();
        $pelanggaranTerakhir = $pelanggaran->sortByDesc('tanggal')->first();

        return [
            'santri' => $santri,
            'nama' => $santri->nama_lengkap,
            'nis' => $santri->nis,
            'kelas' => $santri->kelas?->nama_kelas ?? '-',
            'status' => StatusSantri::tryFrom((string) $santri->status)?->label() ?? $santri->status,
            'total_setoran' => $setoran->count(),
            'total_ayat' => $setoran->sum(function ($item) {
                $sm = $item->surah_mulai ?: $item->surah;
                $ss = $item->surah_selesai ?: $sm;

                return DaftarSurah::hitungJumlahAyat($sm, $item->ayat_mulai, $ss, $item->ayat_selesai);
            }),
            'tanggal_setoran_terakhir' => $setoran->max('tanggal')?->toDateString() ?? '-',
            'hadir' => $hadir,
            'total_absensi' => $totalAbsensi,
            'persentase_hadir' => $totalAbsensi > 0 ? round($hadir / $totalAbsensi * 100, 1) : 0,
            'status_absensi_terakhir' => $absensiTerakhir
                ? (StatusAbsensi::tryFrom((string) $absensiTerakhir->status)?->label() ?? $absensiTerakhir->status)
                : '-',
            'jumlah_pelanggaran' => $pelanggaran->count(),
            'pelanggaran_terakhir' => $pelanggaranTerakhir
                ? $pelanggaranTerakhir->tanggal.' — '.$pelanggaranTerakhir->kategori.' ('
                    .(StatusTindakLanjut::tryFrom((string) $pelanggaranTerakhir->status)?->label() ?? $pelanggaranTerakhir->status).')'
                : '-',
            'tagihan_bulan' => $tagihanTerbaru?->bulan_tagihan ?? '-',
            'tagihan_nominal' => $tagihanTerbaru?->nominal_tagihan ?? 0,
            'tagihan_dibayar' => $tagihanTerbaru?->total_dibayar ?? 0,
            'tagihan_sisa' => $tagihanTerbaru
                ? $tagihanTerbaru->nominal_tagihan - $tagihanTerbaru->total_dibayar
                : 0,
            'tagihan_status' => $tagihanTerbaru
                ? (StatusPembayaran::tryFrom((string) $tagihanTerbaru->status)?->label() ?? $tagihanTerbaru->status)
                : '-',
            'total_sisa_tagihan' => $tagihan->sum(fn ($item) => $item->nominal_tagihan - $item->total_dibayar),
        ];
    }
}
