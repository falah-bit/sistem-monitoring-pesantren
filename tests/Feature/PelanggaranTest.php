<?php

namespace Tests\Feature;

use App\Enums\StatusTindakLanjut;
use App\Enums\TingkatPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelanggaranTest extends TestCase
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

    private function dataPelanggaran(string $nis = '2026001'): array
    {
        return [
            'santri_id' => $this->santri($nis)->id,
            'tanggal' => '2026-11-21',
            'kategori' => 'Keterlambatan',
            'tingkat' => TingkatPelanggaran::Ringan->value,
            'deskripsi' => 'Terlambat mengaji subuh.',
        ];
    }

    public function test_pengampu_melihat_halaman_dan_form_pelanggaran(): void
    {
        $this->actingAs($this->user('pengampu'))
            ->get(route('pelanggaran.index'))
            ->assertOk()
            ->assertSee('Pelanggaran dan Tindak Lanjut')
            ->assertSee('Catat Pelanggaran');

        $this->actingAs($this->user('pengampu'))
            ->get(route('pelanggaran.create'))
            ->assertOk()
            ->assertSee('Simpan Pelanggaran');
    }

    public function test_pengampu_mencatat_pelanggaran_lewat_form(): void
    {
        $response = $this->actingAs($this->user('pengampu'))
            ->post(route('pelanggaran.store'), $this->dataPelanggaran());

        $response->assertRedirect(route('pelanggaran.index'))
            ->assertSessionHas('success', 'Pelanggaran berhasil dicatat.');

        $this->assertDatabaseHas('pelanggaran', [
            'santri_id' => $this->santri('2026001')->id,
            'kategori' => 'Keterlambatan',
            'tingkat' => TingkatPelanggaran::Ringan->value,
            'status' => StatusTindakLanjut::Dilaporkan->value,
            'pengampu_id' => $this->user('pengampu')->id,
        ]);
    }

    public function test_validasi_gagal_tanpa_menyimpan_dan_input_dipertahankan(): void
    {
        $data = $this->dataPelanggaran();
        $data['deskripsi'] = '';
        $data['kategori'] = 'Tidak Mengaji';

        $this->actingAs($this->user('pengampu'))
            ->post(route('pelanggaran.store'), $data)
            ->assertSessionHasErrors('deskripsi');

        $this->assertDatabaseMissing('pelanggaran', ['kategori' => 'Tidak Mengaji']);

        $this->actingAs($this->user('pengampu'))
            ->get(route('pelanggaran.create'))
            ->assertOk();
    }

    public function test_tindak_lanjut_memperbarui_status_dan_catatan(): void
    {
        $pelanggaran = Pelanggaran::catat(
            $this->dataPelanggaran(),
            $this->santri('2026001'),
            $this->user('pengampu')
        );

        $this->actingAs($this->user('pengampu'))
            ->get(route('pelanggaran.edit', $pelanggaran))
            ->assertOk()
            ->assertSee('Tindak Lanjut Pelanggaran');

        $this->actingAs($this->user('pengampu'))
            ->put(route('pelanggaran.update', $pelanggaran), [
                'status' => StatusTindakLanjut::Selesai->value,
                'tindak_lanjut' => 'Santri diberi pembinaan.',
            ])
            ->assertRedirect(route('pelanggaran.index'));

        $this->assertDatabaseHas('pelanggaran', [
            'id' => $pelanggaran->id,
            'status' => StatusTindakLanjut::Selesai->value,
            'tindak_lanjut' => 'Santri diberi pembinaan.',
        ]);
    }

    public function test_status_tindak_lanjut_tidak_valid_ditolak(): void
    {
        $pelanggaran = Pelanggaran::catat(
            $this->dataPelanggaran(),
            $this->santri('2026001'),
            $this->user('pengampu')
        );

        $this->actingAs($this->user('pengampu'))
            ->put(route('pelanggaran.update', $pelanggaran), ['status' => 'ASAL', 'tindak_lanjut' => null])
            ->assertSessionHasErrors('status');
    }

    public function test_role_lain_tidak_bisa_menulis_pelanggaran(): void
    {
        foreach (['admin', 'guru1', 'wali1'] as $username) {
            $this->actingAs($this->user($username))
                ->get(route('pelanggaran.create'))
                ->assertForbidden();

            $this->actingAs($this->user($username))
                ->post(route('pelanggaran.store'), $this->dataPelanggaran())
                ->assertForbidden();
        }
    }

    public function test_halaman_hanya_untuk_admin_pengampu_dan_wali(): void
    {
        foreach (['admin', 'pengampu', 'wali1'] as $username) {
            $this->actingAs($this->user($username))
                ->get(route('pelanggaran.index'))
                ->assertOk();
        }

        $this->actingAs($this->user('guru1'))
            ->get(route('pelanggaran.index'))
            ->assertForbidden();
    }

    public function test_wali_hanya_melihat_pelanggaran_anaknya(): void
    {
        Pelanggaran::catat($this->dataPelanggaran('2026001'), $this->santri('2026001'), $this->user('pengampu'));
        Pelanggaran::catat(
            [...$this->dataPelanggaran('2026003'), 'kategori' => 'Merokok', 'deskripsi' => 'Merokok di asrama.'],
            $this->santri('2026003'),
            $this->user('pengampu')
        );

        $this->actingAs($this->user('wali1'))
            ->get(route('pelanggaran.index'))
            ->assertOk()
            ->assertSee('Keterlambatan')
            ->assertDontSee('Merokok');

        $this->actingAs($this->user('wali2'))
            ->get(route('pelanggaran.index'))
            ->assertOk()
            ->assertSee('Merokok')
            ->assertDontSee('Keterlambatan');
    }

    public function test_filter_tingkat_status_dan_pencarian_mempersempit(): void
    {
        Pelanggaran::catat($this->dataPelanggaran('2026001'), $this->santri('2026001'), $this->user('pengampu'));
        Pelanggaran::catat(
            [...$this->dataPelanggaran('2026003'), 'kategori' => 'Merokok', 'tingkat' => TingkatPelanggaran::Berat->value],
            $this->santri('2026003'),
            $this->user('pengampu')
        );

        $this->actingAs($this->user('pengampu'))
            ->get(route('pelanggaran.index', ['tingkat' => TingkatPelanggaran::Berat->value]))
            ->assertOk()
            ->assertSee('Merokok')
            ->assertDontSee('Keterlambatan');

        $this->actingAs($this->user('pengampu'))
            ->get(route('pelanggaran.index', ['q' => '2026001']))
            ->assertOk()
            ->assertSee('Keterlambatan')
            ->assertDontSee('Merokok');
    }

    public function test_filter_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->user('pengampu'))
            ->get(route('pelanggaran.index', ['tingkat' => 'ASAL']))
            ->assertSessionHasErrors('tingkat');

        $this->actingAs($this->user('pengampu'))
            ->get(route('pelanggaran.index', ['status' => 'ASAL']))
            ->assertSessionHasErrors('status');
    }

    public function test_pengampu_menghapus_pelanggaran(): void
    {
        $pelanggaran = Pelanggaran::catat(
            $this->dataPelanggaran(),
            $this->santri('2026001'),
            $this->user('pengampu')
        );

        $this->actingAs($this->user('pengampu'))
            ->delete(route('pelanggaran.destroy', $pelanggaran))
            ->assertRedirect(route('pelanggaran.index'));

        $this->assertDatabaseMissing('pelanggaran', ['id' => $pelanggaran->id]);
    }

    public function test_santri_dengan_pelanggaran_tidak_dihapus_permanen(): void
    {
        $santri = $this->santri('2026001');
        Pelanggaran::catat($this->dataPelanggaran(), $santri, $this->user('pengampu'));

        $this->actingAs($this->user('admin'))
            ->delete(route('santri.destroy', $santri))
            ->assertRedirect(route('santri.index'));

        $this->assertSoftDeleted('santri', ['id' => $santri->id]);
    }
}
