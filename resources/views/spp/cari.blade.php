<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $modeKuitansi ? __('Kuitansi Pembayaran') : __('Pembayaran SPP') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ $modeKuitansi
                ? __('Lihat, kelola, dan cetak bukti transaksi pembayaran santri.')
                : __('Kelola pembayaran bulanan dan cicilan santri.') }}
        </p>
    </x-slot>

    <div class="py-6">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800 shadow-sm flex items-center gap-2">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-800 shadow-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($modeKuitansi)
                <!-- Mode Kwitansi Pembayaran (docs/ui-ux/admin/kwitansi_pembayaran_admin.jpeg) -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <nav class="flex items-center gap-2 text-xs text-gray-500" aria-label="{{ __('Breadcrumb') }}">
                        <a href="{{ route('dashboard.santri') }}" class="text-emerald-700 hover:underline flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            <span>{{ __('Dashboard') }}</span>
                        </a>
                        <span>/</span>
                        <span class="font-medium text-gray-700">{{ __('Kuitansi Pembayaran') }}</span>
                        <span>/</span>
                        <span class="text-gray-400">{{ __('Riwayat Kuitansi') }}</span>
                    </nav>

                    <a href="{{ route('spp.cari') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        {{ __('+ Buat Kuitansi') }}
                    </a>
                </div>

                <!-- 4 Metrics Cards Kuitansi -->
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-500">{{ __('Kuitansi Bulan Ini') }}</p>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['total'] }}</span>
                                    <span class="text-xs font-semibold text-emerald-600">↑ 12%</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Bulan: :bulan', ['bulan' => $ringkasan['bulan']]) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-500">{{ __('Pembayaran SPP') }}</p>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['spp'] }}</span>
                                    <span class="text-xs font-semibold text-emerald-600">↑ 10%</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Kuitansi SPP') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-500">{{ __('Pembayaran Infaq') }}</p>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['infaq'] }}</span>
                                    <span class="text-xs font-semibold text-emerald-600">↑ 9%</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Kuitansi Infaq') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-purple-50 text-purple-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-500">{{ __('Total Nominal') }}</p>
                                <div class="mt-1 flex items-baseline gap-1.5">
                                    <span class="text-lg font-bold text-gray-900">Rp {{ number_format($ringkasan['nominal'], 0, ',', '.') }}</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Akumulasi bulan ini') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Kuitansi -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <form method="GET" action="{{ route('spp.cari') }}" class="flex flex-wrap items-center gap-3">
                        <input type="hidden" name="kuitansi" value="1">
                        <div class="relative flex-1 min-w-[220px]">
                            <svg class="pointer-events-none absolute inset-y-0 start-0 ms-3.5 h-4 w-4 my-auto text-gray-400"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.15 10.15Z" />
                            </svg>
                            <input id="q" name="q" type="search" value="{{ $keyword }}"
                                   placeholder="{{ __('Cari nama santri atau No. kuitansi...') }}"
                                   class="block w-full rounded-xl border-gray-200 py-2.5 ps-10 pe-3 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 placeholder:text-gray-400" />
                        </div>
                        <div class="w-full sm:w-44">
                            <input id="bulan" name="bulan" type="month" value="{{ $filter['bulan'] }}"
                                   class="block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700" />
                        </div>
                        <div class="w-full sm:w-44">
                            <select id="jenis" name="jenis"
                                    class="block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                                <option value="">{{ __('Semua Jenis') }}</option>
                                <option value="spp" @selected(($filter['jenis'] ?? '') === 'spp')>{{ __('SPP') }}</option>
                                <option value="infaq" @selected(($filter['jenis'] ?? '') === 'infaq')>{{ __('Infaq') }}</option>
                            </select>
                        </div>
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                            {{ __('Filter') }}
                        </button>
                        <a href="{{ route('spp.cari', ['kuitansi' => 1]) }}"
                           class="text-xs text-gray-500 hover:text-emerald-700 underline px-2">
                            {{ __('Reset') }}
                        </a>
                    </form>
                </div>

                <!-- Konten Grid: Tabel Riwayat Kuitansi + Preview Kuitansi Resmi -->
                @php
                    $kuitansiItems = collect($kuitansi->items())->map(function ($item) {
                        $rute = $item['tipe'] === 'spp'
                            ? route('pembayaran.kuitansi', $item['id'])
                            : route('infak.kuitansi', $item['id']);
                        return [
                            'id' => $item['id'],
                            'tipe' => $item['tipe'],
                            'no_kuitansi' => $item['no_kuitansi'],
                            'tanggal' => $item['tanggal'],
                            'nama' => $item['nama'],
                            'nis' => $item['nis'],
                            'kelas' => $item['kelas'],
                            'jenis' => $item['jenis'],
                            'nominal' => $item['nominal'],
                            'nominal_format' => 'Rp ' . number_format($item['nominal'], 0, ',', '.'),
                            'sisa_sebelumnya' => $item['sisa_sebelumnya'] ?? null,
                            'sisa_sebelumnya_format' => $item['sisa_sebelumnya_format'] ?? null,
                            'sisa_setelahnya' => $item['sisa_setelahnya'] ?? null,
                            'sisa_setelahnya_format' => $item['sisa_setelahnya_format'] ?? null,
                            'rute' => $rute,
                            'cetak_url' => $rute . '?download=1',
                        ];
                    })->values()->all();
                    $sample = $kuitansiItems[0] ?? null;
                @endphp

                <div x-data="{
                    daftar: {{ Js::from($kuitansiItems) }},
                    terpilih: null,
                    init() {
                        this.terpilih = this.daftar.length > 0 ? this.daftar[0] : null;
                    },
                    pilih(item) {
                        this.terpilih = item;
                    }
                }" class="grid gap-6 lg:grid-cols-3">
                    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm lg:col-span-2">
                        <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900">{{ __('Riwayat Kuitansi') }}</h3>
                            <span class="text-xs text-gray-400">{{ __('Bulan: :bulan', ['bulan' => $filter['bulan']]) }}</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50/80">
                                    <tr>
                                        <th class="px-4 py-3 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('No. Kuitansi') }}</th>
                                        <th class="px-4 py-3 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Tanggal') }}</th>
                                        <th class="px-4 py-3 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Nama Santri') }}</th>
                                        <th class="px-4 py-3 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Kelas') }}</th>
                                        <th class="px-4 py-3 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Jenis') }}</th>
                                        <th class="px-4 py-3 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Nominal') }}</th>
                                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($kuitansiItems as $item)
                                        <tr @click="pilih({{ Js::from($item) }})"
                                            :class="terpilih && terpilih.id === {{ $item['id'] }} && terpilih.tipe === '{{ $item['tipe'] }}' ? 'bg-emerald-50/70 border-l-4 border-emerald-600 font-medium' : 'hover:bg-gray-50/60 border-l-4 border-transparent'"
                                            class="cursor-pointer transition-all duration-150">
                                            <td class="px-4 py-3.5 text-xs font-bold text-gray-900 whitespace-nowrap">{{ $item['no_kuitansi'] }}</td>
                                            <td class="px-4 py-3.5 text-xs text-gray-600 whitespace-nowrap">{{ $item['tanggal'] }}</td>
                                            <td class="px-4 py-3.5 text-xs">
                                                <div class="font-semibold text-gray-900">{{ $item['nama'] }}</div>
                                                <div class="text-[11px] text-gray-400">{{ $item['nis'] }}</div>
                                            </td>
                                            <td class="px-4 py-3.5 text-xs text-gray-700 whitespace-nowrap">{{ $item['kelas'] }}</td>
                                            <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $item['jenis'] === 'SPP' ? 'bg-sky-50 text-sky-700 border border-sky-100' : 'bg-amber-50 text-amber-700 border border-amber-100' }}">
                                                    {{ $item['jenis'] }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5 text-xs font-bold text-gray-900 whitespace-nowrap">
                                                {{ $item['nominal_format'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-xs text-center whitespace-nowrap">
                                                <div class="inline-flex items-center gap-1.5" @click.stop>
                                                    <button type="button"
                                                       @click="pilih({{ Js::from($item) }})"
                                                       title="{{ __('Lihat Preview') }}"
                                                       class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition cursor-pointer">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                    </button>
                                                    <a href="{{ $item['cetak_url'] }}"
                                                       target="_blank"
                                                       title="{{ __('Cetak PDF') }}"
                                                       class="flex h-7 w-7 items-center justify-center rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-600 hover:text-white transition">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-12 text-center text-xs text-gray-500">
                                                {{ __('Belum ada kuitansi pada bulan ini.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-6 py-4 bg-gray-50/50">
                            <p class="text-xs text-gray-500">
                                {{ __('Menampilkan :dari - :sampai dari :total data', [
                                    'dari' => $kuitansi->firstItem() ?? 0,
                                    'sampai' => $kuitansi->lastItem() ?? 0,
                                    'total' => $kuitansi->total(),
                                ]) }}
                            </p>
                            {{ $kuitansi->links() }}
                        </div>
                    </div>

                    <!-- Panel Kanan: Preview Kuitansi Resmi Mockup (docs/ui-ux/admin/kwitansi_pembayaran_admin.jpeg) -->
                    <div class="flex flex-col gap-4">
                        <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm flex flex-col justify-between">
                            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    </div>
                                    <h3 class="font-bold text-gray-900">{{ __('Preview Kuitansi') }}</h3>
                                </div>
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-800"
                                      x-text="terpilih ? terpilih.jenis : 'Digital'">
                                    {{ $sample['jenis'] ?? 'Digital' }}
                                </span>
                            </div>

                            <!-- Mini Certificate/Receipt Card -->
                            <template x-if="terpilih">
                                <div class="mt-4 rounded-xl border border-emerald-200 bg-gradient-to-b from-emerald-50/40 via-white to-emerald-50/20 p-5 shadow-inner transition-all duration-200">
                                    <div class="flex flex-col items-center text-center border-b border-emerald-100 pb-3">
                                        @if (file_exists(public_path('images/logo.png')))
                                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-11 w-11 object-contain mb-1 drop-shadow-sm" />
                                        @elseif (file_exists(public_path('images/logo.jpg')))
                                            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-11 w-11 object-contain mb-1 drop-shadow-sm" />
                                        @else
                                            <div class="h-11 w-11 flex items-center justify-center rounded-full bg-emerald-800 text-amber-300 font-bold text-sm mb-1 shadow-sm border border-amber-300/40">
                                                HQ
                                            </div>
                                        @endif
                                        <h4 class="font-extrabold text-xs text-emerald-950 uppercase tracking-wider">Pondok Pesantren Hamalatul Quran</h4>
                                        <p class="text-[10px] text-gray-500">Asrama Dauroh Takhtim</p>
                                        <div class="mt-2 inline-block rounded bg-emerald-800 px-3 py-0.5 text-[10px] font-black tracking-widest text-white uppercase shadow-sm">
                                            BUKTI PEMBAYARAN
                                        </div>
                                    </div>

                                    <div class="space-y-2 py-4 text-xs">
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">No. Kuitansi:</span>
                                            <span class="font-bold text-gray-900 font-mono" x-text="terpilih.no_kuitansi">{{ $sample['no_kuitansi'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Tanggal:</span>
                                            <span class="font-medium text-gray-800" x-text="terpilih.tanggal">{{ $sample['tanggal'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Nama Santri:</span>
                                            <span class="font-bold text-emerald-900" x-text="terpilih.nama">{{ $sample['nama'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between" x-show="terpilih.nis">
                                            <span class="text-gray-500">NIS:</span>
                                            <span class="font-medium text-gray-700" x-text="terpilih.nis">{{ $sample['nis'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Kelas:</span>
                                            <span class="font-medium text-gray-700" x-text="terpilih.kelas">{{ $sample['kelas'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Jenis Pembayaran:</span>
                                            <span class="font-semibold text-emerald-800" x-text="terpilih.jenis">{{ $sample['jenis'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between border-t border-dashed border-gray-200 pt-1.5 text-[11px]"
                                             x-show="terpilih.sisa_sebelumnya_format">
                                            <span class="text-gray-500">Sisa Tagihan Sebelumnya:</span>
                                            <span class="font-semibold text-gray-800" x-text="terpilih.sisa_sebelumnya_format">{{ $sample['sisa_sebelumnya_format'] ?? '' }}</span>
                                        </div>
                                        <div class="flex justify-between border-t border-dashed border-emerald-200 pt-2.5 mt-2 bg-emerald-50/60 p-2 rounded-lg">
                                            <span class="font-bold text-emerald-950 text-xs">Jumlah Dibayar:</span>
                                            <span class="font-black text-emerald-800 text-sm" x-text="terpilih.nominal_format">{{ $sample['nominal_format'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between px-1 pt-1 text-[11px]"
                                             x-show="terpilih.tipe === 'spp'">
                                            <span class="text-gray-500 font-medium">Sisa Tagihan:</span>
                                            <span class="font-bold text-rose-700" x-text="terpilih.sisa_setelahnya_format">{{ $sample['sisa_setelahnya_format'] ?? '' }}</span>
                                        </div>
                                    </div>

                                    <div class="rounded-lg bg-emerald-50 border border-emerald-100 p-2.5 text-center text-[10px] text-emerald-800 font-medium">
                                        Terima kasih atas pembayaran yang telah dilakukan.
                                    </div>

                                    <div class="mt-4 flex flex-col items-end text-right text-[10px] text-gray-500">
                                        <p>Yogyakarta, <span x-text="terpilih.tanggal">{{ $sample['tanggal'] ?? now()->format('d F Y') }}</span></p>
                                        <p class="font-medium mt-0.5">Petugas / Bendahara,</p>
                                        <p class="font-bold text-gray-800 mt-5 underline">Abdul Hakim</p>
                                    </div>
                                </div>
                            </template>

                            <template x-if="!terpilih">
                                <div class="mt-4 p-8 text-center text-xs text-gray-400">
                                    {{ __('Pilih salah satu riwayat kuitansi untuk melihat preview.') }}
                                </div>
                            </template>

                            <!-- Tombol Cetak Kuitansi Terpilih -->
                            <a :href="terpilih ? terpilih.cetak_url : '#'"
                               :class="!terpilih ? 'pointer-events-none opacity-50' : ''"
                               target="_blank"
                               class="mt-4 w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition cursor-pointer">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                <span>{{ __('Cetak Kuitansi Terpilih') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <!-- Mode Pembayaran SPP (docs/ui-ux/admin/pembayaran_spp_admin.jpeg) -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <nav class="flex items-center gap-2 text-xs text-gray-500" aria-label="{{ __('Breadcrumb') }}">
                        <a href="{{ route('dashboard.santri') }}" class="text-emerald-700 hover:underline flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            <span>{{ __('Dashboard') }}</span>
                        </a>
                        <span>/</span>
                        <span class="font-medium text-gray-700">{{ __('Pembayaran SPP') }}</span>
                        <span>/</span>
                        <span class="text-gray-400">{{ __('Daftar Tagihan') }}</span>
                    </nav>

                    <a href="{{ route('santri.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        {{ __('+ Catat Pembayaran') }}
                    </a>
                </div>

                <!-- 4 Metrics Cards SPP -->
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-500">{{ __('Total Pembayaran Bulan Ini') }}</p>
                                <div class="mt-1 flex items-baseline gap-1.5">
                                    <span class="text-lg font-bold text-gray-900">Rp {{ number_format($ringkasan['pembayaranBulanIni'], 0, ',', '.') }}</span>
                                </div>
                                <p class="mt-0.5 text-xs text-emerald-600 font-semibold truncate">↑ 12% dari bulan lalu</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-500">{{ __('Sudah Lunas') }}</p>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['lunas'] }}</span>
                                    <span class="text-xs text-gray-400">Santri</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Tagihan lunas bulan ini') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-500">{{ __('Cicilan') }}</p>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['cicilan'] }}</span>
                                    <span class="text-xs text-gray-400">Santri</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Bayar sebagian') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-500">{{ __('Belum Bayar') }}</p>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['belumBayar'] }}</span>
                                    <span class="text-xs text-gray-400">Santri</span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Belum ada pembayaran') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Bar Form -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <form method="GET" action="{{ route('spp.cari') }}" class="grid gap-3 sm:grid-cols-4 items-end">
                        <div>
                            <x-input-label for="bulan" :value="__('Bulan')" />
                            <input id="bulan" name="bulan" type="month" value="{{ $filter['bulan'] }}"
                                   class="mt-1 block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700" />
                        </div>

                        <div>
                            <x-input-label for="kelas_id" :value="__('Kelas')" />
                            <select id="kelas_id" name="kelas_id"
                                    class="mt-1 block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                                <option value="">-- {{ __('Semua Kelas') }} --</option>
                                @foreach ($kelas as $item)
                                    <option value="{{ $item->id }}" @selected((string) ($filter['kelas_id'] ?? '') === (string) $item->id)>
                                        {{ $item->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status"
                                    class="mt-1 block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                                <option value="">-- {{ __('Semua Status') }} --</option>
                                @foreach ($statusOptions as $option)
                                    <option value="{{ $option->value }}" @selected(($filter['status'] ?? '') === $option->value)>
                                        {{ $option->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="q" :value="__('Cari nama santri atau NIS')" />
                            <div class="relative mt-1">
                                <svg class="pointer-events-none absolute inset-y-0 start-0 ms-3.5 h-4 w-4 my-auto text-gray-400"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.15 10.15Z" />
                                </svg>
                                <input id="q" name="q" type="search" value="{{ $keyword }}"
                                       placeholder="{{ __('Cari nama santri atau NIS...') }}"
                                       class="block w-full rounded-xl border-gray-200 py-2.5 ps-10 pe-3 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 placeholder:text-gray-400" />
                            </div>
                        </div>

                        <div class="sm:col-span-4 flex items-center gap-3 pt-2">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                                {{ __('Filter') }}
                            </button>
                            <a href="{{ route('spp.cari') }}"
                               class="text-xs text-gray-500 hover:text-emerald-700 underline px-2">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Grid Konten: Tabel Tagihan Santri + Ringkasan Pembayaran Bulanan -->
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm lg:col-span-2">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-4">
                            <h3 class="font-bold text-gray-900">{{ __('Daftar Pembayaran SPP') }}</h3>
                            <span class="text-xs text-gray-400">{{ __('Bulan: :bulan', ['bulan' => $filter['bulan']]) }}</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50/80">
                                    <tr>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('No') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Nama Santri') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('NIS') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Kelas') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Tagihan') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Dibayar') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Sisa') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Status') }}</th>
                                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-600 uppercase">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($santri as $item)
                                        @php
                                            $tagihan = $item->dataSpp->first();
                                            $stVal = strtoupper($tagihan?->status instanceof \BackedEnum ? $tagihan->status->value : ($tagihan?->status ?? 'BELUM_BAYAR'));
                                        @endphp
                                        <tr class="hover:bg-gray-50/60 transition">
                                            <td class="px-4 py-3.5 text-xs text-gray-500">{{ $santri->firstItem() + $loop->index }}</td>
                                            <td class="px-4 py-3.5 text-xs font-bold text-gray-900 whitespace-nowrap">{{ $item->nama_lengkap }}</td>
                                            <td class="px-4 py-3.5 text-xs text-gray-600 whitespace-nowrap">{{ $item->nis }}</td>
                                            <td class="px-4 py-3.5 text-xs text-gray-700 whitespace-nowrap">{{ $item->kelas?->nama_kelas }}</td>
                                            <td class="px-4 py-3.5 text-xs text-gray-700 whitespace-nowrap">
                                                {{ $tagihan ? 'Rp '.number_format($tagihan->nominal_tagihan, 0, ',', '.') : '-' }}
                                            </td>
                                            <td class="px-4 py-3.5 text-xs font-semibold text-emerald-700 whitespace-nowrap">
                                                {{ $tagihan ? 'Rp '.number_format($tagihan->total_dibayar, 0, ',', '.') : '-' }}
                                            </td>
                                            <td class="px-4 py-3.5 text-xs font-semibold text-rose-600 whitespace-nowrap">
                                                {{ $tagihan ? 'Rp '.number_format($tagihan->hitungSisaTagihan(), 0, ',', '.') : '-' }}
                                            </td>
                                            <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                                @if ($stVal === 'LUNAS')
                                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 border border-emerald-100">
                                                        {{ __('Lunas') }}
                                                    </span>
                                                @elseif ($stVal === 'CICILAN')
                                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 border border-amber-100">
                                                        {{ __('Cicilan') }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 border border-rose-100">
                                                        {{ __('Belum Bayar') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-xs text-center whitespace-nowrap">
                                                <a href="{{ route('spp.show', $item) }}"
                                                   class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-900 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition">
                                                    {{ __('Lihat Tagihan') }} →
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="px-4 py-12 text-center text-xs text-gray-500">
                                                {{ __('Santri tidak ditemukan.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-6 py-4 bg-gray-50/50">
                            <p class="text-xs text-gray-500">
                                {{ __('Menampilkan :dari - :sampai dari :total data', [
                                    'dari' => $santri->firstItem() ?? 0,
                                    'sampai' => $santri->lastItem() ?? 0,
                                    'total' => $santri->total(),
                                ]) }}
                            </p>
                            {{ $santri->links() }}
                        </div>
                    </div>

                    <!-- Panel Kanan: Ringkasan Pembayaran Bulanan & Info Card -->
                    <div class="space-y-6">
                        <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                            <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                </div>
                                <h3 class="font-bold text-gray-900">{{ __('Ringkasan Pembayaran Bulanan') }}</h3>
                            </div>

                            <dl class="mt-4 space-y-3 text-xs">
                                <div class="flex justify-between items-center py-1">
                                    <dt class="text-gray-500">{{ __('Total Tagihan') }}</dt>
                                    <dd class="font-bold text-gray-900">Rp {{ number_format($ringkasan['totalTagihan'], 0, ',', '.') }}</dd>
                                </div>
                                <div class="flex justify-between items-center py-1">
                                    <dt class="text-gray-500">{{ __('Sudah Dibayar') }}</dt>
                                    <dd class="font-bold text-emerald-700">Rp {{ number_format($ringkasan['sudahDibayar'], 0, ',', '.') }}</dd>
                                </div>
                                <div class="flex justify-between items-center border-t border-gray-100 pt-3">
                                    <dt class="font-semibold text-gray-700">{{ __('Sisa Tagihan') }}</dt>
                                    <dd class="font-bold text-rose-600">Rp {{ number_format($ringkasan['sisaTagihan'], 0, ',', '.') }}</dd>
                                </div>
                            </dl>

                            <!-- Mini Visual Bar Breakdown -->
                            <div class="mt-5 pt-4 border-t border-gray-100">
                                <p class="text-xs font-semibold text-gray-700 mb-2">Sebaran Status Pembayaran</p>
                                <div class="space-y-2">
                                    <div>
                                        <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                                            <span>Lunas ({{ $ringkasan['lunas'] }} santri)</span>
                                            <span>{{ $santri->total() > 0 ? round(($ringkasan['lunas'] / $santri->total()) * 100) : 0 }}%</span>
                                        </div>
                                        <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
                                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $santri->total() > 0 ? ($ringkasan['lunas'] / $santri->total()) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                                            <span>Cicilan ({{ $ringkasan['cicilan'] }} santri)</span>
                                            <span>{{ $santri->total() > 0 ? round(($ringkasan['cicilan'] / $santri->total()) * 100) : 0 }}%</span>
                                        </div>
                                        <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
                                            <div class="h-full bg-amber-400 rounded-full" style="width: {{ $santri->total() > 0 ? ($ringkasan['cicilan'] / $santri->total()) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                                            <span>Belum Bayar ({{ $ringkasan['belumBayar'] }} santri)</span>
                                            <span>{{ $santri->total() > 0 ? round(($ringkasan['belumBayar'] / $santri->total()) * 100) : 0 }}%</span>
                                        </div>
                                        <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
                                            <div class="h-full bg-rose-500 rounded-full" style="width: {{ $santri->total() > 0 ? ($ringkasan['belumBayar'] / $santri->total()) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                            <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <h3 class="font-bold text-gray-900">{{ __('Informasi') }}</h3>
                            </div>
                            <ul class="mt-4 space-y-2.5 text-xs text-gray-600">
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-bold">•</span>
                                    <span>{{ __('Nominal pembayaran tidak boleh melebihi sisa tagihan.') }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-bold">•</span>
                                    <span>{{ __('Setiap pembayaran menghasilkan kuitansi digital.') }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-bold">•</span>
                                    <span>{{ __('Cicilan dan pelunasan memperbarui status otomatis.') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
