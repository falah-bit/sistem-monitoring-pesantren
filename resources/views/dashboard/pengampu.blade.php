<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pengampu') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Pantau kedisiplinan, keaktifan, dan capaian seluruh santri binaan.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-8 lg:px-10 space-y-6">

            <!-- Banner Sambutan & Tanggal (Sesuai Gaya Kotak-Kotak) -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-2">
                        <span>Assalamu’alaikum, Ust. {{ auth()->user()->nama }}</span>
                        <span class="text-2xl" role="img" aria-label="wave">👋</span>
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ __('Selamat datang di Sistem Manajemen Monitoring Pondok Pesantren Hamalatul Quran') }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-3 rounded-xl bg-emerald-50/70 border border-emerald-100 px-4 py-2.5 shadow-sm">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-white shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-bold text-gray-900">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                            <p class="text-[11px] text-gray-500 font-medium">Asrama Dauroh Takhtim</p>
                        </div>
                    </div>

                    @role('admin')
                        <a href="{{ route('pengampu.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ __('Kelola Data Pengampu') }}
                        </a>
                    @endrole
                </div>
            </div>

            <!-- 4 Kartu Metrik KPI (Kotak-Kotak Sesuai Role Guru) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- 1. Jumlah Santri -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Jumlah Santri') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['jumlahSantri'] ?? 0 }}</p>
                    </div>
                </div>

                <!-- 2. Total Setoran Hafalan -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Total Setoran Hafalan') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['totalSetoranHafalan'] ?? 0 }}</p>
                    </div>
                </div>

                <!-- 3. Catatan Pelanggaran -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#fff1f2] text-rose-600">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Catatan Pelanggaran') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['totalPelanggaran'] ?? 0 }}</p>
                    </div>
                </div>

                <!-- 4. Jumlah Pengampu -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#f0fdf4] text-emerald-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Jumlah Pengampu') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['jumlahPengampu'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Konten Utama: 2 Kolom (Sesuai Gaya Mockup Guru) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Kolom Kiri: Pelanggaran Terbaru (2 kolom) -->
                <div class="min-w-0 lg:col-span-2 space-y-6">
                    <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 bg-emerald-900 px-4 sm:px-6 py-4 text-white">
                            <div class="flex items-center gap-2.5">
                                <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <div>
                                    <h4 class="text-sm font-bold tracking-wide">{{ __('Catatan Pelanggaran Santri Terbaru') }}</h4>
                                    <span class="text-[11px] text-emerald-300">{{ __('Monitoring Kedisiplinan Asrama') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('pelanggaran.index') }}" class="text-xs font-medium text-emerald-200 hover:text-white transition">
                                {{ __('Lihat Semua &rarr;') }}
                            </a>
                        </div>

                        <div class="p-6">
                            @if (!empty($data['pelanggaranTerbaru']) && count($data['pelanggaranTerbaru']) > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-xs">
                                        <thead>
                                            <tr class="border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                                <th class="pb-3">{{ __('Tanggal') }}</th>
                                                <th class="pb-3">{{ __('Santri') }}</th>
                                                <th class="pb-3">{{ __('Kelas') }}</th>
                                                <th class="pb-3">{{ __('Kategori') }}</th>
                                                <th class="pb-3 text-right">{{ __('Status') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            @foreach ($data['pelanggaranTerbaru'] as $p)
                                                <tr class="hover:bg-gray-50/60 transition">
                                                    <td class="py-3 text-gray-500 font-medium whitespace-nowrap">{{ $p->tanggal }}</td>
                                                    <td class="py-3 font-semibold text-gray-800">{{ $p->santri->nama_lengkap ?? '-' }}</td>
                                                    <td class="py-3 text-gray-600">{{ $p->santri->kelas->nama_kelas ?? '-' }}</td>
                                                    <td class="py-3 text-gray-700">{{ $p->kategori }}</td>
                                                    <td class="py-3 text-right">
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                            {{ $p->status }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="py-8 text-center text-xs text-gray-400">
                                    <svg class="h-10 w-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p>{{ __('Tidak ada catatan pelanggaran santri baru. Kedisiplinan terjaga dengan baik.') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Aksi Cepat & Informasi (1 kolom) -->
                <div class="space-y-6">

                    <!-- Aksi Cepat -->
                    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
                        <div class="flex items-center gap-2 border-b border-gray-100 pb-3 mb-4">
                            <svg class="h-4 w-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800">{{ __('Aksi Cepat') }}</h4>
                        </div>
                        <div class="space-y-2">
                            <a href="{{ route('pelanggaran.create') }}"
                               class="flex items-center justify-between rounded-xl bg-emerald-50/60 border border-emerald-100/80 p-3 hover:bg-emerald-100/70 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-800 text-white shadow-sm">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-emerald-950 group-hover:text-emerald-900">{{ __('Catat Pelanggaran') }}</span>
                                </div>
                                <svg class="h-4 w-4 text-emerald-600 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>

                            <a href="{{ route('monitoring.keaktifan') }}"
                               class="flex items-center justify-between rounded-xl bg-gray-50 border border-gray-100 p-3 hover:bg-emerald-50/60 hover:border-emerald-100 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-200 group-hover:bg-emerald-800 group-hover:text-white text-gray-600 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-gray-700 group-hover:text-emerald-950">{{ __('Monitoring Keaktifan') }}</span>
                                </div>
                                <svg class="h-4 w-4 text-gray-400 group-hover:text-emerald-600 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>

                            <a href="{{ route('rekap.otomatis') }}"
                               class="flex items-center justify-between rounded-xl bg-gray-50 border border-gray-100 p-3 hover:bg-emerald-50/60 hover:border-emerald-100 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-200 group-hover:bg-emerald-800 group-hover:text-white text-gray-600 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-gray-700 group-hover:text-emerald-950">{{ __('Rekap Otomatis') }}</span>
                                </div>
                                <svg class="h-4 w-4 text-gray-400 group-hover:text-emerald-600 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>

                            <a href="{{ route('laporan.tunggakan') }}"
                               class="flex items-center justify-between rounded-xl bg-gray-50 border border-gray-100 p-3 hover:bg-emerald-50/60 hover:border-emerald-100 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-200 group-hover:bg-emerald-800 group-hover:text-white text-gray-600 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-gray-700 group-hover:text-emerald-950">{{ __('Laporan Tunggakan') }}</span>
                                </div>
                                <svg class="h-4 w-4 text-gray-400 group-hover:text-emerald-600 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Informasi Pengampu -->
                    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
                        <div class="flex items-center gap-2 border-b border-gray-100 pb-3 mb-4">
                            <svg class="h-4 w-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800">{{ __('Tugas Pengampu') }}</h4>
                        </div>
                        <ul class="space-y-2 text-xs text-gray-600">
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-600 font-bold">•</span>
                                <span>{{ __('Memantau keaktifan harian santri di asrama.') }}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-600 font-bold">•</span>
                                <span>{{ __('Mencatat kedisiplinan dan pembinaan santri.') }}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-600 font-bold">•</span>
                                <span>{{ __('Meninjau rekapitulasi capaian berkala.') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
