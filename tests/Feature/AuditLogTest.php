<?php

namespace Tests\Feature;

use App\Enums\AksiAudit;
use App\Enums\JenisPembayaran;
use App\Models\DataSPP;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class AuditLogTest extends TestCase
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

    private function tagihan(): DataSPP
    {
        return DataSPP::where('bulan_tagihan', '2026-11')->firstOrFail();
    }

    private function bayar(): Pembayaran
    {
        return Pembayaran::catat(
            $this->tagihan(),
            100000,
            '2026-11-21',
            JenisPembayaran::Cicilan->value,
            $this->admin()
        );
    }

    public function test_pembayaran_mencatat_audit_log_keuangan(): void
    {
        $pembayaran = $this->bayar();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin()->id,
            'aksi' => AksiAudit::PembayaranDicatat->value,
            'entitas' => 'Pembayaran',
            'entitas_id' => $pembayaran->id,
        ]);

        $this->actingAs($this->admin())
            ->get(route('audit-log.index'))
            ->assertOk()
            ->assertSee('KW/2026/11/21')
            ->assertSee('Abdul Hakim')
            ->assertSee('Rp 100.000')
            ->assertSee('read-only');
    }

    public function test_audit_log_ikut_rollback_saat_transaksi_pembayaran_gagal(): void
    {
        $tagihan = $this->tagihan();

        DataSPP::saving(function () {
            throw new RuntimeException('Simulasi gagal update tunggakan.');
        });

        try {
            Pembayaran::catat(
                $tagihan,
                100000,
                '2026-11-21',
                JenisPembayaran::Cicilan->value,
                $this->admin()
            );
            $this->fail('Seharusnya melempar exception.');
        } catch (RuntimeException) {
            // Transaksi harus rollback.
        }

        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertDatabaseCount('audit_logs', 0);
        $this->assertSame(0, $tagihan->fresh()->total_dibayar);
    }

    public function test_audit_log_bisa_difilter_memakai_kata_kunci(): void
    {
        $pembayaran = $this->bayar();

        $this->actingAs($this->admin())
            ->get(route('audit-log.index', ['q' => $pembayaran->no_kuitansi]))
            ->assertOk()
            ->assertSee($pembayaran->no_kuitansi)
            ->assertSee('Abdul Hakim');

        $this->actingAs($this->admin())
            ->get(route('audit-log.index', ['q' => 'tidak-ada']))
            ->assertOk()
            ->assertDontSee($pembayaran->no_kuitansi);
    }

    public function test_non_admin_ditolak_mengakses_audit_log(): void
    {
        foreach (['pengampu', 'guru1', 'wali1'] as $username) {
            $this->actingAs(User::where('username', $username)->firstOrFail())
                ->get(route('audit-log.index'))
                ->assertForbidden();
        }
    }
}
