<?php

namespace Tests\Feature;

use App\Enums\JenisSetoran;
use App\Models\Kelas;
use App\Models\RekapHafalan;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class SetoranHafalanTest extends TestCase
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
            'tanggal' => now()->toDateString(),
            'surah' => 'Al-Imran',
            'ayat_mulai' => 1,
            'ayat_selesai' => 5,
            'jenis' => JenisSetoran::Ziyadah->value,
            'catatan' => 'Catatan uji',
        ];
    }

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

    public function test_form_hanya_menampilkan_santri_dari_kelas_yang_diampu(): void
    {
        [, $santriLain] = $this->guruDanSantriLain();

        $this->actingAs($this->guru())
            ->get(route('setoran-hafalan.create'))
            ->assertOk()
            ->assertSee('Siti Fatimah')
            ->assertDontSee('Santri Kelas Lain');

        $this->actingAs($this->guru())
            ->get(route('setoran-hafalan.create', ['santri_id' => $santriLain->id]))
            ->assertForbidden();
    }

    public function test_setoran_valid_tersimpan_dan_rekap_santri_terupdate(): void
    {
        $santri = $this->santriGuru();
        $rekap = $santri->rekapHafalan;

        $this->actingAs($this->guru())
            ->post(route('setoran-hafalan.store'), $this->dataValid($santri))
            ->assertRedirect(route('setoran-hafalan.index'))
            ->assertSessionHas('success', 'Setoran hafalan berhasil disimpan.');

        $this->assertDatabaseHas('setoran_hafalan', [
            'santri_id' => $santri->id,
            'guru_id' => $this->guru()->id,
            'surah' => 'Al-Imran',
            'jenis' => 'ZIYADAH',
        ]);

        $rekap->refresh();
        $this->assertSame(1, $rekap->total_setoran);
        $this->assertSame(5, $rekap->total_ayat);
        $this->assertNotNull($rekap->tanggal_terakhir);

        $this->actingAs($this->guru())
            ->get(route('setoran-hafalan.index'))
            ->assertOk()
            ->assertSee('Al-Imran');
    }

    public function test_ayat_selesai_kurang_dari_ayat_mulai_ditolak(): void
    {
        $santri = $this->santriGuru();
        $data = $this->dataValid($santri);
        $data['ayat_mulai'] = 10;
        $data['ayat_selesai'] = 5;

        $this->actingAs($this->guru())
            ->from(route('setoran-hafalan.create'))
            ->post(route('setoran-hafalan.store'), $data)
            ->assertRedirect(route('setoran-hafalan.create'))
            ->assertSessionHasErrors('ayat_selesai');

        $this->assertDatabaseMissing('setoran_hafalan', ['surah' => 'Al-Imran']);
    }

    public function test_field_kosong_ditolak_dan_santri_tetap_terpilih(): void
    {
        $santri = $this->santriGuru();
        $data = $this->dataValid($santri);
        $data['surah'] = '';

        $this->actingAs($this->guru())
            ->from(route('setoran-hafalan.create', ['santri_id' => $santri->id]))
            ->post(route('setoran-hafalan.store'), $data)
            ->assertRedirect(route('setoran-hafalan.create', ['santri_id' => $santri->id]))
            ->assertSessionHasErrors('surah');

        $html = $this->actingAs($this->guru())
            ->get(route('setoran-hafalan.create', ['santri_id' => $santri->id]))
            ->getContent();

        $this->assertMatchesRegularExpression('/value="'.$santri->id.'"\s+selected/', $html);
        $this->assertDatabaseMissing('setoran_hafalan', ['santri_id' => $santri->id]);
    }

    public function test_santri_dari_kelas_lain_ditolak(): void
    {
        [, $santriLain] = $this->guruDanSantriLain();

        $this->actingAs($this->guru())
            ->post(route('setoran-hafalan.store'), $this->dataValid($santriLain))
            ->assertForbidden();

        $this->assertDatabaseMissing('setoran_hafalan', ['santri_id' => $santriLain->id]);
    }

    public function test_gagal_memperbarui_rekap_membatalkan_penyimpanan_setoran(): void
    {
        RekapHafalan::saving(function () {
            throw new RuntimeException('Simulasi gagal update rekap.');
        });

        $santri = $this->santriGuru();

        try {
            SetoranHafalan::simpan($this->dataValid($santri), $santri, $this->guru());
            $this->fail('Seharusnya melempar exception.');
        } catch (RuntimeException) {
            // Transaksi harus rollback.
        }

        $this->assertDatabaseMissing('setoran_hafalan', ['surah' => 'Al-Imran']);
    }

    public function test_form_create_memuat_daftar_surah(): void
    {
        $this->actingAs($this->guru())
            ->get(route('setoran-hafalan.create'))
            ->assertOk()
            ->assertSee('Al-Fatihah')
            ->assertSee('Al-Baqarah')
            ->assertSee('An-Nas');
    }

    public function test_setoran_dengan_surah_dimulai_dan_surah_selesai_berhasil_disimpan(): void
    {
        $santri = $this->santriGuru();
        $data = [
            'santri_id' => $santri->id,
            'tanggal' => now()->toDateString(),
            'surah_mulai' => 'Al-Fatihah',
            'surah_selesai' => 'Al-Baqarah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 5,
            'jenis' => JenisSetoran::Ziyadah->value,
            'catatan' => 'Lintas surah',
        ];

        $this->actingAs($this->guru())
            ->post(route('setoran-hafalan.store'), $data)
            ->assertRedirect(route('setoran-hafalan.index'))
            ->assertSessionHas('success', 'Setoran hafalan berhasil disimpan.');

        $this->assertDatabaseHas('setoran_hafalan', [
            'santri_id' => $santri->id,
            'guru_id' => $this->guru()->id,
            'surah_mulai' => 'Al-Fatihah',
            'surah_selesai' => 'Al-Baqarah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 5,
        ]);
    }

    public function test_surah_selesai_mendahului_surah_dimulai_ditolak(): void
    {
        $santri = $this->santriGuru();
        $data = [
            'santri_id' => $santri->id,
            'tanggal' => now()->toDateString(),
            'surah_mulai' => 'Al-Baqarah',
            'surah_selesai' => 'Al-Fatihah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 5,
            'jenis' => JenisSetoran::Ziyadah->value,
        ];

        $this->actingAs($this->guru())
            ->post(route('setoran-hafalan.store'), $data)
            ->assertSessionHasErrors('surah_selesai');
    }

    public function test_non_guru_ditolak_mengakses_setoran_hafalan(): void
    {
        $santri = $this->santriGuru();

        foreach (['admin', 'pengampu', 'wali1'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)->get(route('setoran-hafalan.index'))->assertForbidden();
            $this->actingAs($user)->get(route('setoran-hafalan.create'))->assertForbidden();
            $this->actingAs($user)->post(route('setoran-hafalan.store'), $this->dataValid($santri))->assertForbidden();
        }
    }
}
