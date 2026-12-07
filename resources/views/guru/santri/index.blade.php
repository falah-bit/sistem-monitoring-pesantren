<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Santri Bimbingan') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Kelola dan pantau santri di kelas yang Anda ampu.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-6 sm:px-8 lg:px-10 space-y-6">

            <!-- Banner Header (Sesuai Mockup) -->
            <div class="relative overflow-hidden rounded-2xl bg-white border border-emerald-100 p-6 sm:p-7 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-white shadow-md shadow-emerald-800/20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-emerald-950">
                            {{ __('Data Santri') }}
                        </h3>
                        <p class="text-sm text-emerald-700/90 mt-0.5">
                            {{ __('Daftar santri yang berada dalam tanggung jawab Anda.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- KPI Cards: Total Santri & Per Kelas (Sesuai Mockup) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Total Santri Card -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Total Santri') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $totalSantri }}</p>
                    </div>
                </div>

                <!-- Card per Kelas yang diampu -->
                @forelse ($kelasDiampu as $kls)
                    <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#f0fdf4] text-emerald-700">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ $kls->nama_kelas }}</p>
                            <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $kls->santri_count }}</p>
                        </div>
                    </div>
                @empty
                    <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm">
                        <p class="text-xs text-gray-400">{{ __('Belum ada kelas yang diampu.') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Filter Bar & Tombol Unduh Data (Sesuai Mockup) -->
            <div class="rounded-2xl bg-white border border-gray-100 p-4 sm:p-5 shadow-sm">
                <form method="GET" action="{{ route('guru.santri') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="flex flex-1 flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <!-- Input Cari Nama atau NIS -->
                        <div class="relative flex-1">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </div>
                            <input type="text" name="q" value="{{ $filter['q'] ?? '' }}"
                                   placeholder="Cari nama atau NIS..."
                                   class="w-full rounded-xl border-gray-200 pl-9 text-xs focus:border-emerald-600 focus:ring-emerald-600" />
                        </div>

                        <!-- Filter Kelas -->
                        <div class="w-full sm:w-44">
                            <select name="kelas_id" onchange="this.form.submit()"
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">Semua Kelas</option>
                                @foreach ($kelasDiampu as $kls)
                                    <option value="{{ $kls->id }}" @selected(($filter['kelas_id'] ?? '') == $kls->id)>
                                        {{ $kls->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Status -->
                        <div class="w-full sm:w-40">
                            <select name="status" onchange="this.form.submit()"
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">Semua Status</option>
                                @foreach ($statuses as $opt)
                                    <option value="{{ $opt->value }}" @selected(($filter['status'] ?? '') === $opt->value)>
                                        {{ $opt->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="px-4 py-2 bg-emerald-800 text-white rounded-xl text-xs font-semibold hover:bg-emerald-900 transition shrink-0">
                            {{ __('Filter') }}
                        </button>

                        @if (!empty($filter['q']) || !empty($filter['kelas_id']) || !empty($filter['status']))
                            <a href="{{ route('guru.santri') }}" class="px-3 py-2 text-xs text-gray-500 hover:text-gray-800 underline shrink-0">
                                {{ __('Reset') }}
                            </a>
                        @endif
                    </div>

                    <!-- Tombol Unduh Data -->
                    <div class="shrink-0">
                        <a href="{{ route('guru.santri', array_merge(request()->query(), ['export' => 1])) }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-900 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>{{ __('Unduh Data') }}</span>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Konten Grid: Tabel Santri (Kiri) & Panel Aksi + Informasi (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

                <!-- Kolom Kiri: Tabel Daftar Santri (3 Kolom) -->
                <div class="lg:col-span-3 space-y-4">
                    <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                        <!-- Table Header -->
                        <div class="flex items-center justify-between bg-emerald-900 px-6 py-4 text-white">
                            <div class="flex items-center gap-2.5">
                                <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                                <h4 class="text-sm font-bold tracking-wide">{{ __('Daftar Santri') }}</h4>
                            </div>
                            <span class="text-xs text-emerald-200">
                                Menampilkan {{ $santri->firstItem() ?? 0 }} – {{ $santri->lastItem() ?? 0 }} dari {{ $santri->total() }} santri
                            </span>
                        </div>

                        <!-- Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                        <th class="px-4 py-3.5 text-center w-12">{{ __('No') }}</th>
                                        <th class="px-4 py-3.5">{{ __('NIS') }}</th>
                                        <th class="px-4 py-3.5">{{ __('Nama Santri') }}</th>
                                        <th class="px-4 py-3.5">{{ __('Kelas') }}</th>
                                        <th class="px-4 py-3.5">{{ __('Setoran Terakhir') }}</th>
                                        <th class="px-4 py-3.5 text-center">{{ __('Kehadiran') }}</th>
                                        <th class="px-4 py-3.5 text-center">{{ __('Status') }}</th>
                                        <th class="px-4 py-3.5 text-center">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs">
                                    @forelse ($santri as $idx => $item)
                                        @php
                                            $lastSetoran = $item->setoranHafalan->first();
                                        @endphp
                                        <tr class="hover:bg-emerald-50/20 transition">
                                            <td class="px-4 py-3.5 text-center text-gray-400 font-medium">
                                                {{ $santri->firstItem() + $idx }}
                                            </td>
                                            <td class="px-4 py-3.5 font-mono font-medium text-gray-700">
                                                {{ $item->nis }}
                                            </td>
                                            <td class="px-4 py-3.5">
                                                <div class="flex items-center gap-3">
                                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                                                        {{ strtoupper(substr($item->nama_lengkap, 0, 2)) }}
                                                    </div>
                                                    <span class="font-bold text-gray-900">{{ $item->nama_lengkap }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3.5 font-medium text-gray-600">
                                                {{ $item->kelas?->nama_kelas ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3.5 text-gray-600">
                                                @if ($lastSetoran)
                                                    <div class="flex items-center gap-1.5">
                                                        <svg class="h-3.5 w-3.5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                        <span>{{ $lastSetoran->tanggal?->translatedFormat('d M Y') }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-gray-400 italic">{{ __('Belum setor') }}</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-center">
                                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs font-bold {{ $item->persentase_kehadiran >= 85 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                    {{ $item->persentase_kehadiran }}%
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5 text-center">
                                                @if ($item->status instanceof \App\Enums\StatusSantri ? $item->status->value === 'AKTIF' : $item->status === 'AKTIF')
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 border border-emerald-200">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                        {{ __('Aktif') }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-semibold text-gray-600">
                                                        {{ $item->status instanceof \App\Enums\StatusSantri ? $item->status->label() : $item->status }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <!-- Tombol Input Setoran Cepat -->
                                                    <a href="{{ route('setoran-hafalan.create', ['santri_id' => $item->id]) }}"
                                                       title="{{ __('Input Setoran Hafalan') }}"
                                                       class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-700 hover:text-white transition">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                        </svg>
                                                    </a>
                                                    <!-- Tombol Catat Absensi -->
                                                    <a href="{{ route('absensi.index', ['santri_id' => $item->id]) }}"
                                                       title="{{ __('Catat Absensi') }}"
                                                       class="flex h-7 w-7 items-center justify-center rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-700 hover:text-white transition">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="px-6 py-8 text-center text-gray-400">
                                                {{ __('Tidak ada data santri yang cocok dengan filter.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($santri->hasPages())
                            <div class="border-t border-gray-100 p-4">
                                {{ $santri->links() }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Kolom Kanan: Aksi Cepat & Informasi (1 Kolom) -->
                <div class="space-y-6">

                    <!-- Aksi Cepat -->
                    <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                        <div class="flex items-center gap-2.5 bg-emerald-900 px-6 py-4 text-white">
                            <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <h4 class="text-sm font-bold tracking-wide">{{ __('Aksi Cepat') }}</h4>
                        </div>

                        <div class="p-4 space-y-3">
                            <a href="{{ route('setoran-hafalan.create') }}"
                               class="group flex items-center justify-between rounded-xl border border-emerald-100 bg-emerald-50/50 p-3.5 hover:bg-emerald-100/70 transition">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white group-hover:scale-105 transition">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="text-xs font-bold text-gray-900">{{ __('Setoran Hafalan') }}</h5>
                                        <p class="text-[11px] text-gray-500">{{ __('Input dan kelola setoran santri') }}</p>
                                    </div>
                                </div>
                                <svg class="h-4 w-4 text-emerald-700 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </a>

                            <a href="{{ route('absensi.index') }}"
                               class="group flex items-center justify-between rounded-xl border border-emerald-100 bg-emerald-50/50 p-3.5 hover:bg-emerald-100/70 transition">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white group-hover:scale-105 transition">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="text-xs font-bold text-gray-900">{{ __('Absensi') }}</h5>
                                        <p class="text-[11px] text-gray-500">{{ __('Catat kehadiran santri') }}</p>
                                    </div>
                                </div>
                                <svg class="h-4 w-4 text-emerald-700 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Kotak Informasi (Sesuai Mockup) -->
                    <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                        <div class="flex items-center gap-2.5 bg-emerald-900 px-6 py-4 text-white">
                            <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h4 class="text-sm font-bold tracking-wide">{{ __('Informasi') }}</h4>
                        </div>

                        <div class="p-5 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-800 mb-3">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Data santri menampilkan seluruh santri dalam bimbingan mengajar Anda, lengkap dengan status, kehadiran, dan setoran terakhir.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>