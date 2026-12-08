<?php

namespace Tests\Feature;

use App\Enums\StatusSantri;
use App\Models\Alamat;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class SantriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('username', 'admin')->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function dataValid(array $overrides = []): array
    {
        return array_merge([
            'nis' => '2026099',
            'nama_lengkap' => 'Santri Uji Coba',
            'kelas_id' => Kelas::firstOrFail()->id,
            'jalan' => 'Jalan Uji No. 9',
            'desa' => 'Desa Uji',
            'kecamatan' => 'Kecamatan Uji',
            'kabupaten' => 'Kabupaten Uji',
            'status' => 'AKTIF',
            'wali_id' => User::where('username', 'wali1')->firstOrFail()->id,
        ], $overrides);
    }

    public function test_daftar_santri_mendukung_pencarian_nama_dan_nis(): void
    {
        $this->actingAs($this->admin())
            ->get('/santri')
            ->assertOk()
            ->assertSee('Ahmad Zaki')
            ->assertSee('Siti Fatimah');

        $this->actingAs($this->admin())
            ->get('/santri?q=2026003')
            ->assertOk()
            ->assertSee('Muhammad Rafa')
            ->assertDontSee('Ahmad Zaki');
    }

    public function test_filter_kelas_dan_status_mempersempit_daftar_santri(): void
    {
        $kelas1 = Kelas::where('kode_kelas', 'KLS-1A')->firstOrFail();
        $kelas2 = Kelas::where('kode_kelas', 'KLS-2A')->firstOrFail();

        Santri::where('nis', '2026003')->firstOrFail()
            ->update(['status' => StatusSantri::NonAktif->value]);

        $this->actingAs($this->admin())
            ->get(route('santri.index', ['kelas_id' => $kelas1->id]))
            ->assertOk()
            ->assertSee('Ahmad Zaki')
            ->assertSee('Siti Fatimah')
            ->assertDontSee('Muhammad Rafa');

        $this->actingAs($this->admin())
            ->get(route('santri.index', ['status' => StatusSantri::NonAktif->value]))
            ->assertOk()
            ->assertSee('Muhammad Rafa')
            ->assertDontSee('Ahmad Zaki');

        $this->actingAs($this->admin())
            ->get(route('santri.index', [
                'kelas_id' => $kelas2->id,
                'status' => StatusSantri::Aktif->value,
            ]))
            ->assertOk()
            ->assertDontSee('Muhammad Rafa');

        $this->actingAs($this->admin())
            ->get(route('santri.index', [
                'q' => 'Zaki',
                'kelas_id' => $kelas1->id,
                'status' => StatusSantri::Aktif->value,
            ]))
            ->assertOk()
            ->assertSee('Ahmad Zaki')
            ->assertDontSee('Siti Fatimah');
    }

    public function test_filter_kelas_dan_status_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->get(route('santri.index', ['kelas_id' => 999999]))
            ->assertSessionHasErrors('kelas_id');

        $this->actingAs($this->admin())
            ->get(route('santri.index', ['status' => 'INVALID']))
            ->assertSessionHasErrors('status');
    }

    public function test_tambah_santri_lengkap_menyimpan_santri_dan_alamat(): void
    {
        $this->actingAs($this->admin())
            ->post('/santri', $this->dataValid())
            ->assertRedirect(route('santri.index'));

        $this->assertDatabaseHas('santri', [
            'nis' => '2026099',
            'nama_lengkap' => 'Santri Uji Coba',
            'status' => 'AKTIF',
        ]);
        $this->assertDatabaseHas('alamat', [
            'jalan' => 'Jalan Uji No. 9',
            'desa' => 'Desa Uji',
        ]);

        $this->actingAs($this->admin())
            ->get(route('santri.index'))
            ->assertSee('Santri berhasil ditambahkan.')
            ->assertSee('Santri Uji Coba');
    }

    public function test_tambah_santri_dengan_wali_baru_membuat_akun_wali(): void
    {
        $this->actingAs($this->admin())
            ->post('/santri', $this->dataValid([
                'wali_id' => '__new__',
                'wali_nama' => 'Dewi Sartika',
            ]))
            ->assertRedirect(route('santri.index'));

        $wali = User::where('username', 'dewi.sartika')->firstOrFail();

        $this->assertSame('Dewi Sartika', $wali->nama);
        $this->assertTrue($wali->hasRole('wali_santri'));
        $this->assertTrue(Hash::check('123', $wali->password));
        $this->assertDatabaseHas('santri', [
            'nis' => '2026099',
            'wali_id' => $wali->id,
        ]);
    }

    public function test_wali_baru_wajib_diisi_saat_dipilih(): void
    {
        $this->actingAs($this->admin())
            ->from('/santri/create')
            ->post('/santri', $this->dataValid([
                'wali_id' => '__new__',
                'wali_nama' => '',
            ]))
            ->assertRedirect('/santri/create')
            ->assertSessionHasErrors('wali_nama');

        $this->assertDatabaseMissing('users', ['nama' => '']);
        $this->assertDatabaseMissing('santri', ['nis' => '2026099']);
    }

    public function test_username_wali_baru_berbau_nomor_jika_sudah_ada(): void
    {
        User::create([
            'username' => 'dewi.sartika',
            'nama' => 'Dewi Sartika Lain',
            'password' => '123',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($this->admin())
            ->post('/santri', $this->dataValid([
                'nis' => '2026100',
                'wali_id' => '__new__',
                'wali_nama' => 'Dewi Sartika',
            ]))
            ->assertRedirect(route('santri.index'));

        $wali = User::where('username', 'dewi.sartika.2')->firstOrFail();
        $this->assertTrue($wali->hasRole('wali_santri'));
    }

    public function test_field_kosong_ditolak_dan_input_sebelumnya_dipertahankan(): void
    {
        $this->actingAs($this->admin())
            ->from('/santri/create')
            ->post('/santri', $this->dataValid(['nama_lengkap' => '']))
            ->assertRedirect('/santri/create')
            ->assertSessionHasErrors('nama_lengkap');

        $this->assertDatabaseMissing('santri', ['nis' => '2026099']);

        // Kembali ke form yang sama: input lama masih ada, pengguna tidak memilih aksi ulang.
        $this->actingAs($this->admin())
            ->get('/santri/create')
            ->assertOk()
            ->assertSee('2026099')
            ->assertSee('Jalan Uji No. 9')
            ->assertSee('Nama lengkap wajib diisi.');
    }

    public function test_nis_duplikat_ditolak(): void
    {
        $jumlahAwal = Santri::count();

        $this->actingAs($this->admin())
            ->from('/santri/create')
            ->post('/santri', $this->dataValid(['nis' => '2026001']))
            ->assertSessionHasErrors(['nis' => 'NIS sudah terdaftar.']);

        $this->assertSame($jumlahAwal, Santri::count());
    }

    public function test_ubah_santri_juga_memperbarui_alamat(): void
    {
        $santri = Santri::where('nis', '2026001')->firstOrFail();

        $this->actingAs($this->admin())
            ->patch(route('santri.update', $santri), $this->dataValid([
                'nis' => '2026001',
                'nama_lengkap' => 'Ahmad Zaki Diubah',
                'jalan' => 'Jalan Ubah No. 1',
                'status' => 'LULUS',
            ]))
            ->assertRedirect(route('santri.index'));

        $this->assertDatabaseHas('santri', [
            'id' => $santri->id,
            'nama_lengkap' => 'Ahmad Zaki Diubah',
            'status' => 'LULUS',
        ]);
        $this->assertDatabaseHas('alamat', [
            'santri_id' => $santri->id,
            'jalan' => 'Jalan Ubah No. 1',
        ]);
    }

    public function test_validasi_gagal_saat_ubah_kembali_ke_form_edit_tanpa_mengubah_data(): void
    {
        $santri = Santri::where('nis', '2026001')->firstOrFail();

        $this->actingAs($this->admin())
            ->from(route('santri.edit', $santri))
            ->patch(route('santri.update', $santri), $this->dataValid([
                'nis' => '2026001',
                'desa' => '',
            ]))
            ->assertRedirect(route('santri.edit', $santri))
            ->assertSessionHasErrors('desa');

        $this->assertDatabaseHas('alamat', [
            'santri_id' => $santri->id,
            'desa' => 'Desa Sukamaju',
        ]);
    }

    public function test_hapus_santri_tanpa_riwayat_menghapus_alamat(): void
    {
        $santri = Santri::create([
            'nis' => '2026088',
            'nama_lengkap' => 'Santri Tanpa Riwayat',
            'kelas_id' => Kelas::firstOrFail()->id,
            'status' => 'AKTIF',
        ]);
        Alamat::create([
            'santri_id' => $santri->id,
            'jalan' => 'Jalan Bebas',
            'desa' => 'Desa Bebas',
            'kecamatan' => 'Kecamatan Bebas',
            'kabupaten' => 'Kabupaten Bebas',
        ]);

        $this->actingAs($this->admin())
            ->delete(route('santri.destroy', $santri))
            ->assertRedirect(route('santri.index'))
            ->assertSessionHas('success', 'Santri berhasil dihapus.');

        $this->assertDatabaseMissing('santri', ['id' => $santri->id]);
        $this->assertDatabaseMissing('alamat', ['santri_id' => $santri->id]);
    }

    public function test_hapus_santri_baru_dengan_tagihan_belum_dibayar_ikut_menghapus_tagihan(): void
    {
        $santri = Santri::simpan(
            [
                'nis' => '2026089',
                'nama_lengkap' => 'Santri Salah Input',
                'kelas_id' => Kelas::firstOrFail()->id,
                'status' => 'AKTIF',
                'wali_id' => null,
            ],
            [
                'jalan' => 'Jalan Baru',
                'desa' => 'Desa Baru',
                'kecamatan' => 'Kecamatan Baru',
                'kabupaten' => 'Kabupaten Baru',
            ]
        );

        $this->assertDatabaseHas('data_spp', ['santri_id' => $santri->id]);

        $this->actingAs($this->admin())
            ->delete(route('santri.destroy', $santri))
            ->assertRedirect(route('santri.index'))
            ->assertSessionHas('success', 'Santri berhasil dihapus.');

        $this->assertDatabaseMissing('santri', ['id' => $santri->id]);
        $this->assertDatabaseMissing('alamat', ['santri_id' => $santri->id]);
        $this->assertDatabaseMissing('data_spp', ['santri_id' => $santri->id]);
    }

    public function test_hapus_santri_berriwayat_dinonaktifkan_dan_soft_deleted(): void
    {
        $santri = Santri::where('nis', '2026001')->firstOrFail();

        $this->actingAs($this->admin())
            ->delete(route('santri.destroy', $santri))
            ->assertRedirect(route('santri.index'));

        $tersimpan = Santri::withTrashed()->findOrFail($santri->id);
        $this->assertSame('NONAKTIF', $tersimpan->status);
        $this->assertNotNull($tersimpan->deleted_at);
        $this->assertNotNull($tersimpan->alamat);
        $this->assertDatabaseHas('setoran_hafalan', ['santri_id' => $santri->id]);
    }

    public function test_gagal_menyimpan_alamat_membatalkan_penyimpanan_santri(): void
    {
        Alamat::creating(function () {
            throw new RuntimeException('Simulasi gagal menyimpan alamat.');
        });

        $data = $this->dataValid();

        try {
            Santri::simpan(
                Arr::only($data, ['nis', 'nama_lengkap', 'kelas_id', 'status', 'wali_id']),
                Arr::only($data, ['jalan', 'desa', 'kecamatan', 'kabupaten'])
            );
            $this->fail('Seharusnya melempar exception.');
        } catch (RuntimeException) {
            // Transaksi harus rollback.
        }

        $this->assertDatabaseMissing('santri', ['nis' => '2026099']);
        $this->assertDatabaseMissing('alamat', ['jalan' => 'Jalan Uji No. 9']);
    }
}
