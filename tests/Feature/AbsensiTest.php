<?php

namespace Tests\Feature;

use App\Enums\StatusAbsensi;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbsensiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function guru(): User
    {
        return User::where('username', 'guru1')->firstOrFail();
    }

    private function santriGuru(): Santri
    {
        return Santri::where('nis', '2026002')->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    private function dataValid(Santri $santri): array
    {
        return [
            'santri_id' => $santri->id,
            'tanggal' => '2026-11-21',
            'status' => StatusAbsensi::Hadir->value,
            'catatan' => 'Catatan uji',
        ];
    }

    /**
     * @return array{0: User, 1: Santri}
     */
    private function guruDanSantriLain(): array
    {
        $guru = User::factory()->create([
            'username' => 'guru_lain',
            'nama' => 'Guru Lain',
        ]);
        $guru->assignRole('guru');

        $kelas = Kelas::create([
            'kode_kelas' => 'KLS-9B',
            'nama_kelas' => 'Kelas 9B',
            'tahun_ajaran' => '2026/2027',
            'guru_id' => $guru->id,
        ]);

        $santri = Santri::create([
            'nis' => '2026999',
            'nama_lengkap' => 'Santri Kelas Lain',
            'kelas_id' => $kelas->id,
            'status' => 'AKTIF',
        ]);

        return [$guru, $santri];
    }

    public function test_guru_menyimpan_absensi_valid(): void
    {
        $santri = $this->santriGuru();

        $this->actingAs($this->guru())
            ->post(route('absensi.store'), $this->dataValid($santri))
            ->assertRedirect(route('absensi.index'))
            ->assertSessionHas('success', 'Absensi berhasil disimpan.');

        $this->assertDatabaseHas('absensi', [
            'santri_id' => $santri->id,
            'guru_id' => $this->guru()->id,
            'tanggal' => '2026-11-21',
            'status' => StatusAbsensi::Hadir->value,
            'catatan' => 'Catatan uji',
        ]);

        $this->actingAs($this->guru())
            ->get(route('absensi.index'))
            ->assertOk()
            ->assertSee('Siti Fatimah')
            ->assertSee(StatusAbsensi::Hadir->label());
    }

    public function test_input_ulang_santri_tanggal_sama_memperbarui_bukan_menambah(): void
    {
        $santri = $this->santriGuru();
        $data = $this->dataValid($santri);

        $this->actingAs($this->guru())->post(route('absensi.store'), $data)->assertRedirect();

        $data['status'] = StatusAbsensi::Sakit->value;
        $data['catatan'] = 'Catatan diperbarui';
        $this->actingAs($this->guru())->post(route('absensi.store'), $data)->assertRedirect();

        $this->assertSame(1, Absensi::where('santri_id', $santri->id)->count());
        $this->assertDatabaseHas('absensi', [
            'santri_id' => $santri->id,
            'tanggal' => '2026-11-21',
            'status' => StatusAbsensi::Sakit->value,
            'catatan' => 'Catatan diperbarui',
        ]);
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $data = $this->dataValid($this->santriGuru());
        $data['status'] = 'HADIR_SEMUA';

        $this->actingAs($this->guru())
            ->post(route('absensi.store'), $data)
            ->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('absensi', ['santri_id' => $data['santri_id']]);
    }

    public function test_field_wajib_ditolak(): void
    {
        $this->actingAs($this->guru())
            ->post(route('absensi.store'), [])
            ->assertSessionHasErrors(['santri_id', 'tanggal', 'status']);
    }

    public function test_santri_dari_kelas_lain_ditolak(): void
    {
        [, $santriLain] = $this->guruDanSantriLain();

        $this->actingAs($this->guru())
            ->post(route('absensi.store'), $this->dataValid($santriLain))
            ->assertForbidden();

        $this->assertDatabaseMissing('absensi', ['santri_id' => $santriLain->id]);
    }

    public function test_filter_tanggal_dan_status_mempersempit_halaman(): void
    {
        $dataPagi = $this->dataValid($this->santriGuru());
        $dataPagi['catatan'] = 'Catatan pagi';
        $this->actingAs($this->guru())->post(route('absensi.store'), $dataPagi);

        $dataKemarin = $this->dataValid(Santri::where('nis', '2026003')->firstOrFail());
        $dataKemarin['tanggal'] = '2026-11-20';
        $dataKemarin['status'] = StatusAbsensi::Alpa->value;
        $dataKemarin['catatan'] = 'Catatan kemarin';
        $this->actingAs($this->guru())->post(route('absensi.store'), $dataKemarin);

        $this->actingAs($this->guru())
            ->get(route('absensi.index', ['tanggal' => '2026-11-21']))
            ->assertOk()
            ->assertSee('Catatan pagi')
            ->assertDontSee('Catatan kemarin');

        $this->actingAs($this->guru())
            ->get(route('absensi.index', ['status' => StatusAbsensi::Alpa->value]))
            ->assertOk()
            ->assertSee('Catatan kemarin')
            ->assertDontSee('Catatan pagi');
    }

    public function test_filter_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->guru())
            ->get(route('absensi.index', ['status' => 'INVALID']))
            ->assertSessionHasErrors('status');

        $this->actingAs($this->guru())
            ->get(route('absensi.index', ['tanggal' => '21-11-2026']))
            ->assertSessionHasErrors('tanggal');
    }

    public function test_scope_absensi_per_role(): void
    {
        $santri1 = Santri::where('nis', '2026001')->firstOrFail();
        $santri3 = Santri::where('nis', '2026003')->firstOrFail();

        Absensi::simpan($this->dataValid($santri1), $santri1, $this->guru());
        Absensi::simpan($this->dataValid($santri3), $santri3, $this->guru());

        $this->actingAs(User::where('username', 'wali1')->firstOrFail())
            ->get(route('absensi.index'))
            ->assertOk()
            ->assertSee('Ahmad Zaki')
            ->assertDontSee('Muhammad Rafa');

        $this->actingAs(User::where('username', 'wali2')->firstOrFail())
            ->get(route('absensi.index'))
            ->assertOk()
            ->assertSee('Muhammad Rafa')
            ->assertDontSee('Ahmad Zaki');

        foreach (['admin', 'pengampu'] as $username) {
            $this->actingAs(User::where('username', $username)->firstOrFail())
                ->get(route('absensi.index'))
                ->assertOk()
                ->assertSee('Ahmad Zaki')
                ->assertSee('Muhammad Rafa');
        }

        [$guruLain] = $this->guruDanSantriLain();
        $this->actingAs($guruLain)
            ->get(route('absensi.index'))
            ->assertOk()
            ->assertDontSee('Ahmad Zaki')
            ->assertDontSee('Muhammad Rafa');
    }

    public function test_non_guru_tidak_boleh_menulis_absensi(): void
    {
        $data = $this->dataValid($this->santriGuru());

        foreach (['admin', 'pengampu', 'wali1'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)->post(route('absensi.store'), $data)->assertForbidden();
        }

        $this->assertDatabaseMissing('absensi', ['santri_id' => $data['santri_id']]);
    }

    public function test_santri_dengan_absensi_tidak_dihapus_permanen(): void
    {
        $santri = $this->santriGuru();
        Absensi::simpan($this->dataValid($santri), $santri, $this->guru());

        $this->assertTrue($santri->fresh()->memilikiRiwayat());
        $this->assertSame('dinonaktifkan', $santri->fresh()->hapusDenganAman());
        $this->assertSoftDeleted('santri', ['id' => $santri->id]);
    }
}
