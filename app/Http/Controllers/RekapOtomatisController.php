<?php

namespace App\Http\Controllers;

use App\Exports\RekapOtomatisExport;
use App\Models\Kelas;
use App\Services\RekapOtomatis;
use App\Services\RingkasanKeuangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RekapOtomatisController extends Controller
{
    public function __construct(
        private readonly RekapOtomatis $rekap,
        private readonly RingkasanKeuangan $keuangan,
    ) {}

    public function index(Request $request): View
    {
        $filter = $this->validasi($request);
        $data = $this->rekap->data($filter);
        $ringkasan = $this->rekap->ringkasan($data);

        $perHalaman = 15;
        $halaman = max(1, $request->integer('page') ?: 1);
        $halamanData = new Paginator(
            $data->forPage($halaman, $perHalaman),
            $data->count(),
            $perHalaman,
            $halaman
        );

        return view('rekap.otomatis', [
            'data' => $halamanData->withQueryString(),
            'ringkasan' => $ringkasan,
            'laporan' => $this->keuangan->laporan($filter['bulan']),
            'filter' => $filter,
            'kelas' => Kelas::orderBy('nama_kelas')->get(['id', 'nama_kelas']),
            'bulanOptions' => $this->rekap->bulanOptions(),
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $filter = $this->validasi($request);

        return Excel::download(
            new RekapOtomatisExport($this->rekap->data($filter)),
            'rekap-otomatis-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    public function pdf(Request $request): Response
    {
        $filter = $this->validasi($request);
        $data = $this->rekap->data($filter);

        return Pdf::loadView('rekap.pdf', [
            'data' => $data,
            'ringkasan' => $this->rekap->ringkasan($data),
            'laporan' => $this->keuangan->laporan($filter['bulan']),
            'filter' => $filter,
        ])
            ->setPaper('a4', 'landscape')
            ->stream('laporan-rekap-'.now()->format('Y-m-d').'.pdf');
    }

    /**
     * @return array{q: string|null, kelas_id: int|null, bulan: string|null}
     */
    private function validasi(Request $request): array
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        return [
            'q' => $validated['q'] ?? null,
            'kelas_id' => isset($validated['kelas_id']) ? (int) $validated['kelas_id'] : null,
            'bulan' => $validated['bulan'] ?? null,
        ];
    }
}
