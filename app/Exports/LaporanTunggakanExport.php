<?php

namespace App\Exports;

use App\Enums\StatusPembayaran;
use App\Models\DataSPP;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanTunggakanExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    /**
     * @param  array{bulan?: string|null, kelas_id?: int|null, status?: string|null}  $filter
     */
    public function __construct(private readonly array $filter) {}

    public function collection(): Collection
    {
        return DataSPP::laporanTunggakan($this->filter)
            ->orderBy('bulan_tagihan')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'Bulan Tagihan',
            'NIS',
            'Nama Santri',
            'Kelas',
            'Status',
            'Nominal Tagihan',
            'Total Dibayar',
            'Sisa Tagihan',
        ];
    }

    /**
     * @param  DataSPP  $spp
     * @return array<int, mixed>
     */
    public function map($spp): array
    {
        $santri = $spp->santri;

        return [
            $spp->bulan_tagihan,
            $santri?->nis ?? '-',
            $santri?->nama_lengkap ?? '-',
            $santri?->kelas?->nama_kelas ?? '-',
            StatusPembayaran::tryFrom((string) $spp->status)?->label() ?? $spp->status,
            $spp->nominal_tagihan,
            $spp->total_dibayar,
            $spp->hitungSisaTagihan(),
        ];
    }
}
