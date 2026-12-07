<?php

namespace Tests\Feature;

use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_boleh_membuka_daftar_santri(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/santri')
            ->assertOk()
            ->assertSee('Ahmad Zaki');
    }

    public function test_non_admin_ditolak_membuka_daftar_santri(): void
    {
        foreach (['wali1', 'guru1', 'pengampu'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)
                ->get('/santri')
                ->assertForbidden();
        }
    }

    public function test_non_admin_ditolak_menulis_data_santri(): void
    {
        $santri = Santri::firstOrFail();

        foreach (['wali1', 'guru1', 'pengampu'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)->get('/santri/create')->assertForbidden();
            $this->actingAs($user)->post('/santri', [])->assertForbidden();
            $this->actingAs($user)->get(route('santri.edit', $santri))->assertForbidden();
            $this->actingAs($user)->patch(route('santri.update', $santri), [])->assertForbidden();
            $this->actingAs($user)->delete(route('santri.destroy', $santri))->assertForbidden();
        }
    }

    public function test_wali_tidak_melihat_santri_wali_lain_di_portal(): void
    {
        $wali = User::where('username', 'wali1')->firstOrFail();

        $this->actingAs($wali)
            ->get(route('portal-wali.index'))
            ->assertOk()
            ->assertDontSee('Muhammad Rafa');
    }
}
