<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
        <p class="mt-0.5 sm:mt-1 text-xs sm:text-sm text-gray-500">
            {{ __('Ringkasan dan analisis data administrasi pondok.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-8 lg:px-10 space-y-6">

            <!-- Banner Sambutan & Tanggal (Sesuai docs/ui-ux/admin/dashboard_admin.jpeg) -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-2">
                        <span>{{ __('Assalamu\'alaikum, :nama', ['nama' => auth()->user()->nama]) }}</span>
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
                </div>
            </div>

            <!-- 4 Metrics Cards -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Santri -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Total Santri') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $data['totalSantri'] }}</span>
                                <span class="inline-flex items-center text-xs font-semibold text-emerald-600">
                                    ↑ +2%
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Seluruh santri terdaftar') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Setoran Hafalan Hari Ini -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Setoran Hafalan Hari Ini') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $data['setoranHariIni'] }}</span>
                                <span class="inline-flex items-center text-xs font-semibold text-emerald-600">
                                    ↑ +5%
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Total setoran diinput hari ini') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pembayaran SPP -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Pembayaran SPP') }}</p>
                            <div class="mt-1 flex items-baseline gap-1.5">
                                <span class="text-lg font-bold text-gray-900">Rp {{ number_format($data['pembayaranBulanIni'], 0, ',', '.') }}</span>
                                <span class="inline-flex items-center text-xs font-semibold text-emerald-600">
                                    ↑ +3%
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Bulan ini') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Santri Bermasalah -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-500">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Santri Bermasalah') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $data['santriNonaktif'] }}</span>
                                <span class="inline-flex items-center text-xs font-semibold text-emerald-600">
                                    ↓ -1%
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Status nonaktif') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Konten Utama: Grafik & Aktivitas -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Kolom Kiri: Statistik Hafalan Santri (Chart Visual) -->
                <div class="min-w-0 rounded-xl border border-gray-100 bg-white shadow-sm lg:col-span-2 flex flex-col justify-between overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4 border-b border-gray-100 px-4 sm:px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">{{ __('Statistik Hafalan Santri') }}</h3>
                                <p class="text-xs text-gray-500">{{ __('Perbandingan hafalan santri terkini') }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                            <div class="flex items-center gap-3 text-xs">
                                <span class="inline-flex items-center gap-1.5 font-medium text-gray-600">
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Target
                                </span>
                                <span class="inline-flex items-center gap-1.5 font-medium text-gray-600">
                                    <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span> Realisasi
                                </span>
                            </div>
                            <span class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-600">
                                6 Bulan
                            </span>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6">
                        @php
                            $maksHafalan = max(1, ...array_column($data['hafalanBulanan'], 'jumlah'));
                        @endphp
                        <div class="relative pt-6">
                            <!-- Background chart grid lines -->
                            <div class="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-40">
                                <div class="border-b border-gray-100 w-full h-0"></div>
                                <div class="border-b border-gray-100 w-full h-0"></div>
                                <div class="border-b border-gray-100 w-full h-0"></div>
                                <div class="border-b border-gray-200 w-full h-0"></div>
                            </div>

                            <div class="relative flex h-52 items-end justify-between gap-2 sm:gap-4 px-1 sm:px-2">
                                @foreach ($data['hafalanBulanan'] as $bulan)
                                    @php
                                        $tinggiRealisasi = (int) round(($bulan['jumlah'] / $maksHafalan) * 100);
                                        $tinggiTarget = min(100, max(20, (int) round($tinggiRealisasi * 1.15) + 10));
                                    @endphp
                                    <div class="flex flex-1 flex-col items-center gap-2 group">
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-xs font-bold text-sky-600">{{ $bulan['jumlah'] }}</span>
                                        </div>
                                        <div class="relative flex h-36 w-full max-w-[48px] items-end justify-center rounded-xl bg-gray-50 p-1 group-hover:bg-emerald-50/50 transition">
                                            <!-- Target Bar (Background indicator) -->
                                            <div class="absolute w-2.5 rounded-t-full bg-emerald-200/70"
                                                 style="height: {{ $tinggiTarget }}%"></div>
                                            <!-- Realisasi Bar (Primary indicator) -->
                                            <div class="relative w-3.5 rounded-t-full bg-gradient-to-t from-sky-500 to-emerald-400 shadow-sm transition-all duration-300"
                                                 style="height: {{ max(10, $tinggiRealisasi) }}%"></div>
                                        </div>
                                        <span class="text-xs font-medium text-gray-500">{{ $bulan['bulan'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Banner Informasi Penting / Pengumuman (Mirip Mockup) -->
                    <div class="border-t border-gray-100 bg-emerald-50/40 p-4 rounded-b-xl flex items-start gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                        <div class="text-xs text-gray-700">
                            <p class="font-bold text-emerald-900">{{ __('Informasi Penting & Pengumuman') }}</p>
                            <p class="mt-0.5 text-emerald-800">
                                {{ __('Jadwal setoran hafalan dan kegiatan tahsin telah diperbarui. Pantau terus rekap setoran santri di menu Rekap Otomatis.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Aktivitas Terbaru -->
                <div class="min-w-0 rounded-xl border border-gray-100 bg-white shadow-sm flex flex-col justify-between overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-4 sm:px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-900">{{ __('Aktivitas Terbaru') }}</h3>
                        </div>
                        <a href="{{ route('santri.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                            {{ __('Lihat Semua') }} →
                        </a>
                    </div>
                    
                    <div class="divide-y divide-gray-50 px-4 sm:px-6 py-2 flex-1">
                        @forelse ($data['aktivitas'] as $aktivitas)
                            <a href="{{ $aktivitas['url'] }}" class="group flex items-start gap-2.5 sm:gap-3 py-3.5 hover:bg-gray-50/80 -mx-2 sm:-mx-3 px-2 sm:px-3 rounded-lg transition">
                                <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full 
                                    @if(str_contains(strtolower($aktivitas['judul']), 'santri')) bg-emerald-100 text-emerald-600
                                    @elseif(str_contains(strtolower($aktivitas['judul']), 'setoran')) bg-sky-100 text-sky-600
                                    @elseif(str_contains(strtolower($aktivitas['judul']), 'pembayaran')) bg-amber-100 text-amber-600
                                    @else bg-rose-100 text-rose-600 @endif">
                                    @if(str_contains(strtolower($aktivitas['judul']), 'santri'))
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                                    @elseif(str_contains(strtolower($aktivitas['judul']), 'setoran'))
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253" /></svg>
                                    @elseif(str_contains(strtolower($aktivitas['judul']), 'pembayaran'))
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                                    @else
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold text-gray-900 group-hover:text-emerald-700 transition">{{ $aktivitas['judul'] }}</p>
                                    <p class="mt-0.5 text-xs text-gray-500 truncate">{{ $aktivitas['detail'] }}</p>
                                </div>
                                <span class="text-[11px] text-gray-400 whitespace-nowrap">
                                    {{ optional($aktivitas['waktu'])->diffForHumans() }}
                                </span>
                            </a>
                        @empty
                            <p class="py-6 text-center text-xs text-gray-500">{{ __('Belum ada aktivitas terbaru.') }}</p>
                        @endforelse
                    </div>

                    <!-- Footer Ringkasan Keuangan/Status Pembayaran Mini -->
                    <div class="border-t border-gray-100 p-4 bg-gray-50/50 rounded-b-xl flex items-center justify-between">
                        <span class="text-xs font-medium text-gray-600">{{ __('Total Tunggakan') }}</span>
                        <span class="text-sm font-bold text-rose-600">Rp {{ number_format($data['totalTunggakan'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Konten Bawah: Status Pembayaran Donut/Circle Progress & Ringkasan -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Status Pembayaran Donut Chart (SVG) -->
                <div class="min-w-0 rounded-xl border border-gray-100 bg-white p-4 sm:p-6 shadow-sm">
                    <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900">{{ __('Status Pembayaran') }}</h3>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row items-center justify-around gap-4">
                        <!-- SVG Donut Chart -->
                        <div class="relative flex h-32 w-32 items-center justify-center">
                            @php
                                $percent = max(0, min(100, $data['persentaseLunas']));
                                $circumference = 2 * 3.14159 * 42; // r=42 -> circumference ~ 263.89
                                $dashoffset = $circumference - ($circumference * $percent / 100);
                            @endphp
                            <svg class="h-32 w-32 -rotate-90 transform" viewBox="0 0 100 100">
                                <!-- Background Circle -->
                                <circle cx="50" cy="50" r="42" stroke="currentColor" stroke-width="12" class="text-gray-100" fill="transparent" />
                                <!-- Progress Circle -->
                                <circle cx="50" cy="50" r="42" stroke="currentColor" stroke-width="12" class="text-emerald-500 transition-all duration-700 ease-out"
                                        stroke-dasharray="{{ $circumference }}"
                                        stroke-dashoffset="{{ $dashoffset }}"
                                        stroke-linecap="round"
                                        fill="transparent" />
                            </svg>
                            <div class="absolute flex flex-col items-center justify-center text-center">
                                <span class="text-2xl font-extrabold text-gray-900">{{ $percent }}%</span>
                                <span class="text-[10px] text-gray-400 uppercase tracking-wider">Lunas</span>
                            </div>
                        </div>

                        <!-- Legend -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-emerald-500"></span>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Sudah Bayar') }}</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $data['tagihanLunas'] }} {{ __('Santri') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-gray-300"></span>
                                <div>
                                    <p class="text-xs text-gray-500">{{ __('Belum Bayar') }}</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $data['tagihanMenunggak'] }} {{ __('Santri') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Keuangan Detail -->
                <div class="min-w-0 rounded-xl border border-gray-100 bg-white p-4 sm:p-6 shadow-sm lg:col-span-2 flex flex-col justify-between">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-3">
                        <div class="flex items-center gap-2">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-900">{{ __('Ringkasan Keuangan') }}</h3>
                        </div>
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                            Santri Aktif: {{ $data['santriAktif'] }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 my-4">
                        <div class="rounded-xl bg-gray-50/70 p-4 border border-gray-100">
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ __('Penerimaan SPP Bulan Ini') }}</p>
                            <p class="mt-2 text-xl sm:text-2xl font-extrabold text-emerald-700 break-words">Rp {{ number_format($data['pembayaranBulanIni'], 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-gray-500">Tercatat di sistem administrasi pondok</p>
                        </div>
                        <div class="rounded-xl bg-rose-50/50 p-4 border border-rose-100">
                            <p class="text-xs font-medium text-rose-600 uppercase tracking-wide">{{ __('Total Tunggakan SPP') }}</p>
                            <p class="mt-2 text-xl sm:text-2xl font-extrabold text-rose-600 break-words">Rp {{ number_format($data['totalTunggakan'], 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-rose-500">{{ $data['tagihanMenunggak'] }} santri tercatat memiliki tagihan</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500 pt-2 border-t border-gray-100">
                        <span>Pondok Pesantren Hamalatul Quran - Asrama Dauroh Takhtim</span>
                        <a href="{{ route('spp.cari') }}" class="font-medium text-emerald-600 hover:underline">Kelola Pembayaran SPP →</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
