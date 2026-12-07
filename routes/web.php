<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardModulController;
use App\Http\Controllers\InfakController;
use App\Http\Controllers\KuitansiController;
use App\Http\Controllers\LaporanTunggakanController;
use App\Http\Controllers\MonitoringKeaktifanController;
use App\Http\Controllers\PelanggaranController;
use App\Http\Controllers\PembayaranSppController;
use App\Http\Controllers\PortalWaliController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekapOtomatisController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\SantriGuruController;
use App\Http\Controllers\SetoranHafalanController;
use App\Http\Controllers\StafController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/santri', [DashboardModulController::class, 'santri'])
        ->middleware('role:admin')->name('dashboard.santri');
    Route::get('/dashboard/guru', [DashboardModulController::class, 'guru'])
        ->middleware('role:admin|guru')->name('dashboard.guru');
    Route::get('/dashboard/pengampu', [DashboardModulController::class, 'pengampu'])
        ->middleware('role:admin|pengampu')->name('dashboard.pengampu');
    Route::get('/dashboard/wali', [DashboardModulController::class, 'wali'])
        ->middleware('role:admin|wali_santri')->name('dashboard.wali');

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])
        ->middleware('role:guru')
        ->name('absensi.store');
    Route::post('/absensi/batch', [AbsensiController::class, 'batchStore'])
        ->middleware('role:guru')
        ->name('absensi.batch');

    Route::middleware('role:admin')->group(function () {
        Route::resource('santri', SantriController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        $halamanStaf = [
            'guru' => 'guru',
            'pengampu' => 'pengampu',
            'wali' => 'wali_santri',
        ];

        foreach ($halamanStaf as $slug => $peran) {
            Route::get('/'.$slug, [StafController::class, 'index'])
                ->defaults('peran', $peran)->name($slug.'.index');
            Route::get('/'.$slug.'/create', [StafController::class, 'create'])
                ->defaults('peran', $peran)->name($slug.'.create');
            Route::post('/'.$slug, [StafController::class, 'store'])
                ->defaults('peran', $peran)->name($slug.'.store');
            Route::get('/'.$slug.'/{staf}/edit', [StafController::class, 'edit'])
                ->defaults('peran', $peran)->name($slug.'.edit');
            Route::put('/'.$slug.'/{staf}', [StafController::class, 'update'])
                ->defaults('peran', $peran)->name($slug.'.update');
            Route::delete('/'.$slug.'/{staf}', [StafController::class, 'destroy'])
                ->defaults('peran', $peran)->name($slug.'.destroy');
        }

        Route::get('/spp/cari', [PembayaranSppController::class, 'index'])->name('spp.cari');
        Route::get('/spp/{santri}', [PembayaranSppController::class, 'show'])->name('spp.show');
        Route::post('/spp/{dataSpp}/pembayaran', [PembayaranSppController::class, 'store'])
            ->name('spp.pembayaran');

        Route::get('/pembayaran/{pembayaran}/kuitansi', [KuitansiController::class, 'show'])
            ->name('pembayaran.kuitansi');

        Route::get('/infak', [InfakController::class, 'index'])->name('infak.index');
        Route::post('/infak', [InfakController::class, 'store'])->name('infak.store');
        Route::get('/infak/{infak}/kuitansi', [KuitansiController::class, 'infak'])
            ->name('infak.kuitansi');

        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
    });

    Route::middleware('role:admin|pengampu')->group(function () {
        Route::get('/laporan/tunggakan', [LaporanTunggakanController::class, 'index'])
            ->name('laporan.tunggakan');
        Route::get('/laporan/tunggakan/export', [LaporanTunggakanController::class, 'export'])
            ->name('laporan.tunggakan.export');

        Route::get('/monitoring/keaktifan', [MonitoringKeaktifanController::class, 'index'])
            ->name('monitoring.keaktifan');

        Route::get('/rekap/otomatis', [RekapOtomatisController::class, 'index'])
            ->name('rekap.otomatis');
        Route::get('/rekap/otomatis/export', [RekapOtomatisController::class, 'export'])
            ->name('rekap.otomatis.export');
        Route::get('/rekap/otomatis/pdf', [RekapOtomatisController::class, 'pdf'])
            ->name('rekap.otomatis.pdf');
    });

    Route::get('/portal-wali', [PortalWaliController::class, 'index'])
        ->middleware('role:wali_santri')
        ->name('portal-wali.index');

    Route::get('/pelanggaran', [PelanggaranController::class, 'index'])
        ->middleware('role:admin|pengampu|wali_santri')
        ->name('pelanggaran.index');

    Route::middleware('role:pengampu')->group(function () {
        Route::get('/pelanggaran/create', [PelanggaranController::class, 'create'])
            ->name('pelanggaran.create');
        Route::post('/pelanggaran', [PelanggaranController::class, 'store'])
            ->name('pelanggaran.store');
        Route::get('/pelanggaran/{pelanggaran}/edit', [PelanggaranController::class, 'edit'])
            ->name('pelanggaran.edit');
        Route::put('/pelanggaran/{pelanggaran}', [PelanggaranController::class, 'update'])
            ->name('pelanggaran.update');
        Route::delete('/pelanggaran/{pelanggaran}', [PelanggaranController::class, 'destroy'])
            ->name('pelanggaran.destroy');
    });

    Route::middleware('role:guru')->group(function () {
        Route::get('/guru/santri', [SantriGuruController::class, 'index'])
            ->name('guru.santri');
        Route::get('/setoran-hafalan', [SetoranHafalanController::class, 'index'])
            ->name('setoran-hafalan.index');
        Route::get('/setoran-hafalan/create', [SetoranHafalanController::class, 'create'])
            ->name('setoran-hafalan.create');
        Route::post('/setoran-hafalan', [SetoranHafalanController::class, 'store'])
            ->name('setoran-hafalan.store');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
