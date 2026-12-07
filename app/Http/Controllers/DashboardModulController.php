<?php

namespace App\Http\Controllers;

use App\Enums\StatusAbsensi;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\User;
use App\Services\PortalWali;
use App\Services\RingkasanAdmin;
use Illuminate\View\View;

class DashboardModulController extends Controller
{
    public function santri(RingkasanAdmin $ringkasan): View
    {
        return view('dashboard.santri', ['data' => $ringkasan->dashboard()]);
    }

    public function guru(): View
    {
        $user = auth()->user();

        $data = [
            'jumlahGuru' => User::role('guru')->count(),
            'jumlahKelas' => Kelas::count(),
            'totalSantri' => 0,
            'setoranHariIni' => 0,
            'hadirHariIni' => 0,
            'absensiHariIniFormatted' => '0 / 0',
            'belumSetorCount' => 0,
            'kelasDiampu' => collect(),
            'jadwalMengajar' => [],
            'setoranTerbaru' => collect(),
            'perluPerhatian' => [],
        ];

        if ($user->hasRole('guru')) {
            $kelasDiampu = $user->kelasDiampu()->withCount('santri')->get();
            $data['kelasDiampu'] = $kelasDiampu;

            $totalSantri = Santri::diKelasGuru($user->id)->count();
            $data['totalSantri'] = $totalSantri;

            $setoranHariIni = SetoranHafalan::where('guru_id', $user->id)
                ->whereDate('tanggal', today())
                ->count();
            $data['setoranHariIni'] = $setoranHariIni;

            $hadirHariIni = Absensi::whereHas('santri', fn ($q) => $q->diKelasGuru($user->id))
                ->whereDate('tanggal', today())
                ->where('status', StatusAbsensi::Hadir->value)
                ->count();
            $data['hadirHariIni'] = $hadirHariIni;
            $data['absensiHariIniFormatted'] = "{$hadirHariIni} / {$totalSantri}";

            $santriSudahSetor = SetoranHafalan::where('guru_id', $user->id)
                ->whereDate('tanggal', today())
                ->distinct('santri_id')
                ->count('santri_id');
            $data['belumSetorCount'] = max(0, $totalSantri - $santriSudahSetor);

            // Jadwal Mengajar per kelas yang diampu
            $jadwalTemplates = [
                ['jam' => '07.00 – 08.30', 'jenis' => 'Tahfidz Al-Qur\'an'],
                ['jam' => '09.00 – 10.30', 'jenis' => 'Tahfidz & Tajwid'],
                ['jam' => '13.30 – 15.00', 'jenis' => 'Muraja\'ah'],
            ];

            $jadwalList = [];
            foreach ($kelasDiampu as $idx => $kls) {
                $template = $jadwalTemplates[$idx % count($jadwalTemplates)];
                $jadwalList[] = [
                    'jam' => $template['jam'],
                    'nama_kelas' => $kls->nama_kelas,
                    'keterangan' => $template['jenis'],
                    'santri_count' => $kls->santri_count,
                ];
            }
            $data['jadwalMengajar'] = $jadwalList;

            // 5 Setoran Hafalan Terbaru
            $data['setoranTerbaru'] = SetoranHafalan::with(['santri.kelas'])
                ->where('guru_id', $user->id)
                ->latest('tanggal')
                ->latest('id')
                ->take(5)
                ->get();

            // Santri yang Perlu Perhatian
            $santriBinaan = Santri::diKelasGuru($user->id)
                ->with([
                    'kelas',
                    'setoranHafalan' => fn ($q) => $q->latest('tanggal')->take(1),
                    'absensi' => fn ($q) => $q->latest('tanggal')->take(5),
                ])
                ->get();

            $perluPerhatian = [];
            foreach ($santriBinaan as $s) {
                $lastSetoran = $s->setoranHafalan->first();
                $diffDays = $lastSetoran ? (int) $lastSetoran->tanggal->diffInDays(today()) : 999;

                $absenCount = $s->absensi->whereIn('status', [StatusAbsensi::Alpa->value, StatusAbsensi::Izin->value])->count();

                if ($diffDays >= 3) {
                    $perluPerhatian[] = [
                        'santri' => $s,
                        'alasan' => $diffDays > 30 ? 'Belum pernah setor' : "Belum setor {$diffDays} hari",
                        'badge' => 'Penting',
                        'level' => 'danger',
                    ];
                } elseif ($absenCount >= 2) {
                    $perluPerhatian[] = [
                        'santri' => $s,
                        'alasan' => "Absensi {$absenCount} kali",
                        'badge' => 'Perlu Cek',
                        'level' => 'warning',
                    ];
                }
            }
            $data['perluPerhatian'] = array_slice($perluPerhatian, 0, 4);
        }

        return view('dashboard.guru', compact('data'));
    }

    public function pengampu(): View
    {
        $data = [
            'jumlahPengampu' => User::role('pengampu')->count(),
            'jumlahSantri' => Santri::count(),
            'totalPelanggaran' => Pelanggaran::count(),
            'pelanggaranTerbaru' => Pelanggaran::with('santri.kelas')->latest('tanggal')->latest('id')->take(5)->get(),
        ];

        if (auth()->user()->hasRole('pengampu') || auth()->user()->hasRole('admin')) {
            $data['totalSetoranHafalan'] = SetoranHafalan::count();
        }

        return view('dashboard.pengampu', compact('data'));
    }

    public function wali(PortalWali $portal): View
    {
        $user = auth()->user();

        if ($user->hasRole('wali_santri')) {
            return view('dashboard.wali-santri', [
                'data' => $portal->dashboard($user),
            ]);
        }

        return view('dashboard.wali', [
            'jumlahWali' => User::role('wali_santri')->count(),
            'jumlahSantriBinaan' => Santri::whereNotNull('wali_id')->count(),
        ]);
    }
}
