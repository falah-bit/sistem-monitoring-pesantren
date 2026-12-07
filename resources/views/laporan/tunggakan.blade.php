<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Tunggakan SPP') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Pantau tagihan yang belum lunas dan lakukan tindak lanjut pembayaran.') }}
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
                    <span class="font-medium text-gray-700">{{ __('Tunggakan Santri') }}</span>
                    <span>/</span>
                    <span class="text-gray-400">{{ __('Daftar Tunggakan') }}</span>
                </nav>

                <div x-data="{
                        pengingat: @js($ringkasan['pengingatTeks']),
                        tersalin: false,
                        kirim() {
                            navigator.clipboard.writeText(this.pengingat).then(() => {
                                this.tersalin = true;
                                setTimeout(() => { this.tersalin = false; }, 2000);
                            });
                        },
                     }" class="flex flex-wrap items-center gap-2.5">
                    <span x-show="tersalin" x-cloak class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-1 rounded-md">
                        {{ __('Daftar pengingat tersalin ke clipboard.') }}
                    </span>
                    <button type="button" @click="kirim()" title="{{ __('Salin daftar pengingat ke clipboard') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-300 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-800 shadow-sm hover:bg-emerald-100 transition">
                        <svg class="h-4 w-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                        {{ __('Kirim Pengingat') }}
                    </button>
                    <button type="button" @click="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition">
                        <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        {{ __('Cetak Laporan') }}
                    </button>
                    <a href="{{ route('laporan.tunggakan.export', $queryFilter) }}"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        {{ __('Ekspor Excel') }}
                    </a>
                </div>
            </div>

            <!-- 4 Metrics Cards Tunggakan (docs/ui-ux/admin/tunggakan_santri_admin.jpeg) -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Total Tunggakan') }}</p>
                            <div class="mt-1 flex items-baseline gap-1.5">
                                <span class="text-lg font-bold text-gray-900">Rp {{ number_format($ringkasan['total_sisa'], 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-0.5 text-xs text-rose-600 font-semibold truncate">↑ 5% dari bulan lalu</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Santri Menunggak') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['jumlah'] }}</span>
                                <span class="text-xs text-amber-600 font-semibold">Santri</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Tagihan belum lunas') }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Cicilan') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['status']['CICILAN'] }}</span>
                                <span class="text-xs text-sky-600 font-semibold">Santri</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Tagihan dibayar sebagian') }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Belum Bayar') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['status']['BELUM_BAYAR'] }}</span>
                                <span class="text-xs text-gray-400">Santri</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Tagihan tanpa pembayaran') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar Form -->
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <form method="GET" action="{{ route('laporan.tunggakan') }}" class="flex flex-wrap items-center gap-3">
                    <div class="w-full sm:w-48">
                        <input id="bulan" name="bulan" type="month" value="{{ $filter['bulan'] ?? '' }}"
                               class="block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700" />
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

                    <div class="w-full sm:w-44">
                        <select id="status" name="status"
                                class="block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                            <option value="">{{ __('Semua Status') }}</option>
                            @foreach ($statusOptions as $option)
                                <option value="{{ $option->value }}" @selected(($filter['status'] ?? '') === $option->value)>
                                    {{ $option->label() }}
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
                               placeholder="{{ __('Cari nama santri atau NIS...') }}"
                               class="block w-full rounded-xl border-gray-200 py-2.5 ps-10 pe-3 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 placeholder:text-gray-400" />
                    </div>

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        {{ __('Filter') }}
                    </button>
                    @if ($queryFilter !== [])
                        <a href="{{ route('laporan.tunggakan') }}"
                           class="text-xs text-gray-500 hover:text-emerald-700 underline px-2">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </form>
            </div>

            <!-- Konten Grid: Tabel Tunggakan + Panel Ringkasan -->
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm lg:col-span-2">
                    <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900">{{ __('Daftar Tunggakan') }}</h3>
                        <span class="text-xs text-gray-400">Total: {{ $tagihan->total() }} Tagihan</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50/80">
                                <tr>
                                    <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('No') }}</th>
                                    <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Bulan') }}</th>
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
                                @forelse ($tagihan as $item)
                                    @php
                                        $stVal = strtoupper($item->status instanceof \BackedEnum ? $item->status->value : $item->status);
                                    @endphp
                                    <tr class="hover:bg-gray-50/60 transition">
                                        <td class="px-4 py-3.5 text-xs text-gray-500">{{ $tagihan->firstItem() + $loop->index }}</td>
                                        <td class="px-4 py-3.5 text-xs text-gray-600 whitespace-nowrap">{{ $item->bulan_tagihan }}</td>
                                        <td class="px-4 py-3.5 text-xs font-bold text-gray-900 whitespace-nowrap">{{ $item->santri?->nama_lengkap ?? '-' }}</td>
                                        <td class="px-4 py-3.5 text-xs text-gray-600 whitespace-nowrap">{{ $item->santri?->nis ?? '-' }}</td>
                                        <td class="px-4 py-3.5 text-xs text-gray-700 whitespace-nowrap">{{ $item->santri?->kelas?->nama_kelas ?? '-' }}</td>
                                        <td class="px-4 py-3.5 text-xs text-gray-700 whitespace-nowrap">Rp {{ number_format($item->nominal_tagihan, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3.5 text-xs font-semibold text-emerald-700 whitespace-nowrap">Rp {{ number_format($item->total_dibayar, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3.5 text-xs font-bold text-rose-600 whitespace-nowrap">Rp {{ number_format($item->hitungSisaTagihan(), 0, ',', '.') }}</td>
                                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                            @if ($stVal === 'CICILAN')
                                                <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 border border-amber-100">
                                                    {{ __('Cicilan') }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 border border-rose-100">
                                                    {{ __('Belum Lunas') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-xs text-center whitespace-nowrap">
                                            <a href="{{ route('spp.show', $item->santri_id) }}"
                                               class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition">
                                                {{ __('Lihat Tagihan') }} →
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="px-4 py-12 text-center text-xs text-gray-500">
                                            {{ __('Tidak ada tunggakan yang cocok dengan filter.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-6 py-4 bg-gray-50/50">
                        <p class="text-xs text-gray-500">
                            {{ __('Menampilkan :dari - :sampai dari :total data', [
                                'dari' => $tagihan->firstItem() ?? 0,
                                'sampai' => $tagihan->lastItem() ?? 0,
                                'total' => $tagihan->total(),
                            ]) }}
                        </p>
                        {{ $tagihan->links() }}
                    </div>
                </div>

                <!-- Panel Kanan: Ringkasan Tunggakan & Pengingat Pembayaran -->
                <div class="space-y-6">
                    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                            </div>
                            <h3 class="font-bold text-gray-900">{{ __('Ringkasan Tunggakan') }}</h3>
                        </div>

                        <dl class="mt-4 space-y-3 text-xs">
                            <div class="flex justify-between items-center py-1">
                                <dt class="text-gray-500">{{ __('Total Tagihan') }}</dt>
                                <dd class="font-bold text-gray-900">Rp {{ number_format($ringkasan['total_tagihan'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <dt class="text-gray-500">{{ __('Total Dibayar') }}</dt>
                                <dd class="font-bold text-emerald-700">Rp {{ number_format($ringkasan['total_dibayar'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between items-center border-t border-gray-100 pt-3">
                                <dt class="font-semibold text-gray-700">{{ __('Total Sisa') }}</dt>
                                <dd class="font-bold text-rose-600">Rp {{ number_format($ringkasan['total_sisa'], 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                            </div>
                            <h3 class="font-bold text-gray-900">{{ __('Pengingat Pembayaran') }}</h3>
                        </div>

                        <ul class="mt-4 divide-y divide-gray-50 text-xs">
                            @forelse ($ringkasan['pengingat'] as $item)
                                <li class="py-2.5 flex items-start justify-between gap-2">
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $item['nama'] }}</p>
                                        <p class="text-[11px] text-gray-400">
                                            {{ $item['bulan'] }} — sisa <span class="font-semibold text-rose-600">Rp {{ number_format($item['sisa'], 0, ',', '.') }}</span>
                                        </p>
                                    </div>
                                    <span class="inline-flex rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-600">
                                        Segera
                                    </span>
                                </li>
                            @empty
                                <li class="py-4 text-center text-xs text-gray-500">{{ __('Tidak ada tunggakan.') }}</li>
                            @endforelse
                        </ul>
                    </div>

                    @if ($ringkasan['perKelas']->isNotEmpty())
                        <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                            <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                </div>
                                <h3 class="font-bold text-gray-900">{{ __('Tunggakan per Kelas') }}</h3>
                            </div>
                            <ul class="mt-4 space-y-2.5 text-xs">
                                @foreach ($ringkasan['perKelas'] as $namaKelas => $jumlah)
                                    <li class="flex items-center justify-between">
                                        <span class="font-medium text-gray-600">{{ $namaKelas }}</span>
                                        <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-bold text-gray-800">{{ $jumlah }} Santri</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>