<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StafTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_melihat_data_guru_dan_pengampu(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('guru.index'))
            ->assertOk()
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Siti Aminah');

        $this->actingAs($admin)
            ->get(route('pengampu.index'))
            ->assertOk()
            ->assertSee('Ridwan Abdullah')
            ->assertSee('Nurul Hidayah');

        $this->actingAs($admin)
            ->get(route('wali.index'))
            ->assertOk()
            ->assertSee('Siti Aisyah')
            ->assertSee('Muhammad Yunus');
    }

    public function test_admin_menambah_guru_baru(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('guru.store'), [
                'nama' => 'Fajar Nugroho',
                'username' => 'guru4',
                'nip' => '199303042022011005',
                'no_telepon' => '081298765432',
            ])
            ->assertRedirect(route('guru.index'));

        $this->assertDatabaseHas('users', [
            'username' => 'guru4',
            'nama' => 'Fajar Nugroho',
        ]);

        $this->assertTrue(User::where('username', 'guru4')->firstOrFail()->hasRole('guru'));
    }

    public function test_admin_mengubah_data_pengampu(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $pengampu = User::where('username', 'pengampu2')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('pengampu.update', $pengampu), [
                'nama' => 'Nurul Hidayah Utama',
                'username' => 'pengampu2',
                'nip' => $pengampu->nip,
            ])
            ->assertRedirect(route('pengampu.index'));

        $this->assertSame('Nurul Hidayah Utama', $pengampu->fresh()->nama);
    }

    public function test_admin_menambah_wali_baru(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('wali.store'), [
                'nama' => 'Dewi Sartika',
                'username' => 'wali3',
                'no_telepon' => '081255566677',
            ])
            ->assertRedirect(route('wali.index'));

        $wali = User::where('username', 'wali3')->firstOrFail();
        $this->assertSame('Dewi Sartika', $wali->nama);
        $this->assertTrue($wali->hasRole('wali_santri'));
    }

    public function test_non_admin_ditolak_mengakses_data_staf(): void
    {
        $guruLain = User::where('username', 'guru2')->firstOrFail();

        foreach (['guru1', 'pengampu', 'wali1'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)->get(route('guru.index'))->assertForbidden();
            $this->actingAs($user)->post(route('guru.store'), [
                'nama' => 'Coba Tambah',
                'username' => 'cobatambah',
            ])->assertForbidden();
            $this->actingAs($user)->delete(route('guru.destroy', $guruLain))->assertForbidden();
            $this->actingAs($user)->get(route('pengampu.index'))->assertForbidden();
            $this->actingAs($user)->get(route('wali.index'))->assertForbidden();
        }
    }

    public function test_admin_tidak_dapat_menghapus_akunnya_sendiri(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $admin->assignRole('guru');

        $this->actingAs($admin)
            ->delete(route('guru.destroy', $admin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_dapat_menghapus_user_lain(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $guru = User::where('username', 'guru3')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('guru.destroy', $guru))
            ->assertRedirect(route('guru.index'));

        $this->assertDatabaseMissing('users', ['id' => $guru->id]);
    }

    public function test_audit_log_tidak_memiliki_tab_bar_horizontal(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('audit-log.index'))
            ->assertOk()
            ->assertDontSee('Navigasi santri');
    }
}
