<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Monitoring Keaktifan Santri') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Pantau kedisiplinan kehadiran, kemajuan setoran hafalan, dan santri yang memerlukan pendampingan.') }}
        </p>
    </x-slot>

    @php
        $queryFilter = array_filter($filter, fn ($value) => $value !== null && $value !== '');
    @endphp

    <div class="py-6 sm:py-8">
        <div class="w-full px-6 sm:px-8 lg:px-10 space-y-6">

            @if ($errors->any())
                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Banner Header Islami -->
            <div class="relative overflow-hidden rounded-2xl bg-white border border-emerald-100 p-6 sm:p-7 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-white shadow-md shadow-emerald-800/20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-emerald-950">
                            {{ __('Monitoring Keaktifan Santri') }}
                        </h3>
                        <p class="text-sm text-emerald-700/90 mt-0.5">
                            {{ __('Pantau kedisiplinan kehadiran, kemajuan setoran hafalan, dan santri binaan secara terpadu.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Filter (Pencarian, Kelas, Bulan) -->
            <div class="bg-white border border-gray-100 rounded-2xl p-5 sm:p-6 shadow-sm">
                <form method="GET" action="{{ route('monitoring.keaktifan') }}" class="grid gap-4 sm:grid-cols-4 items-end">
                    <div>
                        <label for="q" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Cari Santri') }}</label>
                        <input id="q" name="q" type="text"
                               value="{{ $filter['q'] ?? '' }}" placeholder="{{ __('Nama atau NIS') }}"
                               class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600 font-medium" />
                    </div>

                    <div>
                        <label for="kelas_id" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Kelas') }}</label>
                        <select id="kelas_id" name="kelas_id"
                                class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                            <option value="">-- {{ __('Semua') }} --</option>
                            @foreach ($kelas as $item)
                                <option value="{{ $item->id }}" @selected((string) ($filter['kelas_id'] ?? '') === (string) $item->id)>
                                    {{ $item->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="bulan" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Bulan') }}</label>
                        <select id="bulan" name="bulan"
                                class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                            <option value="">-- {{ __('Semua') }} --</option>
                            @foreach ($bulanOptions as $option)
                                <option value="{{ $option }}" @selected(($filter['bulan'] ?? '') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-sm transition">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                            <span>{{ __('Filter') }}</span>
                        </button>
                        @if ($queryFilter !== [])
                            <a href="{{ route('monitoring.keaktifan') }}"
                               class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition">
                                {{ __('Reset') }}
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- 4 Kartu Ringkasan Metrik (Kotak-Kotak Serasi) -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Jumlah Santri -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Jumlah Santri') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $ringkasan['jumlah_santri'] }}</p>
                    </div>
                </div>

                <!-- Total Setoran -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#f0fdf4] text-emerald-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Total Setoran') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $ringkasan['total_setoran'] }}</p>
                    </div>
                </div>

                <!-- Rata-rata Kehadiran -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#f0f9ff] text-sky-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Rata-rata Kehadiran') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($ringkasan['rata_rata_kehadiran'], 1, ',', '.') }}%</p>
                    </div>
                </div>

                <!-- Tanpa Aktivitas -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fff1f2] text-rose-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Tanpa Aktivitas') }}</p>
                        <p class="text-2xl font-black text-rose-600 mt-0.5">{{ $ringkasan['tanpa_aktivitas'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Tabel Data Keaktifan Santri -->
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                <th class="px-5 py-3.5">{{ __('Santri') }}</th>
                                <th class="px-4 py-3.5">{{ __('Kelas') }}</th>
                                <th class="px-4 py-3.5 text-center">{{ __('Setoran') }}</th>
                                <th class="px-4 py-3.5 text-center">{{ __('Total Ayat') }}</th>
                                <th class="px-4 py-3.5 text-center">{{ __('Kehadiran') }}</th>
                                <th class="px-4 py-3.5 text-center">{{ __('% Hadir') }}</th>
                                <th class="px-5 py-3.5">{{ __('Aktivitas Terakhir') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($data as $item)
                                <tr class="hover:bg-emerald-50/20 transition">
                                    <td class="px-5 py-3.5 font-bold text-gray-900">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                                                {{ strtoupper(substr($item['nama'], 0, 2)) }}
                                            </div>
                                            <div>
                                                <span>{{ $item['nama'] }}</span>
                                                <span class="block text-[11px] font-normal text-gray-500">({{ $item['nis'] }})</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-gray-700 font-medium">{{ $item['kelas'] }}</td>
                                    <td class="px-4 py-3.5 text-center font-bold text-gray-800">{{ $item['jumlah_setoran'] }}</td>
                                    <td class="px-4 py-3.5 text-center font-bold text-gray-800">{{ $item['total_ayat'] }}</td>
                                    <td class="px-4 py-3.5 text-center text-gray-700 whitespace-nowrap font-medium">
                                        {{ $item['hadir'] }} / {{ $item['total_absensi'] }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold {{ $item['persentase_hadir'] >= 80 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($item['persentase_hadir'] >= 50 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-rose-50 text-rose-800 border border-rose-200') }}">
                                            {{ number_format($item['persentase_hadir'], 1, ',', '.') }}%
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-600 whitespace-nowrap font-medium">
                                        {{ $item['tanggal_aktif_terakhir'] !== '' ? $item['tanggal_aktif_terakhir'] : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                        {{ __('Tidak ada santri yang cocok dengan filter.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($data->hasPages())
                    <div class="p-4 border-t border-gray-100 bg-[#f8faf9]">{{ $data->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>