<?php

namespace App\Support;

use App\Models\Infak;
use App\Models\Pembayaran;

/**
 * Data yang sudah dinormalisasi untuk template kuitansi, baik transaksi SPP
 * maupun infak. View hanya menerima objek ini dan tidak mengambil data sendiri.
 */
final class KuitansiData
{
    /**
     * @param  array<int, array{label: string, value: string}>  $rincian
     */
    public function __construct(
        public readonly string $judul,
        public readonly string $noKuitansi,
        public readonly string $tanggal,
        public readonly string $nama,
        public readonly string $nis,
        public readonly string $kelas,
        public readonly string $jenis,
        public readonly array $rincian,
        public readonly string $diterimaOleh,
    ) {}

    public static function dariPembayaran(Pembayaran $pembayaran, string $jenisLabel): self
    {
        $pembayaran->loadMissing(['dataSpp.santri.kelas', 'dataSpp.pembayaran', 'admin']);

        $tagihan = $pembayaran->dataSpp;
        $santri = $tagihan?->santri;
        $admin = $pembayaran->admin?->nama ?? '-';

        $nominalTagihan = (int) ($tagihan?->nominal_tagihan ?? 0);
        $nominalBayar = (int) $pembayaran->nominal_bayar;

        $riwayatPembayaran = $tagihan?->pembayaran?->sortBy('id') ?? collect();

        // Hitung akumulasi pembayaran SEBELUM transaksi ini
        $dibayarSebelumnya = (int) $riwayatPembayaran
            ->where('id', '<', $pembayaran->id)
            ->sum('nominal_bayar');

        // Sisa tagihan sebelum pembayaran ini
        $sisaSebelumnya = max(0, $nominalTagihan - $dibayarSebelumnya);

        // Sisa tagihan setelah pembayaran ini
        $sisaSetelahnya = max(0, $sisaSebelumnya - $nominalBayar);

        $rincian = [
            ['label' => 'Bulan tagihan', 'value' => (string) ($tagihan?->bulan_tagihan ?? '-')],
            ['label' => 'Nominal tagihan', 'value' => self::rupiah($nominalTagihan)],
        ];

        // Jika ini adalah cicilan lanjutan, tampilkan sisa tagihan dari kwitansi sebelumnya
        if ($dibayarSebelumnya > 0) {
            $rincian[] = ['label' => 'Sisa tagihan sebelumnya', 'value' => self::rupiah($sisaSebelumnya)];
        }

        $rincian[] = ['label' => 'Jumlah dibayar', 'value' => self::rupiah($nominalBayar)];
        $rincian[] = ['label' => 'Sisa tagihan', 'value' => self::rupiah($sisaSetelahnya)];
        $rincian[] = ['label' => 'Diterima oleh', 'value' => $admin];

        return new self(
            judul: 'Kuitansi Pembayaran SPP',
            noKuitansi: (string) $pembayaran->no_kuitansi,
            tanggal: $pembayaran->tanggal_bayar?->format('d/m/Y') ?? '-',
            nama: $santri?->nama_lengkap ?? '-',
            nis: $santri?->nis ?? '-',
            kelas: $santri?->kelas?->nama_kelas ?? '-',
            jenis: $jenisLabel,
            rincian: $rincian,
            diterimaOleh: $admin,
        );
    }

    public static function dariInfak(Infak $infak): self
    {
        $infak->loadMissing(['santri.kelas', 'admin']);

        $santri = $infak->santri;
        $admin = $infak->admin?->nama ?? '-';

        return new self(
            judul: 'Kuitansi Infak',
            noKuitansi: (string) $infak->no_kuitansi,
            tanggal: $infak->tanggal_infak?->format('d/m/Y') ?? '-',
            nama: $santri?->nama_lengkap ?? '-',
            nis: $santri?->nis ?? '-',
            kelas: $santri?->kelas?->nama_kelas ?? '-',
            jenis: 'Infak',
            rincian: [
                ['label' => 'Jenis penerimaan', 'value' => 'Infak'],
                ['label' => 'Jumlah infak', 'value' => self::rupiah($infak->nominal)],
                ['label' => 'Catatan', 'value' => $infak->catatan ?: '-'],
                ['label' => 'Diterima oleh', 'value' => $admin],
            ],
            diterimaOleh: $admin,
        );
    }

    private static function rupiah(int|float|null $nilai): string
    {
        return 'Rp '.number_format((int) $nilai, 0, ',', '.');
    }
}
