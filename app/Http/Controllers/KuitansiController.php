<?php

namespace App\Http\Controllers;

use App\Enums\JenisPembayaran;
use App\Models\Infak;
use App\Models\Pembayaran;
use App\Support\KuitansiData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class KuitansiController extends Controller
{
    /**
     * Tampilkan atau unduh kuitansi PDF untuk pembayaran SPP.
     */
    public function show(Pembayaran $pembayaran, Request $request): Response
    {
        $jenisLabel = JenisPembayaran::tryFrom((string) $pembayaran->jenis)?->label()
            ?? (string) $pembayaran->jenis;

        $data = KuitansiData::dariPembayaran($pembayaran, $jenisLabel);
        $namaFile = 'kuitansi-'.$this->slugNomor($data->noKuitansi).'.pdf';

        return $this->pdf($data, $namaFile, $request);
    }

    /**
     * Tampilkan atau unduh kuitansi PDF untuk infak, memakai template yang sama.
     */
    public function infak(Infak $infak, Request $request): Response
    {
        $data = KuitansiData::dariInfak($infak);
        $namaFile = 'kuitansi-infak-'.$this->slugNomor($data->noKuitansi).'.pdf';

        return $this->pdf($data, $namaFile, $request);
    }

    private function pdf(KuitansiData $data, string $namaFile, Request $request): Response
    {
        $pdf = Pdf::loadView('kuitansi.pdf', ['kuitansi' => $data])
            ->setPaper('a4', 'portrait');

        return $request->boolean('download')
            ? $pdf->download($namaFile)
            : $pdf->stream($namaFile);
    }

    private function slugNomor(string $noKuitansi): string
    {
        return Str::lower(str_replace('/', '-', $noKuitansi));
    }
}
