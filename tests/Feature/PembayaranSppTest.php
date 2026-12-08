<?php

namespace Tests\Feature;

use App\Enums\JenisPembayaran;
use App\Models\DataSPP;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class PembayaranSppTest extends TestCase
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

    private function buatTagihan(int $nominal = 100000, string $bulan = '2026-11'): DataSPP
    {
        $santri = Santri::create([
            'nis' => '2026100',
            'nama_lengkap' => 'Santri SPP Uji',
            'kelas_id' => Kelas::firstOrFail()->id,
            'status' => 'AKTIF',
        ]);

        return DataSPP::create([
            'santri_id' => $santri->id,
            'bulan_tagihan' => $bulan,
            'nominal_tagihan' => $nominal,
            'total_dibayar' => 0,
            'status' => 'BELUM_BAYAR',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function dataBayar(DataSPP $tagihan, int $nominal, string $tanggal = '2026-11-21'): array
    {
        return [
            'data_spp_id' => $tagihan->id,
            'nominal_bayar' => $nominal,
            'tanggal_bayar' => $tanggal,
            'jenis' => JenisPembayaran::Cicilan->value,
        ];
    }

    public function test_admin_mencari_santri_dan_melihat_rincian_tagihan(): void
    {
        $this->actingAs($this->admin())
            ->get(route('spp.cari', ['q' => '2026001']))
            ->assertOk()
            ->assertSee('Ahmad Zaki');

        $santri = Santri::where('nis', '2026001')->firstOrFail();

        $this->actingAs($this->admin())
            ->get(route('spp.show', $santri))
            ->assertOk()
            ->assertSee('2026-11')
            ->assertSee('300.000');
    }

    public function test_pembayaran_melebihi_sisa_ditolak_tanpa_menyimpan_data(): void
    {
        $tagihan = $this->buatTagihan();

        $this->actingAs($this->admin())
            ->from(route('spp.show', $tagihan->santri_id))
            ->post(route('spp.pembayaran', $tagihan), $this->dataBayar($tagihan, 150000))
            ->assertRedirect(route('spp.show', $tagihan->santri_id))
            ->assertSessionHasErrors('nominal_bayar');

        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertSame(0, $tagihan->fresh()->total_dibayar);
        $this->assertSame('BELUM_BAYAR', $tagihan->fresh()->status);

        $this->actingAs($this->admin())
            ->get(route('spp.show', $tagihan->santri_id))
            ->assertSee('Nominal melebihi sisa tagihan');
    }

    public function test_cicilan_lalu_pelunasan_memperbarui_status_dan_sisa(): void
    {
        $tagihan = $this->buatTagihan();

        $this->actingAs($this->admin())
            ->post(route('spp.pembayaran', $tagihan), $this->dataBayar($tagihan, 40000))
            ->assertRedirect(route('spp.show', $tagihan->santri_id));

        $tagihan->refresh();
        $this->assertSame(40000, $tagihan->total_dibayar);
        $this->assertSame('CICILAN', $tagihan->status);
        $this->assertSame(60000, $tagihan->hitungSisaTagihan());

        $this->actingAs($this->admin())
            ->post(route('spp.pembayaran', $tagihan), $this->dataBayar($tagihan, 60000))
            ->assertRedirect(route('spp.show', $tagihan->santri_id));

        $tagihan->refresh();
        $this->assertSame(100000, $tagihan->total_dibayar);
        $this->assertSame('LUNAS', $tagihan->status);
        $this->assertSame(0, $tagihan->hitungSisaTagihan());
    }

    public function test_nomor_kuitansi_memakai_format_tanggal_dan_urutan(): void
    {
        $pertama = $this->buatTagihan(100000, '2026-10');
        $kedua = DataSPP::create([
            'santri_id' => $pertama->santri_id,
            'bulan_tagihan' => '2026-11',
            'nominal_tagihan' => 100000,
            'total_dibayar' => 0,
            'status' => 'BELUM_BAYAR',
        ]);

        $this->actingAs($this->admin())
            ->post(route('spp.pembayaran', $pertama), $this->dataBayar($pertama, 50000, '2026-11-21'));

        $this->actingAs($this->admin())
            ->post(route('spp.pembayaran', $kedua), $this->dataBayar($kedua, 50000, '2026-11-21'));

        $this->assertDatabaseHas('pembayaran', ['no_kuitansi' => 'KW/2026/11/21']);
        $this->assertDatabaseHas('pembayaran', ['no_kuitansi' => 'KW/2026/11/21-02']);
    }

    public function test_gagal_memperbarui_tunggakan_membatalkan_pembayaran(): void
    {
        $tagihan = $this->buatTagihan();

        DataSPP::saving(function () {
            throw new RuntimeException('Simulasi gagal update tunggakan.');
        });

        try {
            Pembayaran::catat($tagihan, 40000, '2026-11-21', JenisPembayaran::Cicilan->value, $this->admin());
            $this->fail('Seharusnya melempar exception.');
        } catch (RuntimeException) {
            // Transaksi harus rollback.
        }

        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertSame(0, $tagihan->fresh()->total_dibayar);
    }

    public function test_tagihan_bulanan_dibuat_otomatis_dan_idempoten(): void
    {
        $jumlahSantriAktif = Santri::where('status', 'AKTIF')->count();

        $this->artisan('spp:generate-tagihan', ['bulan' => '2026-12'])->assertSuccessful();

        $this->assertDatabaseCount('data_spp', (Santri::where('status', 'AKTIF')->count() * 2));
        $this->assertSame($jumlahSantriAktif, DataSPP::where('bulan_tagihan', '2026-12')->count());
        $this->assertSame(300000, (int) DataSPP::where('bulan_tagihan', '2026-12')->first()->nominal_tagihan);

        $this->artisan('spp:generate-tagihan', ['bulan' => '2026-12'])->assertSuccessful();
        $this->assertSame($jumlahSantriAktif, DataSPP::where('bulan_tagihan', '2026-12')->count());
    }

    public function test_tagihan_dibuat_saat_santri_baru_disimpan(): void
    {
        $admin = $this->admin();
        $nis = '2026123';

        $this->actingAs($admin)->post('/santri', [
            'nis' => $nis,
            'nama_lengkap' => 'Santri Baru Otomatis',
            'kelas_id' => Kelas::firstOrFail()->id,
            'status' => 'AKTIF',
            'jalan' => 'Jalan Baru',
            'desa' => 'Desa Baru',
            'kecamatan' => 'Kecamatan Baru',
            'kabupaten' => 'Kabupaten Baru',
        ])->assertRedirect(route('santri.index'));

        $santri = Santri::where('nis', $nis)->firstOrFail();
        $tagihan = $santri->dataSpp()->firstOrFail();

        $this->assertSame(now()->format('Y-m'), $tagihan->bulan_tagihan);
        $this->assertSame(300000, $tagihan->nominal_tagihan);
    }

    public function test_pengampu_melihat_tagihan_read_only_dan_non_admin_lain_ditolak(): void
    {
        $tagihan = $this->buatTagihan();
        $pengampu = User::where('username', 'pengampu')->firstOrFail();

        $this->actingAs($pengampu)->get(route('spp.cari'))->assertForbidden();
        $this->actingAs($pengampu)->get(route('spp.show', $tagihan->santri_id))
            ->assertOk()
            ->assertSee($tagihan->bulan_tagihan)
            ->assertDontSee(route('spp.pembayaran', $tagihan))
            ->assertDontSee('Cari santri lain');
        $this->actingAs($pengampu)->post(route('spp.pembayaran', $tagihan), $this->dataBayar($tagihan, 10000))->assertForbidden();

        foreach (['guru1', 'wali1'] as $username) {
            $user = User::where('username', $username)->firstOrFail();

            $this->actingAs($user)->get(route('spp.cari'))->assertForbidden();
            $this->actingAs($user)->get(route('spp.show', $tagihan->santri_id))->assertForbidden();
            $this->actingAs($user)->post(route('spp.pembayaran', $tagihan), $this->dataBayar($tagihan, 10000))->assertForbidden();
        }
    }
}
