<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Santri') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Kelola dan pantau data seluruh santri pondok.') }}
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

            <!-- Breadcrumb & Tombol Aksi Atas -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <nav class="flex items-center gap-2 text-xs text-gray-500" aria-label="{{ __('Breadcrumb') }}">
                    <a href="{{ route('dashboard.santri') }}" class="text-emerald-700 hover:underline flex items-center gap-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                    <span>/</span>
                    <span class="font-medium text-gray-700">{{ __('Data Santri') }}</span>
                    <span>/</span>
                    <span class="text-gray-400">{{ __('Daftar Santri') }}</span>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('rekap.otomatis.export') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-emerald-300 bg-white px-4 py-2 text-xs font-semibold text-emerald-800 shadow-sm hover:bg-emerald-50 transition">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        {{ __('Export Excel') }}
                    </a>
                    <a href="{{ route('santri.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        {{ __('Tambah Santri') }}
                    </a>
                </div>
            </div>

            <!-- 4 Metrics Cards Data Santri -->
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
                                <span class="text-2xl font-bold text-gray-900">{{ $santri->total() }}</span>
                                <span class="text-xs font-semibold text-emerald-600">↑ +2%</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Seluruh santri terdaftar') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Santri Aktif -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-5.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Santri Aktif') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $statistik['AKTIF'] ?? 0 }}</span>
                                <span class="text-xs font-semibold text-emerald-600">↑ +1%</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Status aktif saat ini') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Santri Nonaktif / Cuti -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Santri Nonaktif') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $statistik['NONAKTIF'] ?? 0 }}</span>
                                <span class="text-xs font-semibold text-gray-400">- 0%</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Memiliki riwayat, tidak dihapus') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Santri Lulus -->
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-purple-50 text-purple-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-gray-500">{{ __('Santri Lulus') }}</p>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-gray-900">{{ $statistik['LULUS'] ?? 0 }}</span>
                                <span class="text-xs font-semibold text-emerald-600">↑ +0%</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-400 truncate">{{ __('Disimpan selamanya') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Panel -->
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 p-3 text-sm text-red-800">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="GET" action="{{ route('santri.index') }}" class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[220px]">
                        <svg class="pointer-events-none absolute inset-y-0 start-0 ms-3.5 h-4 w-4 my-auto text-gray-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.15 10.15Z" />
                        </svg>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $keyword }}"
                            placeholder="{{ __('Cari nama santri, NIS, atau kelas...') }}"
                            class="block w-full rounded-xl border-gray-200 py-2.5 ps-10 pe-3 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 placeholder:text-gray-400"
                        />
                    </div>

                    <div class="w-full sm:w-40">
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

                    <div class="w-full sm:w-40">
                        <select id="status" name="status"
                                class="block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                            <option value="">{{ __('Semua Status') }}</option>
                            @foreach ($statuses as $item)
                                <option value="{{ $item->value }}" @selected(($filter['status'] ?? '') === $item->value)>
                                    {{ $item->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full sm:w-44">
                        <select id="tahun_ajaran" name="tahun_ajaran"
                                class="block w-full rounded-xl border-gray-200 py-2.5 text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                            <option value="">{{ __('Tahun Ajaran') }}</option>
                            @foreach ($tahunAjaran as $item)
                                <option value="{{ $item }}" @selected(($filter['tahun_ajaran'] ?? '') === $item)>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-800 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        {{ __('Filter') }}
                    </button>

                    @if ($keyword !== '' || ($filter['kelas_id'] ?? '') !== '' || ($filter['status'] ?? '') !== '' || ($filter['tahun_ajaran'] ?? '') !== '')
                        <a href="{{ route('santri.index') }}"
                           class="text-xs text-gray-500 hover:text-emerald-700 underline px-2">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </form>
            </div>

            <!-- Tabel Data Santri -->
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                    <h3 class="font-bold text-gray-900">{{ __('Daftar Santri') }}</h3>
                    <span class="text-xs text-gray-400">Total: {{ $santri->total() }} Santri</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-start">
                        <thead class="bg-gray-50/80">
                            <tr>
                                <th class="px-5 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ __('No') }}</th>
                                <th class="px-5 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ __('Foto') }}</th>
                                <th class="px-5 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ __('Nama Santri') }}</th>
                                <th class="px-5 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ __('NIS') }}</th>
                                <th class="px-5 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ __('Kelas') }}</th>
                                <th class="px-5 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ __('Status') }}</th>
                                <th class="px-5 py-3.5 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ __('Tanggal Masuk') }}</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($santri as $item)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="px-5 py-4 text-xs font-medium text-gray-500">{{ $santri->firstItem() + $loop->index }}</td>
                                    <td class="px-5 py-4 text-xs">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs uppercase shadow-sm">
                                            {{ substr($item->nama_lengkap, 0, 2) }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-xs font-bold text-gray-900">{{ $item->nama_lengkap }}</td>
                                    <td class="px-5 py-4 text-xs font-medium text-gray-600">{{ $item->nis }}</td>
                                    <td class="px-5 py-4 text-xs">
                                        <span class="inline-flex items-center rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-800 border border-emerald-100">
                                            {{ $item->kelas?->nama_kelas ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs">
                                        @php
                                            $st = strtoupper($item->status instanceof \App\Enums\StatusSantri ? $item->status->value : $item->status);
                                        @endphp
                                        @if ($st === 'AKTIF')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 border border-emerald-100">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                {{ __('Aktif') }}
                                            </span>
                                        @elseif ($st === 'LULUS')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700 border border-purple-100">
                                                <span class="h-1.5 w-1.5 rounded-full bg-purple-500"></span>
                                                {{ __('Lulus') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 border border-amber-100">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                {{ __('Cuti / Nonaktif') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-xs text-gray-600">{{ $item->created_at?->format('d M Y') ?? '-' }}</td>
                                    <td class="px-5 py-4 text-xs text-center">
                                        <div class="inline-flex items-center justify-center gap-1.5">
                                            <a href="{{ route('spp.show', $item) }}"
                                               title="{{ __('Detail / SPP') }}"
                                               class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </a>
                                            <a href="{{ route('santri.edit', $item) }}"
                                               title="{{ __('Ubah') }}"
                                               class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-600 hover:text-white transition">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                            </a>
                                            <form method="POST" action="{{ route('santri.destroy', $item) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus santri ini? Data dengan riwayat akan dinonaktifkan, bukan dihapus permanen.');"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        title="{{ __('Hapus') }}"
                                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center text-xs text-gray-500">
                                        {{ __('Belum ada data santri.') }}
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
        </div>
    </div>
</x-app-layout>
