<?php

namespace Tests\Feature;

use App\Enums\StatusAbsensi;
use App\Enums\TingkatPelanggaran;
use App\Models\Absensi;
use App\Models\Pelanggaran;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalWaliTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function santri(string $nis): Santri
    {
        return Santri::where('nis', $nis)->firstOrFail();
    }

    public function test_wali_melihat_semua_anaknya_saja(): void
    {
        $this->actingAs($this->user('wali1'))
            ->get(route('portal-wali.index'))
            ->assertOk()
            ->assertSee('Portal Wali Santri')
            ->assertSee('Ahmad Zaki')
            ->assertSee('Siti Fatimah')
            ->assertDontSee('Muhammad Rafa');

        $this->actingAs($this->user('wali2'))
            ->get(route('portal-wali.index'))
            ->assertOk()
            ->assertSee('Muhammad Rafa')
            ->assertDontSee('Ahmad Zaki')
            ->assertDontSee('Siti Fatimah');
    }

    public function test_dashboard_wali_diarahkan_ke_dashboard_wali_santri(): void
    {
        $this->actingAs($this->user('wali1'))
            ->get(route('dashboard'))
            ->assertRedirect(route('dashboard.wali'));

        $this->actingAs($this->user('wali1'))
            ->get(route('dashboard.wali'))
            ->assertOk()
            ->assertSee('Dashboard Wali Santri')
            ->assertSee(route('portal-wali.index'))
            ->assertSee('Ahmad Zaki')
            ->assertDontSee('Muhammad Rafa');
    }

    public function test_portal_menampilkan_ringkasan_hafalan_kehadiran_pelanggaran_dan_spp(): void
    {
        $santri = $this->santri('2026001');

        Absensi::simpan(
            ['tanggal' => '2026-11-21', 'status' => StatusAbsensi::Hadir->value, 'catatan' => null],
            $santri,
            $this->user('guru1')
        );
        Pelanggaran::catat([
            'tanggal' => '2026-11-20',
            'kategori' => 'Keterlambatan',
            'tingkat' => TingkatPelanggaran::Ringan->value,
            'deskripsi' => 'Terlambat mengaji.',
        ], $santri, $this->user('pengampu'));

        $this->actingAs($this->user('wali1'))
            ->get(route('portal-wali.index'))
            ->assertOk()
            ->assertSee('Hafalan')
            ->assertSee('Kehadiran')
            ->assertSee('Pelanggaran')
            ->assertSee('Keterlambatan')
            ->assertSee('Dilaporkan')
            ->assertSee('Belum bayar')
            ->assertSee('Rp300.000');
    }

    public function test_role_lain_tidak_boleh_membuka_portal(): void
    {
        foreach (['admin', 'pengampu', 'guru1'] as $username) {
            $this->actingAs($this->user($username))
                ->get(route('portal-wali.index'))
                ->assertForbidden();
        }
    }

    public function test_wali_tanpa_anak_melihat_pesan_kosong(): void
    {
        $wali = User::create([
            'username' => 'wali_kosong',
            'nama' => 'Wali Tanpa Anak',
            'password' => bcrypt('123'),
            'email_verified_at' => now(),
        ]);
        $wali->assignRole('wali_santri');

        $this->actingAs($wali)
            ->get(route('portal-wali.index'))
            ->assertOk()
            ->assertSee('Belum ada data santri yang terhubung dengan akun Anda');

        $this->actingAs($wali)
            ->get(route('dashboard.wali'))
            ->assertOk()
            ->assertSee('Belum ada data santri yang terhubung dengan akun Anda');
    }
}
