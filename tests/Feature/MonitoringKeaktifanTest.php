<?php

namespace Tests\Feature;

use App\Enums\JenisSetoran;
use App\Enums\StatusAbsensi;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\User;
use App\Services\MonitoringKeaktifan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonitoringKeaktifanTest extends TestCase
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

    private function pengampu(): User
    {
        return User::where('username', 'pengampu')->firstOrFail();
    }

    private function guru(): User
    {
        return User::where('username', 'guru1')->firstOrFail();
    }

    private function santri(string $nis): Santri
    {
        return Santri::where('nis', $nis)->firstOrFail();
    }

    private function catatAbsensi(string $nis, string $tanggal, StatusAbsensi $status): void
    {
        Absensi::simpan(
            [
                'tanggal' => $tanggal,
                'status' => $status->value,
                'catatan' => null,
            ],
            $this->santri($nis),
            $this->guru()
        );
    }

    public function test_admin_dan_pengampu_boleh_membuka_monitoring(): void
    {
        $this->actingAs($this->admin())
            ->get(route('monitoring.keaktifan'))
            ->assertOk()
            ->assertSee('Monitoring Keaktifan Santri')
            ->assertSee('Ahmad Zaki');

        $this->actingAs($this->pengampu())
            ->get(route('monitoring.keaktifan'))
            ->assertOk()
            ->assertSee('Jumlah Santri');
    }

    public function test_guru_dan_wali_ditolak(): void
    {
        foreach (['guru1', 'wali1', 'wali2'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)
                ->get(route('monitoring.keaktifan'))
                ->assertForbidden();
        }
    }

    public function test_rekap_setoran_dan_kehadiran_tampil_benar(): void
    {
        $this->catatAbsensi('2026002', '2026-11-21', StatusAbsensi::Hadir);
        $this->catatAbsensi('2026002', '2026-11-20', StatusAbsensi::Sakit);
        $this->catatAbsensi('2026003', '2026-11-21', StatusAbsensi::Alpa);

        $this->actingAs($this->pengampu())
            ->get(route('monitoring.keaktifan'))
            ->assertOk()
            ->assertSee('Ahmad Zaki')
            ->assertSee('1 / 2')
            ->assertSee('50,0%')
            ->assertSee('0,0%');
    }

    public function test_filter_kelas_dan_pencarian_mempersempit(): void
    {
        $kelas1 = Kelas::where('kode_kelas', 'KLS-1A')->firstOrFail();

        $this->actingAs($this->pengampu())
            ->get(route('monitoring.keaktifan', ['kelas_id' => $kelas1->id]))
            ->assertOk()
            ->assertSee('Ahmad Zaki')
            ->assertSee('Siti Fatimah')
            ->assertDontSee('Muhammad Rafa');

        $this->actingAs($this->pengampu())
            ->get(route('monitoring.keaktifan', ['q' => '2026003']))
            ->assertOk()
            ->assertSee('Muhammad Rafa')
            ->assertDontSee('Ahmad Zaki');
    }

    public function test_filter_bulan_membatasi_periode_setoran_dan_absensi(): void
    {
        $santri = $this->santri('2026002');

        SetoranHafalan::create([
            'santri_id' => $santri->id,
            'guru_id' => $this->guru()->id,
            'tanggal' => '2026-10-15',
            'surah' => 'Al-Fatihah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 5,
            'jenis' => JenisSetoran::Ziyadah->value,
            'catatan' => null,
        ]);
        $this->catatAbsensi('2026002', '2026-10-15', StatusAbsensi::Hadir);
        $this->catatAbsensi('2026002', '2026-11-21', StatusAbsensi::Hadir);

        $service = app(MonitoringKeaktifan::class);
        $filterDasar = ['q' => null, 'kelas_id' => null, 'bulan' => null];

        $semua = $service->laporan($filterDasar)['data']->firstWhere('nis', '2026002');
        $this->assertSame(1, $semua['jumlah_setoran']);
        $this->assertSame(2, $semua['total_absensi']);

        $november = $service->laporan([...$filterDasar, 'bulan' => '2026-11'])['data']
            ->firstWhere('nis', '2026002');
        $this->assertSame(0, $november['jumlah_setoran']);
        $this->assertSame(1, $november['total_absensi']);
        $this->assertSame(100.0, $november['persentase_hadir']);

        $this->actingAs($this->pengampu())
            ->get(route('monitoring.keaktifan', ['bulan' => '2026-11']))
            ->assertOk();
    }

    public function test_ringkasan_menghitung_santri_tanpa_aktivitas(): void
    {
        $service = app(MonitoringKeaktifan::class);
        $ringkasan = $service->laporan(['q' => null, 'kelas_id' => null, 'bulan' => null])['ringkasan'];

        $this->assertSame(3, $ringkasan['jumlah_santri']);
        $this->assertSame(1, $ringkasan['total_setoran']);
        $this->assertSame(2, $ringkasan['tanpa_aktivitas']);

        $this->catatAbsensi('2026003', '2026-11-21', StatusAbsensi::Hadir);

        $ringkasan = $service->laporan(['q' => null, 'kelas_id' => null, 'bulan' => null])['ringkasan'];
        $this->assertSame(1, $ringkasan['tanpa_aktivitas']);
    }

    public function test_filter_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->get(route('monitoring.keaktifan', ['kelas_id' => 999999]))
            ->assertSessionHasErrors('kelas_id');

        $this->actingAs($this->admin())
            ->get(route('monitoring.keaktifan', ['bulan' => '2026-13']))
            ->assertSessionHasErrors('bulan');

        $this->actingAs($this->admin())
            ->get(route('monitoring.keaktifan', ['q' => str_repeat('a', 101)]))
            ->assertSessionHasErrors('q');
    }
}
