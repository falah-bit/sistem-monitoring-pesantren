<?php

namespace App\Http\Controllers;

use App\Http\Requests\InfakRequest;
use App\Models\Infak;
use App\Models\Kelas;
use App\Models\Santri;
use App\Services\RingkasanKeuangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InfakController extends Controller
{
    public function index(Request $request, RingkasanKeuangan $ringkasan): View
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
        ]);

        $bulan = $filter['bulan'] ?? now()->format('Y-m');
        [$tahun, $bulanAngka] = explode('-', $bulan);
        $kelasId = isset($filter['kelas_id']) ? (int) $filter['kelas_id'] : null;
        $keyword = $filter['q'] ?? '';

        $santri = Santri::daftar()
            ->orderBy('nama_lengkap')
            ->get(['id', 'nis', 'nama_lengkap']);

        $riwayat = Infak::with(['santri', 'admin'])
            ->whereYear('tanggal_infak', $tahun)
            ->whereMonth('tanggal_infak', $bulanAngka)
            ->when($kelasId !== null, fn ($query) => $query
                ->whereHas('santri', fn ($q) => $q->where('kelas_id', $kelasId)))
            ->when($keyword !== '', fn ($query) => $query
                ->whereHas('santri', fn ($q) => $q
                    ->where('nama_lengkap', 'like', '%'.$keyword.'%')
                    ->orWhere('nis', 'like', '%'.$keyword.'%')))
            ->latest('tanggal_infak')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('infak.index', [
            'santri' => $santri,
            'riwayat' => $riwayat,
            'filter' => [...$filter, 'bulan' => $bulan],
            'keyword' => $keyword,
            'ringkasan' => $ringkasan->infak($bulan, $kelasId),
            'kelas' => Kelas::orderBy('nama_kelas')->get(['id', 'nama_kelas']),
        ]);
    }

    public function store(InfakRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $infak = Infak::catat(
            Santri::findOrFail((int) $validated['santri_id']),
            (int) $validated['nominal'],
            $validated['tanggal_infak'],
            $validated['catatan'] ?? null,
            $request->user()
        );

        return redirect()->route('infak.index')
            ->with('success', 'Infak berhasil disimpan. No. kuitansi: '.$infak->no_kuitansi.'.');
    }
}
