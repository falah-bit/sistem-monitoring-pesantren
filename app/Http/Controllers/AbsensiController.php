<?php

namespace App\Http\Controllers;

use App\Enums\StatusAbsensi;
use App\Http\Requests\AbsensiRequest;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Santri;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(Request $request): View
    {
        // Normalisasi tanggal jika dikirim dalam format dd/mm/yyyy
        if ($request->filled('tanggal')) {
            $val = trim((string) $request->input('tanggal'));
            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $val, $matches)) {
                $request->merge([
                    'tanggal' => sprintf('%04d-%02d-%02d', (int) $matches[3], (int) $matches[2], (int) $matches[1]),
                ]);
            }
        }

        $filter = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', Rule::enum(StatusAbsensi::class)],
            'kelas_id' => ['nullable', 'integer'],
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $user = $request->user();
        $query = Absensi::with(['santri.kelas', 'guru']);

        if ($user->hasRole('guru')) {
            $query->whereHas('santri', fn (Builder $q) => $q->diKelasGuru($user->id));
        } elseif ($user->hasRole('wali_santri')) {
            $query->whereHas('santri', fn (Builder $q) => $q->milikWali($user->id));
        }

        if (! empty($filter['kelas_id'])) {
            $query->whereHas('santri', fn (Builder $q) => $q->where('kelas_id', $filter['kelas_id']));
        }

        $query->when($filter['tanggal'] ?? null, fn (Builder $q, string $tanggal) => $q->whereDate('tanggal', $tanggal))
            ->when($filter['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status));

        $absensi = (clone $query)
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $ringkasan = [];

        foreach (StatusAbsensi::cases() as $status) {
            $ringkasan[$status->value] = (clone $query)->where('status', $status->value)->count();
        }

        $totalAbsen = array_sum($ringkasan);
        $kpi = [
            'hadir' => $ringkasan[StatusAbsensi::Hadir->value] ?? 0,
            'hadir_pct' => $totalAbsen > 0 ? round((($ringkasan[StatusAbsensi::Hadir->value] ?? 0) / $totalAbsen) * 100, 1) : 0,
            'izin' => ($ringkasan[StatusAbsensi::Izin->value] ?? 0) + ($ringkasan[StatusAbsensi::Sakit->value] ?? 0),
            'izin_pct' => $totalAbsen > 0 ? round(((($ringkasan[StatusAbsensi::Izin->value] ?? 0) + ($ringkasan[StatusAbsensi::Sakit->value] ?? 0)) / $totalAbsen) * 100, 1) : 0,
            'alpha' => $ringkasan[StatusAbsensi::Alpa->value] ?? 0,
            'alpha_pct' => $totalAbsen > 0 ? round((($ringkasan[StatusAbsensi::Alpa->value] ?? 0) / $totalAbsen) * 100, 1) : 0,
        ];

        // Rekap Santri Diatur per Bulan (Reset otomatis setiap tanggal 1 bulan baru)
        $selectedBulan = ! empty($filter['bulan'])
            ? $filter['bulan']
            : (! empty($filter['tanggal']) ? substr($filter['tanggal'], 0, 7) : today()->format('Y-m'));

        [$tahunRekap, $bulanRekap] = explode('-', $selectedBulan);

        // Ambil data absensi selama bulan terpilih (dari tanggal 1 sd akhir bulan)
        $queryRekap = Absensi::with(['santri.kelas', 'guru'])
            ->whereYear('tanggal', (int) $tahunRekap)
            ->whereMonth('tanggal', (int) $bulanRekap);

        if ($user->hasRole('guru')) {
            $queryRekap->whereHas('santri', fn (Builder $q) => $q->diKelasGuru($user->id));
        } elseif ($user->hasRole('wali_santri')) {
            $queryRekap->whereHas('santri', fn (Builder $q) => $q->milikWali($user->id));
        }

        if (! empty($filter['kelas_id'])) {
            $queryRekap->whereHas('santri', fn (Builder $q) => $q->where('kelas_id', $filter['kelas_id']));
        }

        if (! empty($filter['status'])) {
            $queryRekap->where('status', $filter['status']);
        }

        $allAbsensiBulan = $queryRekap->get();

        // Santri yang masuk dalam rekap: seluruh santri bimbingan di kelas terpilih agar tidak hilang saat pilih tanggal baru
        $daftarSantriRekapQuery = Santri::with('kelas');
        if ($user->hasRole('guru')) {
            $daftarSantriRekapQuery->diKelasGuru($user->id);
        } elseif ($user->hasRole('wali_santri')) {
            $daftarSantriRekapQuery->milikWali($user->id);
        }

        if (! empty($filter['kelas_id'])) {
            $daftarSantriRekapQuery->where('kelas_id', $filter['kelas_id']);
        }

        if (! empty($filter['status'])) {
            $santriIdsWithStatus = $allAbsensiBulan->pluck('santri_id')->unique();
            $daftarSantriRekapQuery->whereIn('id', $santriIdsWithStatus);
        }

        $rekap = $daftarSantriRekapQuery->orderBy('nama_lengkap')->get()->map(function ($santriItem) use ($allAbsensiBulan, $filter) {
            $absensiSantri = $allAbsensiBulan->where('santri_id', $santriItem->id);

            $jumlah = [];
            foreach (StatusAbsensi::cases() as $st) {
                $jumlah[$st->value] = $absensiSantri->where('status', $st->value)->count();
            }

            // Catatan yang relevan: jika difilter tanggal spesifik, hanya catatan di tanggal tersebut
            if (! empty($filter['tanggal'])) {
                $catatanList = $absensiSantri->filter(fn ($a) => $a->tanggal?->toDateString() === $filter['tanggal'])->pluck('catatan')->filter()->unique()->values();
            } else {
                $catatanList = $absensiSantri->pluck('catatan')->filter()->unique()->values();
            }

            return [
                'santri' => $santriItem,
                'jumlah' => $jumlah,
                'total' => $absensiSantri->count(),
                'catatan' => $catatanList,
            ];
        });

        $santri = $user->hasRole('guru')
            ? Santri::diKelasGuru($user->id)->orderBy('nama_lengkap')->get(['id', 'nis', 'nama_lengkap', 'kelas_id'])
            : collect();

        $santriId = $user->hasRole('guru') ? ($request->integer('santri_id') ?: null) : null;
        abort_if($santriId !== null && ! $santri->contains('id', $santriId), 403);

        $kelasList = $user->hasRole('guru')
            ? $user->kelasDiampu()->orderBy('nama_kelas')->get()
            : Kelas::orderBy('nama_kelas')->get();

        $selectedTanggal = $filter['tanggal'] ?? today()->toDateString();
        $selectedKelasId = isset($filter['kelas_id']) && $filter['kelas_id'] !== ''
            ? (int) $filter['kelas_id']
            : ($user->hasRole('guru') ? $kelasList->first()?->id : null);

        // Ambil seluruh santri di kelas terpilih untuk lembar presensi kelas
        $santriKelas = $user->hasRole('guru') && $selectedKelasId
            ? Santri::where('kelas_id', $selectedKelasId)
                ->whereHas('kelas', fn (Builder $q) => $q->where('guru_id', $user->id))
                ->orderBy('nama_lengkap')
                ->with(['absensi' => fn ($q) => $q->whereDate('tanggal', $selectedTanggal)])
                ->get()
            : collect();

        return view('absensi.index', [
            'absensi' => $absensi,
            'rekap' => $rekap,
            'ringkasan' => $ringkasan,
            'kpi' => $kpi,
            'filter' => $filter,
            'santri' => $santri,
            'santriId' => $santriId,
            'kelasList' => $kelasList,
            'selectedKelasId' => $selectedKelasId,
            'selectedTanggal' => $selectedTanggal,
            'selectedBulan' => $selectedBulan,
            'santriKelas' => $santriKelas,
            'statuses' => StatusAbsensi::cases(),
        ]);
    }

    public function store(AbsensiRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Absensi::simpan($data, Santri::findOrFail($data['santri_id']), $request->user());

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil disimpan.');
    }

    public function batchStore(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->hasRole('guru'), 403);

        $validated = $request->validate([
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'kehadiran' => ['required', 'array'],
            'kehadiran.*.santri_id' => ['required', 'integer', 'exists:santri,id'],
            'kehadiran.*.status' => ['nullable', Rule::enum(StatusAbsensi::class)],
            'kehadiran.*.catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $santriBinaan = Santri::where('kelas_id', $validated['kelas_id'])
            ->whereHas('kelas', fn (Builder $q) => $q->where('guru_id', $user->id))
            ->get()
            ->keyBy('id');

        $rowsWithStatus = collect($validated['kehadiran'])->filter(fn ($row) => ! empty($row['status']));
        if ($rowsWithStatus->isEmpty()) {
            return redirect()->back()->with('error', 'Silakan pilih status kehadiran santri terlebih dahulu atau gunakan tombol Tandai Semua Hadir.');
        }

        DB::transaction(function () use ($validated, $santriBinaan, $user) {
            foreach ($validated['kehadiran'] as $row) {
                $santriId = (int) $row['santri_id'];
                $status = $row['status'] ?? null;
                if (! empty($status) && $santri = $santriBinaan->get($santriId)) {
                    Absensi::simpan([
                        'santri_id' => $santri->id,
                        'tanggal' => $validated['tanggal'],
                        'status' => $status,
                        'catatan' => $row['catatan'] ?? null,
                    ], $santri, $user);
                }
            }
        });

        return redirect()->route('absensi.index', [
            'kelas_id' => $validated['kelas_id'],
            'tanggal' => $validated['tanggal'],
        ])->with('success', 'Presensi santri kelas berhasil disimpan.');
    }
}
