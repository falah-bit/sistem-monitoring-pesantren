<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_diarahkan_ke_dashboard_santri(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('dashboard.santri'));

        $this->actingAs($admin)
            ->get(route('dashboard.santri'))
            ->assertOk()
            ->assertSee('Dashboard Santri')
            ->assertSee('Total Santri')
            ->assertSee('Total Tunggakan');
    }

    public function test_guru_diarahkan_ke_dashboard_guru(): void
    {
        $guru = User::where('username', 'guru1')->firstOrFail();

        $this->actingAs($guru)
            ->get('/dashboard')
            ->assertRedirect(route('dashboard.guru'));

        $this->actingAs($guru)
            ->get(route('dashboard.guru'))
            ->assertOk()
            ->assertSee('Dashboard Guru')
            ->assertSee('Kelas Diampu')
            ->assertSee('Setoran Hari Ini')
            ->assertDontSee('Total Tunggakan');
    }

    public function test_pengampu_diarahkan_ke_dashboard_pengampu(): void
    {
        $pengampu = User::where('username', 'pengampu')->firstOrFail();

        $this->actingAs($pengampu)
            ->get('/dashboard')
            ->assertRedirect(route('dashboard.pengampu'));

        $this->actingAs($pengampu)
            ->get(route('dashboard.pengampu'))
            ->assertOk()
            ->assertSee('Dashboard Pengampu')
            ->assertSee('Total Setoran Hafalan');
    }

    public function test_wali_diarahkan_ke_dashboard_wali(): void
    {
        $wali = User::where('username', 'wali1')->firstOrFail();

        $this->actingAs($wali)
            ->get('/dashboard')
            ->assertRedirect(route('dashboard.wali'));

        $this->actingAs($wali)
            ->get(route('dashboard.wali'))
            ->assertOk()
            ->assertSee('Dashboard Wali Santri')
            ->assertSee('Ananda Terdaftar')
            ->assertSee('Ahmad Zaki')
            ->assertSee('Siti Fatimah')
            ->assertDontSee('Muhammad Rafa');
    }

    public function test_dashboard_modul_hanya_bisa_diakses_role_terkait(): void
    {
        $guru = User::where('username', 'guru1')->firstOrFail();
        $pengampu = User::where('username', 'pengampu')->firstOrFail();
        $wali = User::where('username', 'wali1')->firstOrFail();

        $this->actingAs($guru)
            ->get(route('dashboard.santri'))
            ->assertForbidden();

        $this->actingAs($guru)
            ->get(route('dashboard.wali'))
            ->assertForbidden();

        $this->actingAs($pengampu)
            ->get(route('dashboard.wali'))
            ->assertForbidden();

        $this->actingAs($wali)
            ->get(route('dashboard.guru'))
            ->assertForbidden();
    }
}
