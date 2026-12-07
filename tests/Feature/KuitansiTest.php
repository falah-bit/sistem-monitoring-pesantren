<?php

namespace Tests\Feature;

use App\Enums\JenisPembayaran;
use App\Models\DataSPP;
use App\Models\Pembayaran;
use App\Models\User;
use App\Support\KuitansiData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KuitansiTest extends TestCase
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

    private function buatPembayaran(): Pembayaran
    {
        $tagihan = DataSPP::where('bulan_tagihan', '2026-11')->firstOrFail();

        return Pembayaran::catat(
            $tagihan,
            100000,
            '2026-11-21',
            JenisPembayaran::Cicilan->value,
            $this->admin()
        );
    }

    public function test_admin_mencetak_kuitansi_pdf(): void
    {
        $pembayaran = $this->buatPembayaran();

        $response = $this->actingAs($this->admin())
            ->get(route('pembayaran.kuitansi', $pembayaran));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_template_kuitansi_memuat_data_pembayaran_yang_benar(): void
    {
        $pembayaran = $this->buatPembayaran();

        $html = view('kuitansi.pdf', [
            'kuitansi' => KuitansiData::dariPembayaran(
                $pembayaran,
                JenisPembayaran::Cicilan->label()
            ),
        ])->render();

        $this->assertStringContainsString($pembayaran->no_kuitansi, $html);
        $this->assertStringContainsString('21/11/2026', $html);
        $this->assertStringContainsString('Ahmad Zaki', $html);
        $this->assertStringContainsString('Rp 100.000', $html);
        $this->assertStringContainsString('Rp 200.000', $html);
        $this->assertStringContainsString('Cicilan', $html);
        $this->assertStringContainsString('Abdul Hakim', $html);
    }

    public function test_kuitansi_cicilan_berikutnya_menghitung_sisa_tagihan_sebelumnya(): void
    {
        $pembayaran1 = $this->buatPembayaran();
        $tagihan = $pembayaran1->dataSpp;

        $pembayaran2 = Pembayaran::catat(
            $tagihan,
            150000,
            '2026-11-22',
            JenisPembayaran::Cicilan->value,
            $this->admin()
        );

        $html1 = view('kuitansi.pdf', [
            'kuitansi' => KuitansiData::dariPembayaran($pembayaran1, 'Cicilan'),
        ])->render();

        $this->assertStringContainsString('Rp 100.000', $html1);
        $this->assertStringContainsString('Rp 200.000', $html1);
        $this->assertStringNotContainsString('Sisa tagihan sebelumnya', $html1);

        $html2 = view('kuitansi.pdf', [
            'kuitansi' => KuitansiData::dariPembayaran($pembayaran2, 'Cicilan'),
        ])->render();

        $this->assertStringContainsString('Sisa tagihan sebelumnya', $html2);
        $this->assertStringContainsString('Rp 200.000', $html2);
        $this->assertStringContainsString('Rp 150.000', $html2);
        $this->assertStringContainsString('Rp 50.000', $html2);
    }

    public function test_kuitansi_bisa_diunduh(): void
    {
        $pembayaran = $this->buatPembayaran();

        $response = $this->actingAs($this->admin())
            ->get(route('pembayaran.kuitansi', [
                'pembayaran' => $pembayaran,
                'download' => 1,
            ]));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringContainsString(
            'attachment',
            (string) $response->headers->get('Content-Disposition')
        );
        $this->assertStringContainsString(
            'kuitansi-kw-2026-11-21.pdf',
            (string) $response->headers->get('Content-Disposition')
        );
    }

    public function test_kuitansi_tetap_bisa_dicetak_saat_santri_di_soft_delete(): void
    {
        $pembayaran = $this->buatPembayaran();
        $pembayaran->dataSpp->santri->hapusDenganAman();

        $this->actingAs($this->admin())
            ->get(route('pembayaran.kuitansi', $pembayaran))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_non_admin_ditolak_mencetak_kuitansi(): void
    {
        $pembayaran = $this->buatPembayaran();

        foreach (['pengampu', 'guru1', 'wali1'] as $username) {
            $this->actingAs(User::where('username', $username)->firstOrFail())
                ->get(route('pembayaran.kuitansi', $pembayaran))
                ->assertForbidden();
        }
    }
}
