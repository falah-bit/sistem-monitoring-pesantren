<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'pengampu', 'guru', 'wali_santri'] as $nama) {
            Role::firstOrCreate([
                'name' => $nama,
                'guard_name' => 'web',
            ]);
        }
    }
}
