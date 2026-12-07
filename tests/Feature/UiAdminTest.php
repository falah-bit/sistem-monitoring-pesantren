<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_dashboard_admin_menampilkan_ringkasan_sesuai_referensi(): void
    {
        $this->actingAs($this->admin())
            ->get(route('dashboard.santri'))
            ->assertOk()
            ->assertSee('Assalamu\'alaikum, Abdul Hakim')
            ->assertSee('Total Santri')
            ->assertSee('Santri Aktif')
            ->assertSee('Setoran Hafalan Hari Ini')
            ->assertSee('Santri Bermasalah')
            ->assertSee('Statistik Hafalan Santri')
            ->assertSee('Ringkasan Keuangan')
            ->assertSee('Status Pembayaran')
            ->assertSee('Total Tunggakan')
            ->assertSee('Aktivitas Terbaru');
    }

    public function test_halaman_data_santri_menampilkan_ringkasan_dan_tabel(): void
    {
        $this->actingAs($this->admin())
            ->get(route('santri.index'))
            ->assertOk()
            ->assertSee('Kelola dan pantau data seluruh santri pondok.')
            ->assertSee('Total Santri')
            ->assertSee('Santri Nonaktif')
            ->assertSee('Santri Lulus')
            ->assertSee('Tahun Ajaran')
            ->assertSee('Daftar Santri')
            ->assertSee('Tanggal Masuk')
            ->assertSee('Menampilkan 1 - 3 dari 3 data')
            ->assertSee('Ahmad Zaki');
    }

    public function test_filter_tahun_ajaran_menyaring_data_santri(): void
    {
        $tahunAjaran = Kelas::firstOrFail()->tahun_ajaran;

        $this->actingAs($this->admin())
            ->get(route('santri.index', ['tahun_ajaran' => $tahunAjaran]))
            ->assertOk()
            ->assertSee('Ahmad Zaki');

        $this->actingAs($this->admin())
            ->get(route('santri.index', ['tahun_ajaran' => '1999/2000']))
            ->assertOk()
            ->assertDontSee('Ahmad Zaki')
            ->assertSee('Belum ada data santri.');
    }

    public function test_header_admin_memiliki_pencarian_global(): void
    {
        $this->actingAs($this->admin())
            ->get(route('dashboard.santri'))
            ->assertOk()
            ->assertSee('cari-global')
            ->assertSee('Cari nama santri, NIS, atau kelas...');

        $html = $this->actingAs($this->admin())
            ->get(route('dashboard.santri'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('action="'.route('santri.index').'"', $html);
    }

    public function test_halaman_pembayaran_spp_mengikuti_pola_referensi(): void
    {
        $this->actingAs($this->admin())
            ->get(route('spp.cari'))
            ->assertOk()
            ->assertSee('Kelola pembayaran bulanan dan cicilan santri.')
            ->assertSee('Total Pembayaran Bulan Ini')
            ->assertSee('Sudah Lunas')
            ->assertSee('Belum Bayar')
            ->assertSee('Daftar Pembayaran SPP')
            ->assertSee('Lihat Tagihan')
            ->assertSee('Menampilkan 1 - 3 dari 3 data')
            ->assertSee('Ringkasan Pembayaran Bulanan')
            ->assertSee('Total Tagihan')
            ->assertSee('Sudah Dibayar')
            ->assertSee('Sisa Tagihan');

        $html = $this->actingAs($this->admin())
            ->get(route('spp.cari'))
            ->assertOk()
            ->getContent();

        $urutan = [];
        foreach (['Bulan', 'Kelas', 'Status', 'Cari nama santri atau NIS'] as $label) {
            preg_match('/>\s*'.preg_quote($label, '/').'\s*</', $html, $pertandingan, PREG_OFFSET_CAPTURE);
            $urutan[$label] = $pertandingan[0][1];
        }

        $this->assertLessThan($urutan['Kelas'], $urutan['Bulan']);
        $this->assertLessThan($urutan['Status'], $urutan['Kelas']);
        $this->assertLessThan($urutan['Cari nama santri atau NIS'], $urutan['Status']);
    }

    public function test_halaman_kuitansi_memakai_halaman_spp_yang_sama(): void
    {
        $this->actingAs($this->admin())
            ->get(route('spp.cari', ['kuitansi' => 1]))
            ->assertOk()
            ->assertSee('Kuitansi Pembayaran')
            ->assertSee('Lihat, kelola, dan cetak bukti transaksi pembayaran santri.')
            ->assertSee('Kuitansi Bulan Ini')
            ->assertSee('+ Buat Kuitansi')
            ->assertSee('Riwayat Kuitansi')
            ->assertSee('Semua Jenis')
            ->assertSee('Belum ada kuitansi pada bulan ini.');
    }

    public function test_halaman_infak_mengikuti_pola_referensi(): void
    {
        $this->actingAs($this->admin())
            ->get(route('infak.index'))
            ->assertOk()
            ->assertSee('Kelola pencatatan infak santri dan rekap penerimaan.')
            ->assertSee('Infaq Terkumpul Bulan Ini')
            ->assertSee('Total Transaksi')
            ->assertSee('Santri Berinfaq')
            ->assertSee('Catat Infak')
            ->assertSee('Riwayat Infak')
            ->assertSee('No. Kuitansi')
            ->assertSee('Simpan Infak');
    }

    public function test_halaman_tunggakan_memiliki_tindak_lanjut_dan_cetak(): void
    {
        $this->actingAs($this->admin())
            ->get(route('laporan.tunggakan'))
            ->assertOk()
            ->assertSee('Pantau tagihan yang belum lunas dan lakukan tindak lanjut pembayaran.')
            ->assertSee('Total Tunggakan')
            ->assertSee('Santri Menunggak')
            ->assertSee('Kirim Pengingat')
            ->assertSee('Cetak Laporan')
            ->assertSee('Ringkasan Tunggakan')
            ->assertSee('Pengingat Pembayaran')
            ->assertSee('Daftar Tunggakan');
    }

    public function test_halaman_laporan_menampilkan_ringkasan_dan_ekspor(): void
    {
        $this->actingAs($this->admin())
            ->get(route('rekap.otomatis'))
            ->assertOk()
            ->assertSee('Ringkasan dan analisis data administrasi pondok.')
            ->assertSee('Pembayaran SPP')
            ->assertSee('Pembayaran Infaq')
            ->assertSee('Total Tunggakan')
            ->assertSee('Total Santri')
            ->assertSee('Export PDF')
            ->assertSee('Export Excel')
            ->assertSee('Rekap Detail Administrasi Santri');
    }

    private function admin(): User
    {
        return User::where('username', 'admin')->firstOrFail();
    }
}
