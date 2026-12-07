<?php

namespace App\Http\Controllers;

use App\Enums\StatusAbsensi;
use App\Enums\StatusSantri;
use App\Models\Santri;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SantriGuruController extends Controller
{
    public function index(Request $request): View|StreamedResponse
    {
        $user = $request->user();

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'kelas_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::enum(StatusSantri::class)],
        ]);

        $query = Santri::diKelasGuru($user->id)
            ->with([
                'kelas',
                'setoranHafalan' => fn ($q) => $q->latest('tanggal')->latest('id')->take(1),
                'absensi',
            ]);

        // Filter pencarian
        if (! empty($filter['q'])) {
            $keyword = '%'.$filter['q'].'%';
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('nama_lengkap', 'like', $keyword)
                    ->orWhere('nis', 'like', $keyword);
            });
        }

        // Filter kelas
        if (! empty($filter['kelas_id'])) {
            $query->where('kelas_id', $filter['kelas_id']);
        }

        // Filter status
        if (! empty($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        // Export data bimbingan
        if ($request->boolean('export')) {
            return $this->exportCsv($query->orderBy('nama_lengkap')->get());
        }

        $santri = $query->orderBy('nama_lengkap')->paginate(10)->withQueryString();

        // Kelas-kelas yang diampu guru ini untuk filter dan summary card
        $kelasDiampu = $user->kelasDiampu()->withCount('santri')->get();
        $totalSantri = Santri::diKelasGuru($user->id)->count();

        // Hitung persentase kehadiran per santri
        $santri->getCollection()->transform(function ($item) {
            $totalAbsen = $item->absensi->count();
            if ($totalAbsen === 0) {
                $item->persentase_kehadiran = 100;
            } else {
                $hadir = $item->absensi->where('status', StatusAbsensi::Hadir->value)->count();
                $item->persentase_kehadiran = round(($hadir / $totalAbsen) * 100);
            }

            return $item;
        });

        return view('guru.santri.index', [
            'santri' => $santri,
            'kelasDiampu' => $kelasDiampu,
            'totalSantri' => $totalSantri,
            'filter' => $filter,
            'statuses' => StatusSantri::cases(),
        ]);
    }

    private function exportCsv($daftarSantri): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="data-santri-bimbingan-'.now()->format('YmdHis').'.csv"',
        ];

        return response()->stream(function () use ($daftarSantri) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['No', 'NIS', 'Nama Lengkap', 'Kelas', 'Setoran Terakhir', 'Status']);

            foreach ($daftarSantri as $idx => $s) {
                $lastSetoran = $s->setoranHafalan->first();
                fputcsv($output, [
                    $idx + 1,
                    $s->nis,
                    $s->nama_lengkap,
                    $s->kelas?->nama_kelas ?? '-',
                    $lastSetoran ? $lastSetoran->tanggal->format('d/m/Y').' ('.$lastSetoran->surah.':'.$lastSetoran->ayat_mulai.'-'.$lastSetoran->ayat_selesai.')' : 'Belum Ada',
                    $s->status instanceof StatusSantri ? $s->status->label() : $s->status,
                ]);
            }

            fclose($output);
        }, 200, $headers);
    }
}
