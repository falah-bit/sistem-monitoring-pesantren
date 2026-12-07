<?php

namespace Tests\Feature;

use App\Enums\AksiAudit;
use App\Enums\JenisPembayaran;
use App\Enums\StatusSantri;
use App\Models\AuditLog;
use App\Models\DataSPP;
use App\Models\Infak;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\User;
use App\Support\KuitansiData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class InfakTest extends TestCase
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

    private function santri(): Santri
    {
        return Santri::where('nis', '2026001')->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function dataInfak(array $overrides = []): array
    {
        return array_merge([
            'santri_id' => $this->santri()->id,
            'nominal' => 75000,
            'tanggal_infak' => '2026-11-21',
            'catatan' => 'Infak pembangunan asrama',
        ], $overrides);
    }

    public function test_admin_membuka_halaman_infak_dan_melihat_form(): void
    {
        $this->actingAs($this->admin())
            ->get(route('infak.index'))
            ->assertOk()
            ->assertSee('Catat Infak')
            ->assertSee('Ahmad Zaki')
            ->assertSee('Riwayat Infak');
    }

    public function test_admin_mencatat_infak_dan_audit_keuangannya(): void
    {
        $infak = Infak::catat(
            $this->santri(),
            75000,
            '2026-11-21',
            'Infak pembangunan asrama',
            $this->admin()
        );

        $this->assertDatabaseHas('infak', [
            'id' => $infak->id,
            'santri_id' => $this->santri()->id,
            'nominal' => 75000,
            'no_kuitansi' => 'KW/2026/11/21',
            'admin_id' => $this->admin()->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'aksi' => AksiAudit::InfakDicatat->value,
            'entitas' => 'Infak',
            'entitas_id' => $infak->id,
            'user_id' => $this->admin()->id,
        ]);
    }

    public function test_infak_disimpan_lewat_form_dengan_pesan_sukses(): void
    {
        $this->actingAs($this->admin())
            ->post(route('infak.store'), $this->dataInfak())
            ->assertRedirect(route('infak.index'));

        $this->assertDatabaseHas('infak', ['no_kuitansi' => 'KW/2026/11/21']);

        $this->actingAs($this->admin())
            ->get(route('infak.index'))
            ->assertSee('Infak berhasil disimpan. No. kuitansi: KW/2026/11/21.')
            ->assertSee('Infak pembangunan asrama')
            ->assertSee('Rp 75.000');
    }

    public function test_validasi_infak_ditolak_tanpa_menyimpan_data(): void
    {
        $this->actingAs($this->admin())
            ->post(route('infak.store'), $this->dataInfak(['nominal' => 0]))
            ->assertSessionHasErrors('nominal');

        $this->actingAs($this->admin())
            ->post(route('infak.store'), $this->dataInfak(['santri_id' => 999999]))
            ->assertSessionHasErrors('santri_id');

        $this->actingAs($this->admin())
            ->post(route('infak.store'), $this->dataInfak(['tanggal_infak' => 'bukan-tanggal']))
            ->assertSessionHasErrors('tanggal_infak');

        $this->assertDatabaseCount('infak', 0);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_nomor_kuitansi_infak_dan_spp_memakai_satu_seri(): void
    {
        $admin = $this->admin();
        $tagihan = DataSPP::where('bulan_tagihan', '2026-11')->firstOrFail();

        $pembayaranPertama = Pembayaran::catat(
            $tagihan,
            10000,
            '2026-11-21',
            JenisPembayaran::Cicilan->value,
            $admin
        );

        $infak = Infak::catat($this->santri(), 75000, '2026-11-21', null, $admin);

        $pembayaranKedua = Pembayaran::catat(
            $tagihan,
            10000,
            '2026-11-21',
            JenisPembayaran::Cicilan->value,
            $admin
        );

        $this->assertSame('KW/2026/11/21', $pembayaranPertama->no_kuitansi);
        $this->assertSame('KW/2026/11/21-02', $infak->no_kuitansi);
        $this->assertSame('KW/2026/11/21-03', $pembayaranKedua->no_kuitansi);
    }

    public function test_gagal_menulis_audit_membatalkan_infak(): void
    {
        AuditLog::saving(function () {
            throw new RuntimeException('Simulasi gagal menulis audit.');
        });

        try {
            Infak::catat($this->santri(), 75000, '2026-11-21', null, $this->admin());
            $this->fail('Seharusnya melempar exception.');
        } catch (RuntimeException) {
            // Transaksi harus rollback.
        }

        $this->assertDatabaseCount('infak', 0);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_kuitansi_infak_menghasilkan_pdf(): void
    {
        $infak = Infak::catat($this->santri(), 75000, '2026-11-21', 'Infak pembangunan asrama', $this->admin());

        $response = $this->actingAs($this->admin())
            ->get(route('infak.kuitansi', $infak));

        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_template_kuitansi_infak_memuat_data_yang_benar(): void
    {
        $infak = Infak::catat($this->santri(), 75000, '2026-11-21', 'Infak pembangunan asrama', $this->admin());

        $html = view('kuitansi.pdf', [
            'kuitansi' => KuitansiData::dariInfak($infak),
        ])->render();

        $this->assertStringContainsString('Kuitansi Infak', $html);
        $this->assertStringContainsString('KW/2026/11/21', $html);
        $this->assertStringContainsString('21/11/2026', $html);
        $this->assertStringContainsString('Ahmad Zaki', $html);
        $this->assertStringContainsString('2026001', $html);
        $this->assertStringContainsString('Rp 75.000', $html);
        $this->assertStringContainsString('Infak pembangunan asrama', $html);
        $this->assertStringContainsString('Abdul Hakim', $html);
    }

    public function test_kuitansi_infak_bisa_diunduh(): void
    {
        $infak = Infak::catat($this->santri(), 75000, '2026-11-21', null, $this->admin());

        $response = $this->actingAs($this->admin())
            ->get(route('infak.kuitansi', ['infak' => $infak, 'download' => 1]));

        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString(
            'kuitansi-infak-kw-2026-11-21.pdf',
            (string) $response->headers->get('Content-Disposition')
        );
    }

    public function test_non_admin_ditolak_mengakses_infak(): void
    {
        $infak = Infak::catat($this->santri(), 75000, '2026-11-21', null, $this->admin());

        foreach (['pengampu', 'guru1', 'wali1'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)->get(route('infak.index'))->assertForbidden();
            $this->actingAs($user)->post(route('infak.store'), $this->dataInfak())->assertForbidden();
            $this->actingAs($user)->get(route('infak.kuitansi', $infak))->assertForbidden();
        }
    }

    public function test_santri_punya_riwayat_infak_tidak_dihapus_permanen(): void
    {
        $santri = $this->santri();
        Infak::catat($santri, 75000, '2026-11-21', null, $this->admin());

        $santri->hapusDenganAman();

        $this->assertSame(StatusSantri::NonAktif->value, $santri->fresh()->status);
        $this->assertSoftDeleted('santri', ['id' => $santri->id]);
        $this->assertDatabaseHas('infak', ['santri_id' => $santri->id]);
    }
}
