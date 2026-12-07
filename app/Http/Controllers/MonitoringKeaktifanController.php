<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\SetoranHafalan;
use App\Services\MonitoringKeaktifan;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MonitoringKeaktifanController extends Controller
{
    public function __construct(private readonly MonitoringKeaktifan $monitoring) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $filter = [
            'q' => $validated['q'] ?? null,
            'kelas_id' => isset($validated['kelas_id']) ? (int) $validated['kelas_id'] : null,
            'bulan' => $validated['bulan'] ?? null,
        ];

        $laporan = $this->monitoring->laporan(
            $filter,
            $request->integer('page') ?: 1
        );

        return view('monitoring.keaktifan', [
            'data' => $laporan['data']->withQueryString(),
            'ringkasan' => $laporan['ringkasan'],
            'filter' => $filter,
            'kelas' => Kelas::orderBy('nama_kelas')->get(['id', 'nama_kelas']),
            'bulanOptions' => $this->bulanOptions(),
        ]);
    }

    /**
     * Daftar bulan diambil dari setoran dan absensi. Normalisasi dilakukan di PHP
     * agar tidak memakai fungsi tanggal spesifik SQLite/PostgreSQL.
     *
     * @return Collection<int, string>
     */
    private function bulanOptions(): Collection
    {
        return SetoranHafalan::query()
            ->get(['tanggal'])
            ->pluck('tanggal')
            ->merge(Absensi::query()->get(['tanggal'])->pluck('tanggal'))
            ->filter()
            ->map(fn ($tanggal) => $tanggal instanceof CarbonInterface
                ? $tanggal->format('Y-m')
                : Carbon::parse($tanggal)->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();
    }
}
