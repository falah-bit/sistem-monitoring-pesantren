<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekapOtomatisExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    /**
     * @param  Collection<int, array<string, mixed>>  $data
     */
    public function __construct(private readonly Collection $data) {}

    public function collection(): Collection
    {
        return $this->data;
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'NIS',
            'Nama Santri',
            'Kelas',
            'Jumlah Setoran',
            'Total Ayat',
            'Hadir',
            'Total Absensi',
            '% Hadir',
            'Jumlah Pelanggaran',
            'Pelanggaran Berat',
            'Status Tindak Lanjut Terakhir',
            'Total Tagihan',
            'Total Dibayar',
            'Sisa Tagihan',
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<int, mixed>
     */
    public function map($row): array
    {
        return [
            $row['nis'],
            $row['nama'],
            $row['kelas'],
            $row['jumlah_setoran'],
            $row['total_ayat'],
            $row['hadir'],
            $row['total_absensi'],
            $row['persentase_hadir'],
            $row['jumlah_pelanggaran'],
            $row['jumlah_pelanggaran_berat'],
            $row['status_tindak_terakhir'],
            $row['total_tagihan'],
            $row['total_dibayar'],
            $row['sisa_tagihan'],
        ];
    }
}
