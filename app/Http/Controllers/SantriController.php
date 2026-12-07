<?php

namespace App\Http\Controllers;

use App\Enums\StatusSantri;
use App\Http\Requests\SantriRequest;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SantriController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'status' => ['nullable', Rule::enum(StatusSantri::class)],
            'tahun_ajaran' => ['nullable', 'string', 'max:20'],
        ]);

        $santri = Santri::daftar()
            ->cari($filter['q'] ?? null)
            ->diKelas(isset($filter['kelas_id']) ? (int) $filter['kelas_id'] : null)
            ->berdasarkanStatus($filter['status'] ?? null)
            ->diTahunAjaran($filter['tahun_ajaran'] ?? null)
            ->paginate(15)
            ->withQueryString();

        return view('santri.index', [
            'santri' => $santri,
            'keyword' => $filter['q'] ?? '',
            'filter' => $filter,
            'kelas' => Kelas::orderBy('nama_kelas')->get(['id', 'nama_kelas']),
            'statuses' => StatusSantri::cases(),
            'tahunAjaran' => Kelas::query()->distinct()->orderBy('tahun_ajaran')->pluck('tahun_ajaran'),
            'statistik' => Santri::statistikStatus(),
        ]);
    }

    public function create(): View
    {
        return view('santri.create', array_merge($this->dataForm(), ['santri' => null]));
    }

    public function store(SantriRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Santri::simpan(
            $this->dataSantri($validated),
            $this->dataAlamat($validated),
            $validated['wali_nama'] ?? null
        );

        return redirect()->route('santri.index')->with('success', 'Santri berhasil ditambahkan.');
    }

    public function edit(Santri $santri): View
    {
        return view('santri.edit', array_merge($this->dataForm(), compact('santri')));
    }

    public function update(SantriRequest $request, Santri $santri): RedirectResponse
    {
        $validated = $request->validated();
        $santri->perbarui(
            $this->dataSantri($validated),
            $this->dataAlamat($validated),
            $validated['wali_nama'] ?? null
        );

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil diperbarui.');
    }

    public function destroy(Santri $santri): RedirectResponse
    {
        $hasil = $santri->hapusDenganAman();

        $pesan = $hasil === 'dinonaktifkan'
            ? 'Santri memiliki riwayat; status diubah menjadi NONAKTIF dan data disimpan.'
            : 'Santri berhasil dihapus.';

        return redirect()->route('santri.index')->with('success', $pesan);
    }

    /**
     * @return array<string, mixed>
     */
    private function dataForm(): array
    {
        return [
            'kelas' => Kelas::orderBy('nama_kelas')->get(['id', 'nama_kelas']),
            'wali' => User::role('wali_santri')->orderBy('nama')->get(['id', 'nama', 'username']),
            'statuses' => StatusSantri::cases(),
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function dataSantri(array $validated): array
    {
        return [
            'nis' => $validated['nis'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'kelas_id' => $validated['kelas_id'],
            'status' => $validated['status'],
            'wali_id' => ($validated['wali_id'] ?? null) === '__new__'
                ? null
                : ($validated['wali_id'] ?? null),
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function dataAlamat(array $validated): array
    {
        return [
            'jalan' => $validated['jalan'],
            'desa' => $validated['desa'],
            'kecamatan' => $validated['kecamatan'],
            'kabupaten' => $validated['kabupaten'],
        ];
    }
}
