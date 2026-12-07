<?php

namespace App\Http\Controllers;

use App\Enums\JenisPembayaran;
use App\Enums\StatusPembayaran;
use App\Http\Requests\PembayaranSppRequest;
use App\Models\DataSPP;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Services\RingkasanKeuangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PembayaranSppController extends Controller
{
    public function index(Request $request, RingkasanKeuangan $ringkasan): View
    {
        $modeKuitansi = $request->boolean('kuitansi');

        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'status' => ['nullable', Rule::enum(StatusPembayaran::class)],
            'jenis' => ['nullable', Rule::in(['spp', 'infaq'])],
        ]);

        $bulan = $filter['bulan'] ?? now()->format('Y-m');
        $kelasId = isset($filter['kelas_id']) ? (int) $filter['kelas_id'] : null;
        $filter['bulan'] = $bulan;

        $data = [
            'keyword' => $filter['q'] ?? '',
            'filter' => $filter,
            'kelas' => Kelas::orderBy('nama_kelas')->get(['id', 'nama_kelas']),
            'statusOptions' => StatusPembayaran::cases(),
            'modeKuitansi' => $modeKuitansi,
        ];

        if ($modeKuitansi) {
            $daftar = $ringkasan->daftarKuitansi($filter);
            $perHalaman = 15;
            $halaman = max(1, $request->integer('page') ?: 1);

            $data['kuitansi'] = $ringkasan
                ->halamanKuitansi($daftar, $halaman, $perHalaman)
                ->withQueryString();
            $data['ringkasan'] = $ringkasan->ringkasKuitansi($daftar, $bulan);

            return view('spp.cari', $data);
        }

        $data['santri'] = Santri::daftar()
            ->with(['dataSpp' => fn ($query) => $query->where('bulan_tagihan', $bulan)])
            ->cari($filter['q'] ?? null)
            ->when($kelasId !== null, fn ($query) => $query->where('kelas_id', $kelasId))
            ->whereHas('dataSpp', function ($query) use ($bulan, $filter) {
                $query->where('bulan_tagihan', $bulan);

                if (($filter['status'] ?? null) !== null) {
                    $query->where('status', $filter['status']);
                }
            })
            ->paginate(10)
            ->withQueryString();
        $data['ringkasan'] = $ringkasan->spp($bulan, $kelasId);

        return view('spp.cari', $data);
    }

    public function show(Santri $santri): View
    {
        $tagihan = $santri->dataSpp()->orderByDesc('bulan_tagihan')->get();
        $riwayat = Pembayaran::with('dataSpp')
            ->whereIn('data_spp_id', $tagihan->pluck('id'))
            ->latest('tanggal_bayar')
            ->get();

        return view('spp.show', [
            'santri' => $santri,
            'tagihan' => $tagihan,
            'riwayat' => $riwayat,
            'jenis' => JenisPembayaran::cases(),
        ]);
    }

    public function store(PembayaranSppRequest $request, DataSPP $dataSpp): RedirectResponse
    {
        $validated = $request->validated();

        $pembayaran = Pembayaran::catat(
            $dataSpp,
            (int) $validated['nominal_bayar'],
            $validated['tanggal_bayar'],
            $validated['jenis'],
            $request->user()
        );

        return redirect()->route('spp.show', $dataSpp->santri_id)
            ->with('success', 'Pembayaran SPP berhasil disimpan. No. kuitansi: '.$pembayaran->no_kuitansi.'.');
    }
}
