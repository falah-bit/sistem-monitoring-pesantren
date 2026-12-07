<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Exports\LaporanTunggakanExport;
use App\Models\DataSPP;
use App\Models\Kelas;
use App\Services\RingkasanKeuangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanTunggakanController extends Controller
{
    public function index(Request $request, RingkasanKeuangan $ringkasanKeuangan): View
    {
        $filter = $this->validasi($request);
        $query = DataSPP::laporanTunggakan($filter);

        $tagihan = (clone $query)
            ->orderByDesc('bulan_tagihan')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('laporan.tunggakan', [
            'tagihan' => $tagihan,
            'ringkasan' => $ringkasanKeuangan->tunggakan($filter),
            'filter' => $filter,
            'kelas' => Kelas::orderBy('nama_kelas')->get(['id', 'nama_kelas']),
            'statusOptions' => [
                StatusPembayaran::BelumBayar,
                StatusPembayaran::Cicilan,
            ],
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $filter = $this->validasi($request);

        return Excel::download(
            new LaporanTunggakanExport($filter),
            'laporan-tunggakan-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    /**
     * @return array{q: string|null, bulan: string|null, kelas_id: int|null, status: string|null}
     */
    private function validasi(Request $request): array
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'status' => ['nullable', Rule::in([
                StatusPembayaran::BelumBayar->value,
                StatusPembayaran::Cicilan->value,
            ])],
        ]);

        return [
            'q' => $validated['q'] ?? null,
            'bulan' => $validated['bulan'] ?? null,
            'kelas_id' => isset($validated['kelas_id']) ? (int) $validated['kelas_id'] : null,
            'status' => $validated['status'] ?? null,
        ];
    }
}
