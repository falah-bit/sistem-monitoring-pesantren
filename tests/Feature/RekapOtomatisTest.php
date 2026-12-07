<?php

namespace Tests\Feature;

use App\Enums\JenisSetoran;
use App\Enums\StatusAbsensi;
use App\Enums\TingkatPelanggaran;
use App\Exports\RekapOtomatisExport;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\User;
use App\Services\RekapOtomatis;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekapOtomatisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function santri(string $nis): Santri
    {
        return Santri::where('nis', $nis)->firstOrFail();
    }

    private function filterDasar(): array
    {
        return ['q' => null, 'kelas_id' => null, 'bulan' => null];
    }

    private function catatAbsensi(string $nis, string $tanggal, StatusAbsensi $status): void
    {
        Absensi::simpan(
            ['tanggal' => $tanggal, 'status' => $status->value, 'catatan' => null],
            $this->santri($nis),
            $this->user('guru1')
        );
    }

    private function catatPelanggaran(string $nis, string $tanggal, TingkatPelanggaran $tingkat): void
    {
        Pelanggaran::catat([
            'tanggal' => $tanggal,
            'kategori' => 'Keterlambatan',
            'tingkat' => $tingkat->value,
            'deskripsi' => 'Data uji rekap.',
        ], $this->santri($nis), $this->user('pengampu'));
    }

    public function test_admin_dan_pengampu_boleh_membuka_rekap(): void
    {
        foreach (['admin', 'pengampu'] as $username) {
            $this->actingAs($this->user($username))
                ->get(route('rekap.otomatis'))
                ->assertOk()
                ->assertSee('Laporan')
                ->assertSee('Total Tunggakan');
        }
    }

    public function test_guru_dan_wali_ditolak(): void
    {
        foreach (['guru1', 'wali1', 'wali2'] as $username) {
            $this->actingAs($this->user($username))
                ->get(route('rekap.otomatis'))
                ->assertForbidden();

            $this->actingAs($this->user($username))
                ->get(route('rekap.otomatis.export'))
                ->assertForbidden();

            $this->actingAs($this->user($username))
                ->get(route('rekap.otomatis.pdf'))
                ->assertForbidden();
        }
    }

    public function test_pdf_laporan_dapat_diunduh_admin(): void
    {
        $respons = $this->actingAs($this->user('admin'))
            ->get(route('rekap.otomatis.pdf'))
            ->assertOk();

        $this->assertStringContainsString('application/pdf', $respons->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $respons->getContent());
    }

    public function test_rekap_menggabungkan_setoran_absensi_pelanggaran_dan_tagihan(): void
    {
        $this->catatAbsensi('2026001', '2026-11-21', StatusAbsensi::Hadir);
        $this->catatAbsensi('2026001', '2026-11-20', StatusAbsensi::Sakit);
        $this->catatPelanggaran('2026001', '2026-11-19', TingkatPelanggaran::Berat);

        $rekap = app(RekapOtomatis::class);
        $data = $rekap->data($this->filterDasar());
        $baris = $data->firstWhere('nis', '2026001');

        $this->assertSame(1, $baris['jumlah_setoran']);
        $this->assertSame(10, $baris['total_ayat']);
        $this->assertSame(1, $baris['hadir']);
        $this->assertSame(2, $baris['total_absensi']);
        $this->assertSame(50.0, $baris['persentase_hadir']);
        $this->assertSame(1, $baris['jumlah_pelanggaran']);
        $this->assertSame(1, $baris['jumlah_pelanggaran_berat']);
        $this->assertSame('Dilaporkan', $baris['status_tindak_terakhir']);
        $this->assertSame(300000, $baris['total_tagihan']);
        $this->assertSame(300000, $baris['sisa_tagihan']);

        $ringkasan = $rekap->ringkasan($data);
        $this->assertSame(3, $ringkasan['jumlah_santri']);
        $this->assertSame(1, $ringkasan['total_setoran']);
        $this->assertSame(1, $ringkasan['total_pelanggaran']);
        $this->assertSame(50.0, $ringkasan['rata_rata_kehadiran']);
        $this->assertSame(900000, $ringkasan['total_sisa_tagihan']);
    }

    public function test_filter_bulan_membatasi_semua_sumber_data(): void
    {
        $santri = $this->santri('2026001');

        SetoranHafalan::create([
            'santri_id' => $santri->id,
            'guru_id' => $this->user('guru1')->id,
            'tanggal' => '2026-10-15',
            'surah' => 'Al-Fatihah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 5,
            'jenis' => JenisSetoran::Ziyadah->value,
            'catatan' => null,
        ]);
        $this->catatAbsensi('2026001', '2026-10-15', StatusAbsensi::Hadir);
        $this->catatPelanggaran('2026001', '2026-10-15', TingkatPelanggaran::Ringan);
        $this->catatAbsensi('2026001', '2026-11-21', StatusAbsensi::Hadir);

        $rekap = app(RekapOtomatis::class);

        $semua = $rekap->data($this->filterDasar())->firstWhere('nis', '2026001');
        $this->assertSame(2, $semua['jumlah_setoran']);
        $this->assertSame(2, $semua['total_absensi']);
        $this->assertSame(1, $semua['jumlah_pelanggaran']);

        $oktober = $rekap->data([...$this->filterDasar(), 'bulan' => '2026-10'])->firstWhere('nis', '2026001');
        $this->assertSame(1, $oktober['jumlah_setoran']);
        $this->assertSame(1, $oktober['total_absensi']);
        $this->assertSame(1, $oktober['jumlah_pelanggaran']);
        $this->assertSame(0, $oktober['sisa_tagihan']);
    }

    public function test_filter_kelas_dan_pencarian_mempersempit(): void
    {
        $kelas1 = Kelas::where('kode_kelas', 'KLS-1A')->firstOrFail();
        $rekap = app(RekapOtomatis::class);

        $data = $rekap->data([...$this->filterDasar(), 'kelas_id' => $kelas1->id]);
        $this->assertCount(2, $data);
        $this->assertNotNull($data->firstWhere('nis', '2026001'));
        $this->assertNull($data->firstWhere('nis', '2026003'));

        $data = $rekap->data([...$this->filterDasar(), 'q' => '2026003']);
        $this->assertCount(1, $data);
        $this->assertSame('2026003', $data->first()['nis']);
    }

    public function test_export_excel_memakai_filter_yang_sama(): void
    {
        $kelas1 = Kelas::where('kode_kelas', 'KLS-1A')->firstOrFail();
        $filter = [...$this->filterDasar(), 'kelas_id' => $kelas1->id];

        $data = app(RekapOtomatis::class)->data($filter);
        $baris = (new RekapOtomatisExport($data))->collection();

        $this->assertCount(2, $baris);
        $this->assertSame('2026001', $baris->first()['nis']);
        $this->assertSame('Ahmad Zaki', (new RekapOtomatisExport($data))->map($baris->first())[1]);

        $response = $this->actingAs($this->user('admin'))
            ->get(route('rekap.otomatis.export', array_filter($filter)));

        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('rekap-otomatis-', (string) $response->headers->get('Content-Disposition'));
    }

    public function test_filter_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->user('admin'))
            ->get(route('rekap.otomatis', ['kelas_id' => 999999]))
            ->assertSessionHasErrors('kelas_id');

        $this->actingAs($this->user('admin'))
            ->get(route('rekap.otomatis', ['bulan' => '2026-13']))
            ->assertSessionHasErrors('bulan');
    }
}
