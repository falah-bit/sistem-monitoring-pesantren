<?php

namespace App\Http\Controllers;

use App\Http\Requests\StafRequest;
use App\Models\SetoranHafalan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StafController extends Controller
{
    private const LABEL = [
        'guru' => 'Data Guru',
        'pengampu' => 'Data Pengampu',
        'wali_santri' => 'Data Wali',
    ];

    private const TAMBAH = [
        'guru' => '+ Tambah Guru',
        'pengampu' => '+ Tambah Pengampu',
        'wali_santri' => '+ Tambah Wali',
    ];

    private const PERAN_LABEL = [
        'guru' => 'guru',
        'pengampu' => 'pengampu',
        'wali_santri' => 'wali',
    ];

    private const SLUG = [
        'guru' => 'guru',
        'pengampu' => 'pengampu',
        'wali_santri' => 'wali',
    ];

    public function index(Request $request, string $peran): View
    {
        $this->validasiPeran($peran);

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
        ]);

        $keyword = trim($filter['q'] ?? '');

        $staf = User::role($peran)
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('username', 'like', "%{$keyword}%")
                        ->orWhere('nip', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('staf.index', [
            'staf' => $staf,
            'peran' => $peran,
            'slug' => self::SLUG[$peran],
            'judul' => self::LABEL[$peran],
            'tombolTambah' => self::TAMBAH[$peran],
            'peranLabel' => self::PERAN_LABEL[$peran],
            'keyword' => $keyword,
        ]);
    }

    public function create(string $peran): View
    {
        $this->validasiPeran($peran);

        return view('staf.create', [
            'peran' => $peran,
            'slug' => self::SLUG[$peran],
            'judul' => self::LABEL[$peran],
            'staf' => null,
        ]);
    }

    public function store(StafRequest $request, string $peran): RedirectResponse
    {
        $this->validasiPeran($peran);

        $validated = $request->validated();

        $staf = User::create([
            'username' => $validated['username'],
            'nama' => $validated['nama'],
            'email' => $validated['email'] ?? null,
            'no_telepon' => $validated['no_telepon'] ?? null,
            'nip' => $validated['nip'] ?? null,
            'password' => $validated['password'] ?? '123',
            'email_verified_at' => now(),
        ]);
        $staf->syncRoles([$peran]);

        return redirect()->route(self::SLUG[$peran].'.index')
            ->with('success', self::LABEL[$peran].' berhasil ditambahkan.');
    }

    public function edit(User $staf, string $peran): View
    {
        $this->validasiPeran($peran);
        abort_unless($staf->hasRole($peran), 404);

        return view('staf.edit', [
            'staf' => $staf,
            'peran' => $peran,
            'slug' => self::SLUG[$peran],
            'judul' => self::LABEL[$peran],
        ]);
    }

    public function update(StafRequest $request, User $staf, string $peran): RedirectResponse
    {
        $this->validasiPeran($peran);
        abort_unless($staf->hasRole($peran), 404);

        $validated = $request->validated();

        $staf->update([
            'username' => $validated['username'],
            'nama' => $validated['nama'],
            'email' => $validated['email'] ?? null,
            'no_telepon' => $validated['no_telepon'] ?? null,
            'nip' => $validated['nip'] ?? null,
        ]);

        if (! empty($validated['password'])) {
            $staf->update(['password' => $validated['password']]);
        }

        $roles = array_unique(array_merge($staf->roles->pluck('name')->all(), [$peran]));
        $staf->syncRoles($roles);

        return redirect()->route(self::SLUG[$peran].'.index')
            ->with('success', self::LABEL[$peran].' berhasil diperbarui.');
    }

    public function destroy(Request $request, User $staf, string $peran): RedirectResponse
    {
        $this->validasiPeran($peran);
        abort_unless($staf->hasRole($peran), 404);
        abort_if($request->user()->is($staf), 403, 'Admin tidak dapat menghapus akunnya sendiri.');

        $staf->removeRole($peran);

        $masihDipakai = $staf->kelasDiampu()->exists()
            || $staf->santriBinaan()->exists()
            || SetoranHafalan::where('guru_id', $staf->id)->exists();

        if ($staf->roles()->count() === 0 && ! $masihDipakai) {
            $staf->delete();
            $pesan = self::LABEL[$peran].' berhasil dihapus.';
        } else {
            $pesan = 'Peran '.self::PERAN_LABEL[$peran].' dilepas; akun tetap disimpan karena memiliki data terkait.';
        }

        return redirect()->route(self::SLUG[$peran].'.index')->with('success', $pesan);
    }

    private function validasiPeran(string $peran): void
    {
        abort_unless(array_key_exists($peran, self::LABEL), 404);
    }
}
