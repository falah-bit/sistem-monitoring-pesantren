<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Guru') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Pantau perkembangan tahfidz dan absensi santri bimbingan Anda.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-8 lg:px-10 space-y-6">

            <!-- Banner Sambutan & Tanggal (Sesuai Tampilan Admin) -->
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
                        <a href="{{ route('guru.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ __('Kelola Data Guru') }}
                        </a>
                    @endrole
                </div>
            </div>

            <!-- 4 Kartu Metrik KPI (Sesuai Mockup) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- 1. Total Santri -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Total Santri') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['totalSantri'] ?? 0 }}</p>
                    </div>
                </div>

                <!-- 2. Setoran Hari Ini -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Setoran Hari Ini') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['setoranHariIni'] ?? 0 }}</p>
                    </div>
                </div>

                <!-- 3. Absensi Hari Ini -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#f0fdf4] text-emerald-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Absensi Hari Ini') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['absensiHariIniFormatted'] ?? '0 / 0' }}</p>
                    </div>
                </div>

                <!-- 4. Belum Setor -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#fffbeb] text-amber-600">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Belum Setor') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['belumSetorCount'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Konten Utama: 2 Kolom (Sesuai Mockup) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Kolom Kiri: Jadwal Mengajar & Setoran Hafalan Terbaru (2 kolom) -->
                <div class="min-w-0 lg:col-span-2 space-y-6">

                    <!-- Jadwal Mengajar Hari Ini / Kelas Diampu -->
                    <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 bg-emerald-900 px-4 sm:px-6 py-4 text-white">
                            <div class="flex items-center gap-2.5">
                                <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <div>
                                    <h4 class="text-sm font-bold tracking-wide">{{ __('Jadwal Mengajar Hari Ini') }}</h4>
                                    <span class="text-[11px] text-emerald-300">{{ __('Kelas Diampu') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-emerald-200">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>{{ now()->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>

                        <div class="p-6">
                            @if (!empty($data['jadwalMengajar']) && count($data['jadwalMengajar']) > 0)
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    @foreach ($data['jadwalMengajar'] as $jadwal)
                                        <div class="rounded-xl border-l-4 border-emerald-600 bg-emerald-50/40 p-4 border border-emerald-100 hover:bg-emerald-50/70 transition">
                                            <div class="flex items-center gap-1.5 text-xs font-semibold text-emerald-800">
                                                <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>{{ $jadwal['jam'] }}</span>
                                            </div>
                                            <h5 class="text-base font-bold text-gray-900 mt-2">{{ $jadwal['nama_kelas'] }}</h5>
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $jadwal['keterangan'] }} ({{ $jadwal['santri_count'] }} santri)</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500 text-sm">
                                    {{ __('Belum ada jadwal mengajar atau kelas yang diampu saat ini.') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Setoran Hafalan Terbaru -->
                    <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                        <div class="flex items-center justify-between bg-emerald-900 px-6 py-4 text-white">
                            <div class="flex items-center gap-2.5">
                                <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <h4 class="text-sm font-bold tracking-wide">{{ __('Setoran Hafalan Terbaru') }}</h4>
                            </div>
                            <a href="{{ route('setoran-hafalan.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-200 hover:text-white transition">
                                <span>{{ __('Lihat Semua') }}</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                        <th class="px-5 py-3.5">{{ __('Nama Santri') }}</th>
                                        <th class="px-4 py-3.5">{{ __('Kelas') }}</th>
                                        <th class="px-4 py-3.5">{{ __('Surah & Ayat') }}</th>
                                        <th class="px-4 py-3.5">{{ __('Jumlah') }}</th>
                                        <th class="px-4 py-3.5 text-center">{{ __('Jenis') }}</th>
                                        <th class="px-4 py-3.5 text-right">{{ __('Tanggal') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs">
                                    @forelse ($data['setoranTerbaru'] as $setoran)
                                        <tr class="hover:bg-emerald-50/30 transition">
                                            <td class="px-5 py-3 font-medium text-gray-900">
                                                <div class="flex items-center gap-3">
                                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                                                        {{ strtoupper(substr($setoran->santri?->nama_lengkap ?? 'S', 0, 2)) }}
                                                    </div>
                                                    <div>
                                                        <span class="font-bold text-gray-900">{{ $setoran->santri?->nama_lengkap ?? '-' }}</span>
                                                        <span class="block text-[11px] text-gray-400 font-mono">{{ $setoran->santri?->nis ?? '' }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-gray-600 font-medium">
                                                {{ $setoran->santri?->kelas?->nama_kelas ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-800 font-medium">
                                                {{ $setoran->surah }} : {{ $setoran->ayat_mulai }}–{{ $setoran->ayat_selesai }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                {{ max(1, abs($setoran->ayat_selesai - $setoran->ayat_mulai) + 1) }} {{ __('Ayat') }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="inline-flex items-center rounded bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800 border border-emerald-200">
                                                    {{ $setoran->jenis }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-right text-gray-500 font-medium">
                                                {{ $setoran->tanggal?->translatedFormat('d M Y') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                                {{ __('Belum ada data setoran hafalan terbaru.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Perlu Perhatian & Aksi Cepat (1 kolom) -->
                <div class="space-y-6">

                    <!-- Kartu Perlu Perhatian (Sesuai Mockup) -->
                    <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                        <div class="flex items-center gap-2.5 bg-emerald-900 px-6 py-4 text-white">
                            <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <h4 class="text-sm font-bold tracking-wide">{{ __('Perlu Perhatian') }}</h4>
                        </div>

                        <div class="p-4 divide-y divide-gray-100">
                            @forelse ($data['perluPerhatian'] as $item)
                                <div class="flex items-center justify-between py-3.5 first:pt-1 last:pb-1">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-800 font-bold text-xs border border-emerald-100">
                                            {{ strtoupper(substr($item['santri']->nama_lengkap ?? 'S', 0, 2)) }}
                                        </div>
                                        <div>
                                            <h5 class="text-xs font-bold text-gray-900">{{ $item['santri']->nama_lengkap ?? '-' }}</h5>
                                            <p class="text-[11px] text-gray-500 mt-0.5">
                                                <span class="{{ $item['level'] === 'danger' ? 'text-rose-600 font-semibold' : 'text-amber-600 font-semibold' }}">
                                                    {{ $item['alasan'] }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        @if ($item['badge'] === 'Penting')
                                            <span class="inline-flex items-center rounded-lg bg-rose-50 px-2.5 py-1 text-[10px] font-bold text-rose-700 border border-rose-100">
                                                {{ __('Penting') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-lg bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700 border border-amber-100">
                                                {{ __('Perlu Cek') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6 text-xs text-gray-400">
                                    {{ __('Semua santri bimbingan terpantau aktif dan disiplin.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Kartu Aksi Cepat (Sesuai Mockup) -->
                    <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                        <div class="flex items-center gap-2.5 bg-emerald-900 px-6 py-4 text-white">
                            <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <h4 class="text-sm font-bold tracking-wide">{{ __('Aksi Cepat') }}</h4>
                        </div>

                        <div class="p-5 space-y-3">
                            <!-- Tombol Input Setoran -->
                            <a href="{{ route('setoran-hafalan.create') }}"
                               class="group flex items-center gap-4 rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 hover:bg-emerald-100/70 hover:border-emerald-300 transition">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm shadow-emerald-700/20 group-hover:scale-105 transition">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div>
                                    <h5 class="text-sm font-bold text-gray-900 group-hover:text-emerald-950">{{ __('Input Setoran') }}</h5>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('Setor hafalan santri') }}</p>
                                </div>
                            </a>

                            <!-- Tombol Input Absensi -->
                            <a href="{{ route('absensi.index') }}"
                               class="group flex items-center gap-4 rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 hover:bg-emerald-100/70 hover:border-emerald-300 transition">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm shadow-emerald-700/20 group-hover:scale-105 transition">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h5 class="text-sm font-bold text-gray-900 group-hover:text-emerald-950">{{ __('Input Absensi') }}</h5>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('Catat kehadiran santri') }}</p>
                                </div>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>