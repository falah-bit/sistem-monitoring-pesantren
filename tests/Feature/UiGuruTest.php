<?php

namespace Tests\Feature;

use App\Enums\StatusAbsensi;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiGuruTest extends TestCase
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

    public function test_dashboard_guru_menampilkan_komponen_sesuai_mockup(): void
    {
        $response = $this->actingAs($this->guru())
            ->get(route('dashboard.guru'));

        $response->assertOk()
            ->assertSee('Assalamu’alaikum, Ust.')
            ->assertSee('Total Santri')
            ->assertSee('Setoran Hari Ini')
            ->assertSee('Absensi Hari Ini')
            ->assertSee('Belum Setor')
            ->assertSee('Jadwal Mengajar Hari Ini')
            ->assertSee('Kelas Diampu')
            ->assertSee('Setoran Hafalan Terbaru')
            ->assertSee('Perlu Perhatian')
            ->assertSee('Aksi Cepat')
            ->assertSee('Input Setoran')
            ->assertSee('Input Absensi');
    }

    public function test_halaman_data_santri_guru_menampilkan_santri_binaan(): void
    {
        $response = $this->actingAs($this->guru())
            ->get(route('guru.santri'));

        $response->assertOk()
            ->assertSee('Data Santri')
            ->assertSee('Daftar santri yang berada dalam tanggung jawab Anda')
            ->assertSee('Total Santri')
            ->assertSee('Siti Fatimah')
            ->assertSee('Unduh Data')
            ->assertSee('Aksi Cepat')
            ->assertSee('Informasi');
    }

    public function test_ekspor_csv_santri_guru_berhasil(): void
    {
        $response = $this->actingAs($this->guru())
            ->get(route('guru.santri', ['export' => 1]));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_halaman_absensi_guru_menampilkan_metrik_dan_fitur_sesuai_mockup(): void
    {
        $response = $this->actingAs($this->guru())
            ->get(route('absensi.index'));

        $response->assertOk()
            ->assertSee('Absensi Harian Santri')
            ->assertSee('Tanggal Absensi (dd/mm/yyyy)')
            ->assertSee('Hadir')
            ->assertSee('Izin')
            ->assertSee('Alpha')
            ->assertSee('Tampilkan')
            ->assertSee('Cetak Laporan');
    }

    public function test_guru_dapat_menyimpan_presensi_batch_per_kelas(): void
    {
        $guru = $this->guru();
        $kelas = $guru->kelasDiampu()->firstOrFail();
        $santri = Santri::where('kelas_id', $kelas->id)->get();

        // Pada tanggal baru yang belum pernah disimpan, status kehadiran santri bertuliskan Belum diabsen
        $this->actingAs($guru)
            ->get(route('absensi.index', [
                'kelas_id' => $kelas->id,
                'tanggal' => '2026-11-22',
            ]))
            ->assertOk()
            ->assertSee('Belum diabsen');

        $kehadiranData = [];
        foreach ($santri as $idx => $s) {
            $kehadiranData[] = [
                'santri_id' => $s->id,
                'status' => $idx === 0 ? StatusAbsensi::Hadir->value : StatusAbsensi::Izin->value,
                'catatan' => $idx === 0 ? 'Tepat waktu' : 'Izin sakit flu',
            ];
        }

        $response = $this->actingAs($guru)
            ->post(route('absensi.batch'), [
                'kelas_id' => $kelas->id,
                'tanggal' => '2026-11-22',
                'kehadiran' => $kehadiranData,
            ]);

        $response->assertRedirect(route('absensi.index', [
            'kelas_id' => $kelas->id,
            'tanggal' => '2026-11-22',
        ]))->assertSessionHas('success');

        foreach ($kehadiranData as $row) {
            $this->assertDatabaseHas('absensi', [
                'santri_id' => $row['santri_id'],
                'tanggal' => '2026-11-22',
                'status' => $row['status'],
                'catatan' => $row['catatan'],
            ]);
        }

        // Setelah disimpan, status pada tanggal tersebut menampilkan keterangan Sudah diabsen
        $this->actingAs($guru)
            ->get(route('absensi.index', [
                'kelas_id' => $kelas->id,
                'tanggal' => '2026-11-22',
            ]))
            ->assertOk()
            ->assertSee('Sudah diabsen');

        // Mengubah status yang sudah disimpan (misal dari IZIN ke ALPA)
        $santriUbah = $santri->last();
        $responseUbah = $this->actingAs($guru)
            ->post(route('absensi.batch'), [
                'kelas_id' => $kelas->id,
                'tanggal' => '2026-11-22',
                'kehadiran' => [
                    [
                        'santri_id' => $santriUbah->id,
                        'status' => StatusAbsensi::Alpa->value,
                        'catatan' => 'Berubah menjadi alpa',
                    ],
                ],
            ]);

        $responseUbah->assertRedirect(route('absensi.index', [
            'kelas_id' => $kelas->id,
            'tanggal' => '2026-11-22',
        ]))->assertSessionHas('success');

        $this->assertDatabaseHas('absensi', [
            'santri_id' => $santriUbah->id,
            'tanggal' => '2026-11-22',
            'status' => StatusAbsensi::Alpa->value,
            'catatan' => 'Berubah menjadi alpa',
        ]);
    }

    public function test_halaman_setoran_hafalan_menampilkan_form_dan_riwayat_lengkap(): void
    {
        $responseIndex = $this->actingAs($this->guru())
            ->get(route('setoran-hafalan.index'));

        $responseIndex->assertOk()
            ->assertSee('Riwayat Setoran Hafalan')
            ->assertSee('+ Tambah Setoran');

        $responseCreate = $this->actingAs($this->guru())
            ->get(route('setoran-hafalan.create'));

        $responseCreate->assertOk()
            ->assertSee('Input Setoran Hafalan')
            ->assertSee('Form Setoran Santri')
            ->assertSee('Nama Surah')
            ->assertSee('Simpan Setoran');
    }
}
