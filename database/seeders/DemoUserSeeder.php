<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['username' => 'admin', 'nama' => 'Abdul Hakim', 'role' => 'admin', 'nip' => null],
            ['username' => 'pengampu', 'nama' => 'Ridwan Abdullah', 'role' => 'pengampu', 'nip' => '198703122019011001'],
            ['username' => 'pengampu2', 'nama' => 'Nurul Hidayah', 'role' => 'pengampu', 'nip' => '198807152019012004'],
            ['username' => 'guru1', 'nama' => 'Ahmad Fauzi', 'role' => 'guru', 'nip' => '198901012020011001'],
            ['username' => 'guru2', 'nama' => 'Siti Aminah', 'role' => 'guru', 'nip' => '199002022020012002'],
            ['username' => 'guru3', 'nama' => 'Muhammad Rizky', 'role' => 'guru', 'nip' => '199105032021011003'],
            ['username' => 'wali1', 'nama' => 'Siti Aisyah', 'role' => 'wali_santri', 'nip' => null],
            ['username' => 'wali2', 'nama' => 'Muhammad Yunus', 'role' => 'wali_santri', 'nip' => null],
        ];

        foreach ($akun as $data) {
            $user = User::updateOrCreate(
                ['username' => $data['username']],
                [
                    'nama' => $data['nama'],
                    'email' => null,
                    'no_telepon' => '081234567890',
                    'nip' => $data['nip'],
                    'password' => '123',
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$data['role']]);
        }
    }
}
