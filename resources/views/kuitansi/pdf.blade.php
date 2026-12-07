<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi {{ $kuitansi->noKuitansi }}</title>
    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        .border-outer {
            border: 2px solid #0d5238;
            padding: 4px;
            background-color: #ffffff;
        }

        .border-inner {
            border: 1px solid #c5a859;
            padding: 20px 24px;
            background-color: #ffffff;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-logo {
            width: 55px;
            vertical-align: middle;
            text-align: center;
        }

        .logo-badge {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background-color: #0d5238;
            color: #f1d693;
            text-align: center;
            line-height: 46px;
            font-weight: bold;
            font-size: 16px;
            margin: 0 auto;
            border: 2px solid #c5a859;
        }

        .kop-text {
            vertical-align: middle;
            text-align: center;
            padding-left: 10px;
        }

        .kop-title {
            font-size: 16px;
            font-weight: bold;
            color: #0d5238;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kop-sub {
            font-size: 11px;
            color: #4b5563;
            margin: 2px 0 0 0;
            font-weight: 500;
        }

        .kop-address {
            font-size: 9px;
            color: #6b7280;
            margin: 2px 0 0 0;
        }

        .divider {
            border-top: 2px solid #0d5238;
            border-bottom: 1px solid #c5a859;
            height: 2px;
            margin: 10px 0 16px 0;
        }

        .judul-kuitansi-wrap {
            text-align: center;
            margin: 10px 0 16px 0;
        }

        .judul-kuitansi {
            display: inline-block;
            background-color: #0d5238;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            padding: 5px 24px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-radius: 3px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .info-table td {
            padding: 4px 6px;
            font-size: 11px;
            vertical-align: top;
        }

        .info-table td.label {
            width: 18%;
            color: #4b5563;
        }

        .info-table td.value {
            width: 32%;
            color: #111827;
        }

        .rincian-table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 16px 0;
        }

        .rincian-table th {
            background-color: #0d5238;
            color: #ffffff;
            padding: 8px 12px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .rincian-table th.right {
            text-align: right;
        }

        .rincian-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
            color: #1f2937;
        }

        .rincian-table td.right {
            text-align: right;
        }

        .rincian-table tr.highlight td {
            background-color: #ecfdf5;
            color: #065f46;
            font-weight: bold;
            font-size: 13px;
            border-top: 1px solid #a7f3d0;
            border-bottom: 2px solid #059669;
        }

        .pesan-box {
            background-color: #f0fdf4;
            border: 1px solid #a7f3d0;
            border-left: 4px solid #0d5238;
            padding: 8px 12px;
            color: #065f46;
            font-size: 10px;
            text-align: center;
            margin: 14px 0 20px 0;
            border-radius: 3px;
        }

        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        .ttd-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 15px;
        }

        .ttd-role {
            font-size: 10px;
            color: #4b5563;
            margin: 0;
        }

        .ttd-title {
            font-size: 11px;
            font-weight: bold;
            color: #111827;
            margin: 2px 0 0 0;
        }

        .ttd-space {
            height: 48px;
        }

        .ttd-name {
            font-size: 11px;
            font-weight: bold;
            color: #111827;
            text-decoration: underline;
            margin: 0;
        }

        .footer-note {
            margin-top: 24px;
            padding-top: 8px;
            border-top: 1px dashed #d1d5db;
            text-align: center;
            font-size: 9px;
            color: #9ca3af;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="border-outer">
        <div class="border-inner">
            <!-- Kop Pesantren -->
            <table class="kop-table">
                <tr>
                    <td class="kop-logo">
                        @php
                            $logoPath = null;
                            if (file_exists(public_path('images/logo.png'))) {
                                $logoPath = public_path('images/logo.png');
                            } elseif (file_exists(public_path('images/logo.jpg'))) {
                                $logoPath = public_path('images/logo.jpg');
                            }
                        @endphp
                        @if ($logoPath)
                            <img src="{{ $logoPath }}" alt="Logo" style="height: 48px; width: 48px; object-fit: contain;" />
                        @else
                            <div class="logo-badge">HQ</div>
                        @endif
                    </td>
                    <td class="kop-text">
                        <h1 class="kop-title">Pondok Pesantren Hamalatul Quran</h1>
                        <p class="kop-sub">Asrama Dauroh Takhtim</p>
                        <p class="kop-address">D.I. Yogyakarta, Indonesia | Sistem Informasi Manajemen Monitoring Terpadu</p>
                    </td>
                </tr>
            </table>

            <div class="divider"></div>

            <!-- Judul Kuitansi -->
            <div class="judul-kuitansi-wrap">
                <span class="judul-kuitansi">{{ $kuitansi->judul }}</span>
            </div>

            <!-- Informasi Utama -->
            <table class="info-table">
                <tr>
                    <td class="label">No. Kuitansi</td>
                    <td class="value">: <strong style="color: #0d5238; font-size: 12px;">{{ $kuitansi->noKuitansi }}</strong></td>
                    <td class="label">Tanggal</td>
                    <td class="value">: {{ $kuitansi->tanggal }}</td>
                </tr>
                <tr>
                    <td class="label">Diterima dari</td>
                    <td class="value">: <strong>{{ $kuitansi->nama }}</strong></td>
                    <td class="label">NIS</td>
                    <td class="value">: {{ $kuitansi->nis }}</td>
                </tr>
                <tr>
                    <td class="label">Kelas</td>
                    <td class="value">: {{ $kuitansi->kelas }}</td>
                    <td class="label">Jenis</td>
                    <td class="value">: <span style="font-weight: 600;">{{ $kuitansi->jenis }}</span></td>
                </tr>
            </table>

            <!-- Tabel Rincian -->
            <table class="rincian-table">
                <thead>
                    <tr>
                        <th>Rincian Keterangan</th>
                        <th class="right">Jumlah / Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kuitansi->rincian as $baris)
                        @php
                            $isHighlight = str_contains($baris['label'], 'dibayar') || str_contains($baris['label'], 'infak');
                        @endphp
                        <tr @class(['highlight' => $isHighlight])>
                            <td>{{ $baris['label'] }}</td>
                            <td class="right">{{ $baris['value'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pesan Penutup -->
            <div class="pesan-box">
                Terima kasih atas pembayaran yang telah dilakukan. Kuitansi ini merupakan bukti pembayaran resmi yang sah.
            </div>

            <!-- Tanda Tangan -->
            <table class="ttd-table">
                <tr>
                    <td>
                        <p class="ttd-role">Mengetahui,</p>
                        <p class="ttd-title">Petugas / Bendahara</p>
                        <div class="ttd-space"></div>
                        <p class="ttd-name">{{ $kuitansi->diterimaOleh }}</p>
                    </td>
                    <td>
                        <p class="ttd-role">Yogyakarta, {{ $kuitansi->tanggal }}</p>
                        <p class="ttd-title">Santri / Wali</p>
                        <div class="ttd-space"></div>
                        <p class="ttd-name">{{ $kuitansi->nama }}</p>
                    </td>
                </tr>
            </table>

            <!-- Catatan Kaki -->
            <div class="footer-note">
                Kuitansi ini sah tanpa tanda tangan basah apabila diterbitkan melalui sistem monitoring pesantren.
            </div>
        </div>
    </div>
</body>
</html>
