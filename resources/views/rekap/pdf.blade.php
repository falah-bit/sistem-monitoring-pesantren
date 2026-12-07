<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Rekap Otomatis</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #111827;
        }
        h1 {
            font-size: 18px;
            margin: 0 0 4px;
        }
        h2 {
            font-size: 12px;
            margin: 18px 0 6px;
        }
        .subtitle {
            color: #6b7280;
            margin-bottom: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 5px 6px;
            text-align: left;
        }
        th {
            background: #f3f4f6;
            font-size: 9px;
            text-transform: uppercase;
        }
        .ringkasan td {
            border: none;
            padding: 3px 0;
        }
        .label {
            color: #6b7280;
        }
        .nominal {
            font-weight: bold;
        }
        .footer {
            margin-top: 16px;
            color: #6b7280;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <h1>Laporan Rekap Otomatis</h1>
    <p class="subtitle">
        Pondok Pesantren Hamalatul Quran Asrama Dauroh Takhtim —
        Periode {{ $filter['bulan'] ?? 'seluruh data' }}
    </p>

    <h2>Ringkasan Keuangan dan Santri</h2>
    <table class="ringkasan">
        <tr>
            <td class="label">Pembayaran SPP</td>
            <td>Rp {{ number_format($laporan['spp'], 0, ',', '.') }}</td>
            <td class="label">Pembayaran Infaq</td>
            <td>Rp {{ number_format($laporan['infaq'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Total Tunggakan</td>
            <td>Rp {{ number_format($laporan['tunggakan'], 0, ',', '.') }}</td>
            <td class="label">Total Santri</td>
            <td>{{ $laporan['totalSantri'] }}</td>
        </tr>
        <tr>
            <td class="label">Status SPP</td>
            <td colspan="3">
                Lunas {{ $laporan['status']['LUNAS'] }},
                Cicilan {{ $laporan['status']['CICILAN'] }},
                Belum bayar {{ $laporan['status']['BELUM_BAYAR'] }}
            </td>
        </tr>
        <tr>
            <td class="label">Jumlah Setoran</td>
            <td>{{ $ringkasan['total_setoran'] }}</td>
            <td class="label">Rata-rata Kehadiran</td>
            <td>{{ number_format($ringkasan['rata_rata_kehadiran'], 1, ',', '.') }}%</td>
        </tr>
    </table>

    <h2>Detail Santri</h2>
    <table>
        <thead>
            <tr>
                <th>Santri</th>
                <th>Kelas</th>
                <th>Setoran</th>
                <th>Total Ayat</th>
                <th>Kehadiran</th>
                <th>% Hadir</th>
                <th>Pelanggaran</th>
                <th>Sisa Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $item['nama'] }} ({{ $item['nis'] }})</td>
                    <td>{{ $item['kelas'] }}</td>
                    <td>{{ $item['jumlah_setoran'] }}</td>
                    <td>{{ $item['total_ayat'] }}</td>
                    <td>{{ $item['hadir'] }} / {{ $item['total_absensi'] }}</td>
                    <td>{{ number_format($item['persentase_hadir'], 1, ',', '.') }}%</td>
                    <td>{{ $item['jumlah_pelanggaran'] }}</td>
                    <td class="nominal">Rp {{ number_format($item['sisa_tagihan'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada data yang cocok dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Dicetak pada {{ now()->format('d/m/Y H:i') }} dari data sistem monitoring pesantren.</p>
</body>
</html>
