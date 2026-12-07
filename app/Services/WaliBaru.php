<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class WaliBaru
{
    /**
     * Buat akun wali dari nama yang diketik di form santri.
     * Dipanggil di dalam transaksi yang sama dengan penyimpanan santri.
     */
    public static function buat(string $nama): User
    {
        $nama = trim($nama);
        $dasar = Str::limit(Str::slug($nama, '.') ?: 'wali', 40, '');
        $username = $dasar;
        $urutan = 2;

        while (User::where('username', $username)->exists()) {
            $username = $dasar.'.'.$urutan;
            $urutan++;
        }

        $wali = User::create([
            'username' => $username,
            'nama' => $nama,
            'email' => null,
            'no_telepon' => null,
            'nip' => null,
            'password' => '123',
            'email_verified_at' => now(),
        ]);
        $wali->syncRoles(['wali_santri']);

        return $wali;
    }
}
