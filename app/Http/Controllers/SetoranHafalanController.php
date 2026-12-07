<?php

namespace App\Http\Controllers;

use App\Enums\JenisSetoran;
use App\Http\Requests\SetoranHafalanRequest;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Support\DaftarSurah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SetoranHafalanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Santri::diKelasGuru($user->id)
            ->with([
                'kelas',
                'rekapHafalan',
                'setoranHafalan' => fn ($q) => $q->latest('tanggal')->latest('id'),
            ])
            ->orderBy('nama_lengkap');

        if ($q = $request->input('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nis', 'like', "%{$q}%");
            });
        }

        $santri = $query->paginate(15)->withQueryString();

        return view('setoran-hafalan.index', compact('santri'));
    }

    public function create(Request $request): View
    {
        $santri = Santri::diKelasGuru(auth()->id())
            ->with([
                'kelas',
                'setoranHafalan' => fn ($q) => $q->latest('tanggal')->latest('id'),
            ])
            ->orderBy('nama_lengkap')
            ->get();

        $santriId = $request->integer('santri_id') ?: null;
        abort_if($santriId !== null && ! $santri->contains('id', $santriId), 403);

        $daftarSurah = DaftarSurah::all();

        // Peta setoran terakhir & rekomendasi ayat berikutnya untuk setiap santri
        $riwayatTerakhir = $santri->mapWithKeys(function ($s) use ($daftarSurah) {
            $last = $s->setoranHafalan->first();
            if (! $last) {
                return [
                    $s->id => [
                        'ada_riwayat' => false,
                        'surah' => 'Al-Fatihah',
                        'surah_mulai' => 'Al-Fatihah',
                        'surah_selesai' => 'Al-Fatihah',
                        'ayat_mulai' => 1,
                        'ayat_selesai' => 7,
                        'tanggal' => null,
                        'jenis' => null,
                        'next_surah_mulai' => 'Al-Fatihah',
                        'next_surah_selesai' => 'Al-Fatihah',
                        'next_ayat_mulai' => 1,
                        'next_ayat_selesai' => 7,
                    ],
                ];
            }

            $surahTerakhir = $last->surah_selesai ?: ($last->surah_mulai ?: $last->surah);
            $curIndex = null;
            $maxAyat = 286;
            foreach ($daftarSurah as $idx => $surahItem) {
                if ($surahItem['nama'] === $surahTerakhir) {
                    $curIndex = $idx;
                    $maxAyat = $surahItem['jumlah_ayat'];
                    break;
                }
            }

            if ($last->ayat_selesai < $maxAyat) {
                $nextSurahMulai = $surahTerakhir;
                $nextAyatMulai = $last->ayat_selesai + 1;
                $nextSurahSelesai = $surahTerakhir;
                $nextAyatSelesai = min($nextAyatMulai + 9, $maxAyat);
            } else {
                if ($curIndex !== null && isset($daftarSurah[$curIndex + 1])) {
                    $nextSurahObj = $daftarSurah[$curIndex + 1];
                    $nextSurahMulai = $nextSurahObj['nama'];
                    $nextSurahSelesai = $nextSurahObj['nama'];
                    $nextAyatMulai = 1;
                    $nextAyatSelesai = min(10, $nextSurahObj['jumlah_ayat']);
                } else {
                    $nextSurahMulai = $surahTerakhir;
                    $nextSurahSelesai = $surahTerakhir;
                    $nextAyatMulai = 1;
                    $nextAyatSelesai = min(10, $maxAyat);
                }
            }

            return [
                $s->id => [
                    'ada_riwayat' => true,
                    'surah' => $last->surah,
                    'surah_mulai' => $last->surah_mulai ?: $last->surah,
                    'surah_selesai' => $last->surah_selesai ?: ($last->surah_mulai ?: $last->surah),
                    'ayat_mulai' => $last->ayat_mulai,
                    'ayat_selesai' => $last->ayat_selesai,
                    'tanggal' => $last->tanggal?->translatedFormat('d F Y'),
                    'jenis' => $last->jenis,
                    'next_surah_mulai' => $nextSurahMulai,
                    'next_surah_selesai' => $nextSurahSelesai,
                    'next_ayat_mulai' => $nextAyatMulai,
                    'next_ayat_selesai' => $nextAyatSelesai,
                ],
            ];
        });

        return view('setoran-hafalan.create', [
            'santri' => $santri,
            'santriId' => $santriId,
            'jenis' => JenisSetoran::cases(),
            'daftarSurah' => $daftarSurah,
            'riwayatTerakhir' => $riwayatTerakhir,
        ]);
    }

    public function store(SetoranHafalanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $santri = Santri::findOrFail($data['santri_id']);

        SetoranHafalan::simpan($data, $santri, $request->user());

        return redirect()->route('setoran-hafalan.index')
            ->with('success', 'Setoran hafalan berhasil disimpan.');
    }
}
