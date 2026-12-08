<?php

namespace Tests\Feature;

use App\Enums\JenisPembayaran;
use App\Enums\StatusPembayaran;
use App\Exports\LaporanTunggakanExport;
use App\Models\DataSPP;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTunggakanTest extends TestCase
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

    private function kelas(string $kode): Kelas
    {
        return Kelas::where('kode_kelas', $kode)->firstOrFail();
    }

    private function tagihanSatu(): DataSPP
    {
        return DataSPP::where('bulan_tagihan', '2026-11')
            ->whereHas('santri', fn ($q) => $q->where('nis', '2026001'))
            ->firstOrFail();
    }

    public function test_admin_melihat_laporan_dan_ringkasan_tunggakan(): void
    {
        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan'))
            ->assertOk()
            ->assertSee('Laporan Tunggakan SPP')
            ->assertSee('Ahmad Zaki')
            ->assertSee('Muhammad Rafa')
            ->assertSee('Rp 900.000')
            ->assertSee('Rp 0');

        Pembayaran::catat(
            $this->tagihanSatu(),
            100000,
            '2026-11-21',
            JenisPembayaran::Cicilan->value,
            $this->admin()
        );

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan'))
            ->assertOk()
            ->assertSee('Rp 100.000')
            ->assertSee('Rp 800.000')
            ->assertSee(StatusPembayaran::Cicilan->label());
    }

    public function test_tagihan_yang_sudah_lunas_tidak_muncul(): void
    {
        Pembayaran::catat(
            $this->tagihanSatu(),
            300000,
            '2026-11-21',
            JenisPembayaran::Lunas->value,
            $this->admin()
        );

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan'))
            ->assertOk()
            ->assertDontSee('Ahmad Zaki')
            ->assertSee('Siti Fatimah')
            ->assertSee('Muhammad Rafa');
    }

    public function test_filter_kelas_bulan_dan_status_mempersempit_laporan(): void
    {
        $kelas1 = $this->kelas('KLS-1A');
        $kelas2 = $this->kelas('KLS-2A');

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan', ['kelas_id' => $kelas1->id]))
            ->assertOk()
            ->assertSee('Ahmad Zaki')
            ->assertSee('Siti Fatimah')
            ->assertDontSee('Muhammad Rafa');

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan', ['kelas_id' => $kelas2->id]))
            ->assertOk()
            ->assertSee('Muhammad Rafa')
            ->assertDontSee('Ahmad Zaki');

        $this->artisan('spp:generate-tagihan', ['bulan' => '2026-12'])->assertSuccessful();

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan', ['bulan' => '2026-12']))
            ->assertOk()
            ->assertSee('2026-12')
            ->assertDontSee('2026-11');

        Pembayaran::catat(
            $this->tagihanSatu(),
            100000,
            '2026-11-21',
            JenisPembayaran::Cicilan->value,
            $this->admin()
        );

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan', [
                'bulan' => '2026-11',
                'status' => StatusPembayaran::Cicilan->value,
            ]))
            ->assertOk()
            ->assertSee('Ahmad Zaki')
            ->assertDontSee('Siti Fatimah');
    }

    public function test_filter_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan', ['kelas_id' => 999999]))
            ->assertSessionHasErrors('kelas_id');

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan', ['bulan' => '2026-13']))
            ->assertSessionHasErrors('bulan');

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan', ['status' => StatusPembayaran::Lunas->value]))
            ->assertSessionHasErrors('status');
    }

    public function test_export_excel_memakai_filter_yang_sama(): void
    {
        $kelas1 = $this->kelas('KLS-1A');
        $filter = ['kelas_id' => $kelas1->id, 'bulan' => '2026-11', 'status' => null];

        $baris = (new LaporanTunggakanExport($filter))->collection();

        $this->assertCount(2, $baris);
        $this->assertSame('2026001', $baris->first()->santri->nis);

        $response = $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan.export', array_filter($filter)));

        $response->assertOk();
        $this->assertStringContainsString(
            'spreadsheetml',
            (string) $response->headers->get('Content-Type')
        );
        $this->assertStringContainsString(
            'laporan-tunggakan-',
            (string) $response->headers->get('Content-Disposition')
        );
    }

    public function test_pengampu_boleh_melihat_laporan_role_lain_ditolak(): void
    {
        $this->actingAs($this->pengampu())
            ->get(route('laporan.tunggakan'))
            ->assertOk();

        $this->actingAs($this->pengampu())
            ->get(route('laporan.tunggakan.export'))
            ->assertOk();

        foreach (['guru1', 'wali1'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)->get(route('laporan.tunggakan'))->assertForbidden();
            $this->actingAs($user)->get(route('laporan.tunggakan.export'))->assertForbidden();
        }
    }

    public function test_santri_yang_di_soft_delete_tidak_muncul_di_laporan_tunggakan(): void
    {
        $santri = $this->tagihanSatu()->santri;
        $santri->hapusDenganAman();

        $this->assertSoftDeleted('santri', ['id' => $santri->id]);

        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan'))
            ->assertOk()
            ->assertDontSee('Ahmad Zaki')
            ->assertSee('Siti Fatimah')
            ->assertSee('Rp 600.000');

        $baris = (new LaporanTunggakanExport([]))->collection();
        $this->assertFalse($baris->contains(fn ($item) => $item->santri_id === $santri->id));
    }
}
