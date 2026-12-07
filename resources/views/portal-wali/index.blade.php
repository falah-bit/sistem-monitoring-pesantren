<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Portal Wali Santri') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Pantau perkembangan hafalan, kedisiplinan, dan administrasi ananda.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-6 sm:px-8 lg:px-10 space-y-6">

            <!-- Banner Sambutan & Tanggal (Sesuai Gaya Kotak-Kotak) -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                        <span>Assalamu’alaikum, Bpk/Ibu {{ auth()->user()->nama }}</span>
                        <span class="text-2xl" role="img" aria-label="wave">👋</span>
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ __('Berikut ringkasan perkembangan anak-anak Anda. Data bersifat hanya-baca.') }}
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

            <!-- Kartu Data Tiap Santri Binaan Wali -->
            @forelse ($anak as $item)
                <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm transition hover:shadow-md">
                    <!-- Header Info Santri -->
                    <div class="flex flex-wrap items-center justify-between gap-4 bg-emerald-900 px-6 py-4 text-white">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-800 text-emerald-200 font-bold text-sm shadow-sm border border-emerald-700/60">
                                {{ strtoupper(substr($item['nama'], 0, 2)) }}
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">{{ $item['nama'] }}</h3>
                                <p class="text-xs text-emerald-200">
                                    NIS: {{ $item['nis'] }} &middot; {{ $item['kelas'] }} &middot; {{ $item['status'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-emerald-800/80 border border-emerald-700 px-3.5 py-1 text-xs font-bold text-emerald-100">
                                Sisa tagihan: Rp{{ number_format($item['total_sisa_tagihan'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- 4 Kartu Metrik KPI Ananda (Kotak-Kotak Sesuai Role Guru) -->
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- 1. Hafalan -->
                            <div class="flex flex-col justify-between rounded-2xl bg-gray-50/70 border border-gray-100 p-5 shadow-sm hover:bg-white hover:shadow transition">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Hafalan') }}</p>
                                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $item['total_setoran'] }}</p>
                                        <p class="text-[11px] text-gray-400">{{ __('setoran tercatat') }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 space-y-1 text-xs text-gray-600">
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">{{ __('Total ayat') }}</span>
                                        <span class="font-bold text-gray-800">{{ $item['total_ayat'] }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">{{ __('Setoran terakhir') }}</span>
                                        <span class="font-bold text-gray-800">{{ $item['tanggal_setoran_terakhir'] }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Kehadiran -->
                            <div class="flex flex-col justify-between rounded-2xl bg-gray-50/70 border border-gray-100 p-5 shadow-sm hover:bg-white hover:shadow transition">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#f0fdf4] text-emerald-700">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Kehadiran') }}</p>
                                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($item['persentase_hadir'], 1, ',', '.') }}%</p>
                                        <p class="text-[11px] text-gray-400">{{ $item['hadir'] }} / {{ $item['total_absensi'] }} {{ __('hadir') }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 space-y-1 text-xs text-gray-600">
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">{{ __('Total Hari') }}</span>
                                        <span class="font-bold text-gray-800">{{ $item['total_absensi'] }} hari</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">{{ __('Absensi terakhir') }}</span>
                                        <span class="font-bold text-emerald-700">{{ $item['status_absensi_terakhir'] }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Pelanggaran -->
                            <div class="flex flex-col justify-between rounded-2xl bg-gray-50/70 border border-gray-100 p-5 shadow-sm hover:bg-white hover:shadow transition">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fff1f2] text-rose-600">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Pelanggaran') }}</p>
                                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $item['jumlah_pelanggaran'] }}</p>
                                        <p class="text-[11px] text-gray-400">{{ __('catatan tercatat') }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 space-y-1 text-xs text-gray-600">
                                    <span class="text-gray-400 block text-[11px]">{{ __('Catatan terakhir:') }}</span>
                                    <p class="font-medium text-gray-800 truncate" title="{{ $item['pelanggaran_terakhir'] }}">
                                        {{ $item['pelanggaran_terakhir'] }}
                                    </p>
                                </div>
                            </div>

                            <!-- 4. SPP -->
                            <div class="flex flex-col justify-between rounded-2xl bg-gray-50/70 border border-gray-100 p-5 shadow-sm hover:bg-white hover:shadow transition">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fffbeb] text-amber-700">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('SPP') }}</p>
                                        <p class="text-2xl font-black text-gray-900 mt-0.5">Rp{{ number_format($item['tagihan_sisa'], 0, ',', '.') }}</p>
                                        <p class="text-[11px] text-gray-400">{{ __('sisa tagihan bulan') }} {{ $item['tagihan_bulan'] }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 space-y-1 text-xs text-gray-600">
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">{{ __('Nominal') }}</span>
                                        <span class="font-bold text-gray-800">Rp{{ number_format($item['tagihan_nominal'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">{{ __('Dibayar') }}</span>
                                        <span class="font-bold text-gray-800">Rp{{ number_format($item['tagihan_dibayar'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">{{ __('Status') }}</span>
                                        <span class="font-bold text-amber-700">{{ $item['tagihan_status'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-white border border-gray-100 p-8 text-center text-sm text-gray-500 shadow-sm">
                    <svg class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <p class="font-medium text-gray-700">{{ __('Belum ada data santri yang terhubung dengan akun Anda. Hubungi admin pesantren.') }}</p>
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>
