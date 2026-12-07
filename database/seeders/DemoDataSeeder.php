<?php

namespace Database\Seeders;

use App\Enums\JenisSetoran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusSantri;
use App\Models\Alamat;
use App\Models\DataSPP;
use App\Models\Kelas;
use App\Models\RekapHafalan;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('username', 'guru1')->firstOrFail();
        $wali1 = User::where('username', 'wali1')->firstOrFail();
        $wali2 = User::where('username', 'wali2')->firstOrFail();

        DB::transaction(function () use ($guru, $wali1, $wali2) {
            $kelas1 = Kelas::firstOrCreate(
                ['kode_kelas' => 'KLS-1A'],
                ['nama_kelas' => 'Kelas 1A', 'tahun_ajaran' => '2026/2027', 'guru_id' => $guru->id]
            );
            $kelas2 = Kelas::firstOrCreate(
                ['kode_kelas' => 'KLS-2A'],
                ['nama_kelas' => 'Kelas 2A', 'tahun_ajaran' => '2026/2027', 'guru_id' => $guru->id]
            );

            $dataSantri = [
                ['nis' => '2026001', 'nama' => 'Ahmad Zaki', 'kelas' => $kelas1, 'wali' => $wali1],
                ['nis' => '2026002', 'nama' => 'Siti Fatimah', 'kelas' => $kelas1, 'wali' => $wali1],
                ['nis' => '2026003', 'nama' => 'Muhammad Rafa', 'kelas' => $kelas2, 'wali' => $wali2],
            ];

            foreach ($dataSantri as $item) {
                $santri = Santri::withTrashed()->updateOrCreate(
                    ['nis' => $item['nis']],
                    [
                        'nama_lengkap' => $item['nama'],
                        'kelas_id' => $item['kelas']->id,
                        'status' => StatusSantri::Aktif->value,
                        'wali_id' => $item['wali']->id,
                    ]
                );

                if ($santri->trashed()) {
                    $santri->restore();
                }

                Alamat::updateOrCreate(
                    ['santri_id' => $santri->id],
                    [
                        'jalan' => 'Jalan Melati No. 12',
                        'desa' => 'Desa Sukamaju',
                        'kecamatan' => 'Kecamatan Cibeureum',
                        'kabupaten' => 'Kabupaten Bandung',
                    ]
                );

                // Data demo; tarif SPP resmi memakai config('spp.tarif') (SPEC.md §9 poin 11).
                DataSPP::firstOrCreate(
                    ['santri_id' => $santri->id, 'bulan_tagihan' => '2026-11'],
                    [
                        'nominal_tagihan' => (int) config('spp.tarif', 300000),
                        'total_dibayar' => 0,
                        'status' => StatusPembayaran::BelumBayar->value,
                    ]
                );
            }

            $santriPertama = Santri::where('nis', '2026001')->firstOrFail();

            if ($santriPertama->setoranHafalan()->doesntExist()) {
                SetoranHafalan::create([
                    'santri_id' => $santriPertama->id,
                    'guru_id' => $guru->id,
                    'tanggal' => now()->toDateString(),
                    'surah' => 'Al-Baqarah',
                    'ayat_mulai' => 1,
                    'ayat_selesai' => 10,
                    'jenis' => JenisSetoran::Ziyadah->value,
                    'catatan' => null,
                ]);

                RekapHafalan::perbarui($santriPertama);
            }

            foreach (Santri::all() as $santri) {
                if ($santri->rekapHafalan()->doesntExist()) {
                    RekapHafalan::perbarui($santri);
                }
            }
        });
    }
}
