<?php

return [
    /*
     * Pemetaan modul untuk sidebar kiri.
     * Route yang sama sengaja hanya dimiliki satu modul agar highlight-nya tidak ambigu.
     * Seluruh navigasi ditaruh di sidebar; tidak ada bar horizontal di atas.
     */
    'modul' => [
        'santri' => [
            'label' => 'Data Santri',
            'rute' => [
                'dashboard.santri',
                'santri.*',
                'spp.*',
                'infak.*',
                'monitoring.keaktifan',
                'absensi.*',
                'laporan.tunggakan*',
                'rekap.otomatis*',
                'pelanggaran.*',
            ],
        ],
        'guru' => [
            'label' => 'Data Guru',
            'rute' => [
                'dashboard.guru',
                'guru.*',
                'setoran-hafalan.*',
            ],
        ],
        'pengampu' => [
            'label' => 'Data Pengampu',
            'rute' => [
                'dashboard.pengampu',
                'pengampu.*',
            ],
        ],
        'wali' => [
            'label' => 'Data Wali',
            'rute' => [
                'dashboard.wali',
                'wali.*',
            ],
        ],
    ],
];
