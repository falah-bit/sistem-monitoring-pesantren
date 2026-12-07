<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembayaran Infaq') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Kelola pencatatan infak santri dan rekap penerimaan.') }}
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

            <!-- Breadcrumb & Aksi Atas -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <nav class="flex items-center gap-2 text-xs text-gray-500" aria-label="{{ __('Breadcrumb') }}">
                    <a href="{{ route('dashboard.santri') }}" class="text-emerald-700 hover:underline flex items-center gap-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                    <span>/</span>
                    <span class="font-medium text-gray-700">{{ __('Pembayaran Infaq') }}</span>
                    <span>/</span>
                    <span class="text-gray-400">{{ __('Daftar Transaksi') }}</span>
                </nav>

                <a href="#form-catat-infak"
                   class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-emerald-800 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    {{ __('+ Catat Infaq') }}
                </a>
            </div>

            <!-- 4 Metrics Cards Infaq (docs/ui-ux/admin/pembayaran_infaq_admin.jpeg) -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Infaq Terkumpul Bulan Ini') }}</p>
                            <div class="mt-1 flex items-baseline gap-1.5">
                                <span class="text-lg font-bold text-gray-900">Rp {{ number_format($ringkasan['terkumpul'], 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-0.5 text-xs text-emerald-600 font-semibold truncate">↑ 15% dari bulan lalu</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Total Transaksi') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['transaksi'] }}</span>
                                <span class="text-xs text-emerald-600 font-semibold">↑ 8%</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Bulan: :bulan', ['bulan' => $ringkasan['bulan']]) }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Santri Berinfaq') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['santriBerinfaq'] }}</span>
                                <span class="text-xs text-emerald-600 font-semibold">↑ 2%</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Tercatat berinfaq') }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Belum Berinfaq') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $ringkasan['belumBerinfaq'] }}</span>
                                <span class="text-xs text-gray-400">Santri</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Dari :total santri', ['total' => $ringkasan['totalSantri']]) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar Form -->
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <form method="GET" action="{{ route('infak.index') }}" class="flex flex-wrap items-center gap-3">
                    <div class="w-full sm:w-48">
                        <input id="bulan" name="bulan" type="month" value="{{ $filter['bulan'] }}"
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

                    <div class="relative flex-1 min-w-[200px]">
                        <svg class="pointer-events-none absolute inset-y-0 start-0 ms-3.5 h-4 w-4 my-auto text-gray-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.15 10.15Z" />
                        </svg>
                        <input id="q" name="q" type="search" value="{{ $keyword }}"
                               placeholder="{{ __('Cari nama santri, NIS, atau catatan...') }}"
                               class="block w-full rounded-xl border-gray-200 py-2.5 ps-10 pe-3 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 placeholder:text-gray-400" />
                    </div>

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        {{ __('Filter') }}
                    </button>
                    <a href="{{ route('infak.index') }}"
                       class="text-xs text-gray-500 hover:text-emerald-700 underline px-2">
                        {{ __('Reset') }}
                    </a>
                </form>
            </div>

            <!-- Konten Grid: Form Catat Infaq + Riwayat Transaksi + Ringkasan -->
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-2">
                    <!-- Form Catat Infak -->
                    <div id="form-catat-infak" class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">{{ __('Catat Infak') }}</h3>
                                <p class="text-xs text-gray-500">{{ __('Tambahkan transaksi infak baru untuk santri.') }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('infak.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                            @csrf

                            <div class="sm:col-span-2">
                                <label for="santri_id" class="block text-xs font-semibold text-gray-700">{{ __('Santri') }}</label>
                                <select id="santri_id" name="santri_id" required
                                        class="mt-1 block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                                    <option value="">-- {{ __('Pilih Santri') }} --</option>
                                    @foreach ($santri as $item)
                                        <option value="{{ $item->id }}" @selected((string) old('santri_id') === (string) $item->id)>
                                            {{ $item->nama_lengkap }} ({{ $item->nis }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="nominal" class="block text-xs font-semibold text-gray-700">{{ __('Nominal (Rp)') }}</label>
                                <input id="nominal" name="nominal" type="number" min="1"
                                       class="mt-1 block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                       placeholder="Contoh: 50000"
                                       value="{{ old('nominal') }}" required />
                            </div>

                            <div>
                                <label for="tanggal_infak" class="block text-xs font-semibold text-gray-700">{{ __('Tanggal Infak') }}</label>
                                <input id="tanggal_infak" name="tanggal_infak" type="date"
                                       class="mt-1 block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700"
                                       value="{{ old('tanggal_infak', today()->toDateString()) }}" required />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="catatan" class="block text-xs font-semibold text-gray-700">{{ __('Catatan / Jenis Infaq') }}</label>
                                <textarea id="catatan" name="catatan" rows="2" maxlength="500"
                                          placeholder="Contoh: Infaq Umum, Infaq Jumat, atau kegiatan pondok"
                                          class="mt-1 block w-full rounded-xl border-gray-200 py-2 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('catatan') }}</textarea>
                            </div>

                            <div class="sm:col-span-2 flex justify-end">
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    {{ __('Simpan Infak') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Tabel Riwayat Infak -->
                    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                        <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900">{{ __('Riwayat Infak') }}</h3>
                            <span class="text-xs text-gray-400">{{ __('Bulan: :bulan', ['bulan' => $filter['bulan']]) }}</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50/80">
                                    <tr>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('No. Kuitansi') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Tanggal') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Santri') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Nominal') }}</th>
                                        <th class="px-4 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase">{{ __('Catatan') }}</th>
                                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-600 uppercase">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($riwayat as $item)
                                        <tr class="hover:bg-gray-50/60 transition">
                                            <td class="px-4 py-3.5 text-xs font-bold text-gray-900 whitespace-nowrap">{{ $item->no_kuitansi }}</td>
                                            <td class="px-4 py-3.5 text-xs text-gray-600 whitespace-nowrap">{{ $item->tanggal_infak?->format('d/m/Y') }}</td>
                                            <td class="px-4 py-3.5 text-xs">
                                                <div class="font-semibold text-gray-900">{{ $item->santri?->nama_lengkap ?? '-' }}</div>
                                                <div class="text-[11px] text-gray-400">{{ $item->santri?->nis ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3.5 text-xs font-bold text-emerald-700 whitespace-nowrap">
                                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3.5 text-xs text-gray-600">{{ $item->catatan ?: 'Infaq Umum' }}</td>
                                            <td class="px-4 py-3.5 text-xs text-center whitespace-nowrap">
                                                <div class="inline-flex items-center gap-1.5">
                                                    <a href="{{ route('infak.kuitansi', $item) }}"
                                                       class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition">
                                                        {{ __('Cetak Kuitansi') }}
                                                    </a>
                                                    <a href="{{ route('infak.kuitansi', ['infak' => $item, 'download' => 1]) }}"
                                                       class="inline-flex items-center rounded-lg bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100 transition">
                                                        {{ __('Unduh') }}
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-12 text-center text-xs text-gray-500">
                                                {{ __('Belum ada infak yang dicatat.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-6 py-4 bg-gray-50/50">
                            <p class="text-xs text-gray-500">
                                {{ __('Menampilkan :dari - :sampai dari :total data', [
                                    'dari' => $riwayat->firstItem() ?? 0,
                                    'sampai' => $riwayat->lastItem() ?? 0,
                                    'total' => $riwayat->total(),
                                ]) }}
                            </p>
                            {{ $riwayat->links() }}
                        </div>
                    </div>
                </div>

                <!-- Panel Kanan: Ringkasan Infaq Bulanan & Bar Breakdown -->
                <div class="space-y-6">
                    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                            </div>
                            <h3 class="font-bold text-gray-900">{{ __('Ringkasan Infaq') }}</h3>
                        </div>

                        <dl class="mt-4 space-y-3 text-xs">
                            <div class="flex justify-between items-center py-1">
                                <dt class="text-gray-500">{{ __('Total Terkumpul') }}</dt>
                                <dd class="font-bold text-emerald-700">Rp {{ number_format($ringkasan['terkumpul'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between items-center py-1">
                                <dt class="text-gray-500">{{ __('Jumlah Transaksi') }}</dt>
                                <dd class="font-bold text-gray-900">{{ $ringkasan['transaksi'] }}</dd>
                            </div>
                            <div class="flex justify-between items-center border-t border-gray-100 pt-3">
                                <dt class="font-semibold text-gray-700">{{ __('Belum Berinfaq') }}</dt>
                                <dd class="font-bold text-rose-600">{{ $ringkasan['belumBerinfaq'] }} {{ __('santri') }}</dd>
                            </div>
                        </dl>

                        <!-- Visual Breakdown Kategori Infaq -->
                        <div class="mt-5 pt-4 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-700 mb-2">Sebaran Kategori Infaq</p>
                            <div class="space-y-2.5">
                                <div>
                                    <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                                        <span class="font-medium text-emerald-800">Infaq Umum</span>
                                        <span class="font-bold text-gray-700">50%</span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
                                        <div class="h-full bg-emerald-600 rounded-full" style="width: 50%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                                        <span class="font-medium text-amber-700">Infaq Jumat</span>
                                        <span class="font-bold text-gray-700">30%</span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
                                        <div class="h-full bg-amber-400 rounded-full" style="width: 30%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[11px] text-gray-500 mb-1">
                                        <span class="font-medium text-sky-700">Infaq Kegiatan</span>
                                        <span class="font-bold text-gray-700">20%</span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
                                        <div class="h-full bg-sky-500 rounded-full" style="width: 20%"></div>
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
                        <p class="mt-4 text-xs text-gray-600 leading-relaxed">
                            {{ __('Setiap transaksi infak mendapat nomor kuitansi satu seri dengan pembayaran SPP dan dapat dicetak langsung.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
