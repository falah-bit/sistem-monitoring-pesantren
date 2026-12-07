<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Ringkasan dan analisis data administrasi pondok.') }}
        </p>
    </x-slot>

    @php
        $queryFilter = array_filter($filter, fn ($value) => $value !== null && $value !== '');
    @endphp

    <div class="py-6">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">
            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-800 shadow-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Breadcrumb & Aksi Atas -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <nav class="flex items-center gap-2 text-xs text-gray-500" aria-label="{{ __('Breadcrumb') }}">
                    <a href="{{ route('dashboard.santri') }}" class="text-emerald-700 hover:underline flex items-center gap-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                    <span>/</span>
                    <span class="font-medium text-gray-700">{{ __('Laporan') }}</span>
                    <span>/</span>
                    <span class="text-gray-400">{{ __('Ringkasan Administrasi') }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('rekap.otomatis.pdf', $queryFilter) }}"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 shadow-sm hover:bg-rose-100 transition">
                        <svg class="h-4 w-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                        {{ __('Export PDF') }}
                    </a>
                    <a href="{{ route('rekap.otomatis.export', $queryFilter) }}"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        {{ __('Export Excel') }}
                    </a>
                </div>
            </div>

            <!-- 4 Metrics Cards Laporan (docs/ui-ux/admin/laporan_admin.jpeg) -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Pembayaran SPP') }}</p>
                            <div class="mt-1 flex items-baseline gap-1.5">
                                <span class="text-lg font-bold text-gray-900">Rp {{ number_format($laporan['spp'], 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-0.5 text-xs text-emerald-600 font-semibold truncate">↑ 12% dari bulan lalu</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Pembayaran Infaq') }}</p>
                            <div class="mt-1 flex items-baseline gap-1.5">
                                <span class="text-lg font-bold text-gray-900">Rp {{ number_format($laporan['infaq'], 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-0.5 text-xs text-emerald-600 font-semibold truncate">↑ 8% dari bulan lalu</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Total Tunggakan') }}</p>
                            <div class="mt-1 flex items-baseline gap-1.5">
                                <span class="text-lg font-bold text-gray-900">Rp {{ number_format($laporan['tunggakan'], 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-0.5 text-xs text-rose-600 font-semibold truncate">↑ 5% dari bulan lalu</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-purple-50 text-purple-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Total Santri') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $laporan['totalSantri'] }}</span>
                                <span class="text-xs text-gray-400">Santri</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Seluruh santri tercatat') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar Form -->
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <form method="GET" action="{{ route('rekap.otomatis') }}" class="flex flex-wrap items-center gap-3">
                    <div class="w-full sm:w-48">
                        <select id="bulan" name="bulan"
                                class="block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                            <option value="">{{ __('Semua Periode') }}</option>
                            @foreach ($bulanOptions as $option)
                                <option value="{{ $option }}" @selected(($filter['bulan'] ?? '') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full sm:w-44">
                        <select id="kelas_id" name="kelas_id"
                                class="block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                            <option value="">{{ __('Semua Kelas') }}</option>
                            @foreach ($kelas as $item)
                                <option value="{{ $item->id }}" @selected((string) ($filter['kelas_id'] ?? '') === (string) $item->id)>
                                    {{ $item->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="relative flex-1 min-w-[200px]">
                        <svg class="pointer-events-none absolute inset-y-0 start-0 ms-3.5 h-4 w-4 my-auto text-gray-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.15 10.15Z" />
                        </svg>
                        <input id="q" name="q" type="search" value="{{ $filter['q'] ?? '' }}"
                               placeholder="{{ __('Cari santri: Nama atau NIS...') }}"
                               class="block w-full rounded-xl border-gray-200 py-2.5 ps-10 pe-3 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 placeholder:text-gray-400" />
                    </div>

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        {{ __('Filter') }}
                    </button>
                    @if ($queryFilter !== [])
                        <a href="{{ route('rekap.otomatis') }}"
                           class="text-xs text-gray-500 hover:text-emerald-700 underline px-2">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </form>
            </div>

            <!-- Rekap Detail Santri -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                    <h3 class="font-bold text-gray-900">{{ __('Rekap Detail Administrasi Santri') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/80">
                            <tr>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Santri') }}</th>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Kelas') }}</th>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Setoran') }}</th>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Total Ayat') }}</th>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Kehadiran') }}</th>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('% Hadir') }}</th>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Pelanggaran') }}</th>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Tindak Lanjut') }}</th>
                                <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Sisa Tagihan') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($data as $item)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="px-4 py-3.5 text-xs">
                                        <div class="font-bold text-gray-900">{{ $item['nama'] }}</div>
                                        <div class="text-[11px] text-gray-400">{{ $item['nis'] }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-gray-700 whitespace-nowrap">{{ $item['kelas'] }}</td>
                                    <td class="px-4 py-3.5 text-xs font-semibold text-gray-800">{{ $item['jumlah_setoran'] }}</td>
                                    <td class="px-4 py-3.5 text-xs text-gray-700">{{ $item['total_ayat'] }}</td>
                                    <td class="px-4 py-3.5 text-xs text-gray-700 whitespace-nowrap">{{ $item['hadir'] }} / {{ $item['total_absensi'] }}</td>
                                    <td class="px-4 py-3.5 text-xs font-semibold text-sky-700">{{ number_format($item['persentase_hadir'], 1, ',', '.') }}%</td>
                                    <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                        <span class="font-bold text-gray-800">{{ $item['jumlah_pelanggaran'] }}</span>
                                        @if ($item['jumlah_pelanggaran_berat'] > 0)
                                            <span class="text-[11px] font-semibold text-rose-600">({{ $item['jumlah_pelanggaran_berat'] }} berat)</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-gray-600">{{ $item['status_tindak_terakhir'] }}</td>
                                    <td class="px-4 py-3.5 text-xs font-bold text-rose-600 whitespace-nowrap">Rp {{ number_format($item['sisa_tagihan'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-12 text-center text-xs text-gray-500">
                                        {{ __('Tidak ada santri yang cocok dengan filter.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-100 bg-gray-50/50">{{ $data->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>