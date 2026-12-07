<?php

namespace App\Http\Controllers;

use App\Enums\StatusTindakLanjut;
use App\Enums\TingkatPelanggaran;
use App\Http\Requests\PelanggaranRequest;
use App\Http\Requests\TindakLanjutRequest;
use App\Models\Pelanggaran;
use App\Models\Santri;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PelanggaranController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'pengampu', 'wali_santri']), 403);

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tingkat' => ['nullable', Rule::enum(TingkatPelanggaran::class)],
            'status' => ['nullable', Rule::enum(StatusTindakLanjut::class)],
        ]);

        $user = $request->user();
        $query = Pelanggaran::with(['santri.kelas', 'pengampu'])
            ->terlihatOleh($user)
            ->when($filter['q'] ?? null, fn (Builder $p, string $keyword) => $p
                ->whereHas('santri', fn (Builder $s) => $s->cari($keyword)))
            ->when($filter['tingkat'] ?? null, fn (Builder $p, string $tingkat) => $p->where('tingkat', $tingkat))
            ->when($filter['status'] ?? null, fn (Builder $p, string $status) => $p->where('status', $status));

        $pelanggaran = (clone $query)
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $ringkasan = [];

        foreach (StatusTindakLanjut::cases() as $status) {
            $ringkasan[$status->value] = (clone $query)->where('status', $status->value)->count();
        }

        $santri = $user->hasRole('pengampu')
            ? Santri::orderBy('nama_lengkap')->get(['id', 'nis', 'nama_lengkap'])
            : collect();

        return view('pelanggaran.index', [
            'pelanggaran' => $pelanggaran,
            'ringkasan' => $ringkasan,
            'filter' => $filter,
            'santri' => $santri,
            'tingkatOptions' => TingkatPelanggaran::cases(),
            'statusOptions' => StatusTindakLanjut::cases(),
            'bisaTulis' => $user->hasRole('pengampu'),
        ]);
    }

    public function create(): View
    {
        return view('pelanggaran.create', [
            'santri' => Santri::orderBy('nama_lengkap')->get(['id', 'nis', 'nama_lengkap']),
            'tingkatOptions' => TingkatPelanggaran::cases(),
        ]);
    }

    public function store(PelanggaranRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Pelanggaran::catat($data, Santri::findOrFail($data['santri_id']), $request->user());

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Pelanggaran berhasil dicatat.');
    }

    public function edit(Pelanggaran $pelanggaran): View
    {
        return view('pelanggaran.edit', [
            'pelanggaran' => $pelanggaran->load('santri'),
            'statusOptions' => StatusTindakLanjut::cases(),
        ]);
    }

    public function update(TindakLanjutRequest $request, Pelanggaran $pelanggaran): RedirectResponse
    {
        $pelanggaran->catatTindakLanjut($request->validated());

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Tindak lanjut berhasil disimpan.');
    }

    public function destroy(Pelanggaran $pelanggaran): RedirectResponse
    {
        $pelanggaran->delete();

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Pelanggaran berhasil dihapus.');
    }
}
