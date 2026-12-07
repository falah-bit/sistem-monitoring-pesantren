<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pelanggaran dan Tindak Lanjut') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Catat dan pantau kedisiplinan serta tindak lanjut pembinaan santri.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-6 sm:px-8 lg:px-10 space-y-6">

            @if (session('success'))
                <div class="flex items-center gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-sm font-semibold text-emerald-800 shadow-sm">
                    <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Banner Header Islami dengan Tombol Catat Pelanggaran Hijau -->
            <div class="relative overflow-hidden rounded-2xl bg-white border border-emerald-100 p-6 sm:p-7 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-white shadow-md shadow-emerald-800/20">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-emerald-950">
                                {{ __('Pelanggaran dan Tindak Lanjut') }}
                            </h3>
                            <p class="text-sm text-emerald-700/90 mt-0.5">
                                {{ __('Kelola catatan kedisiplinan dan proses pembinaan santri binaan.') }}
                            </p>
                        </div>
                    </div>

                    @if ($bisaTulis)
                        <div>
                            <a href="{{ route('pelanggaran.create') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
                                <span>{{ __('Catat Pelanggaran') }}</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 3 Kartu Ringkasan Status Tindak Lanjut -->
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach ($statusOptions as $option)
                    @php
                        $warna = match ($option->value) {
                            'SELESAI' => ['bg' => 'bg-[#ecfdf5]', 'text' => 'text-emerald-800', 'badge' => 'bg-emerald-50 text-emerald-800'],
                            'DITINDAKLANJUTI' => ['bg' => 'bg-[#f0f9ff]', 'text' => 'text-sky-700', 'badge' => 'bg-sky-50 text-sky-800'],
                            default => ['bg' => 'bg-[#fffbeb]', 'text' => 'text-amber-700', 'badge' => 'bg-amber-50 text-amber-800'],
                        };
                    @endphp
                    <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $warna['bg'] }} {{ $warna['text'] }}">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ $option->label() }}</p>
                            <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $ringkasan[$option->value] ?? 0 }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Form Filter Pencarian, Tingkat, dan Status -->
            <div class="bg-white border border-gray-100 rounded-2xl p-5 sm:p-6 shadow-sm">
                <form method="GET" action="{{ route('pelanggaran.index') }}" class="grid gap-4 sm:grid-cols-4 items-end">
                    <div>
                        <label for="q" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Cari Santri') }}</label>
                        <input id="q" name="q" type="text"
                               value="{{ $filter['q'] ?? '' }}" placeholder="{{ __('Nama atau NIS') }}"
                               class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600 font-medium" />
                    </div>

                    <div>
                        <label for="tingkat" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Tingkat') }}</label>
                        <select id="tingkat" name="tingkat"
                                class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                            <option value="">-- {{ __('Semua') }} --</option>
                            @foreach ($tingkatOptions as $option)
                                <option value="{{ $option->value }}" @selected(($filter['tingkat'] ?? '') === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Status Tindak Lanjut') }}</label>
                        <select id="status" name="status"
                                class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                            <option value="">-- {{ __('Semua') }} --</option>
                            @foreach ($statusOptions as $option)
                                <option value="{{ $option->value }}" @selected(($filter['status'] ?? '') === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-sm transition">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                            <span>{{ __('Filter') }}</span>
                        </button>
                        <a href="{{ route('pelanggaran.index') }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabel Data Pelanggaran -->
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                <th class="px-5 py-3.5">{{ __('Tanggal') }}</th>
                                <th class="px-5 py-3.5">{{ __('Santri') }}</th>
                                <th class="px-4 py-3.5">{{ __('Kategori') }}</th>
                                <th class="px-4 py-3.5 text-center">{{ __('Tingkat') }}</th>
                                <th class="px-5 py-3.5">{{ __('Deskripsi') }}</th>
                                <th class="px-4 py-3.5 text-center">{{ __('Status') }}</th>
                                <th class="px-5 py-3.5">{{ __('Tindak Lanjut') }}</th>
                                @if ($bisaTulis)
                                    <th class="px-5 py-3.5 text-center">{{ __('Aksi') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($pelanggaran as $item)
                                @php
                                    $statusEnum = \App\Enums\StatusTindakLanjut::tryFrom($item->status);
                                    $badgeStatus = match ($item->status) {
                                        'SELESAI' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'DITINDAKLANJUTI' => 'bg-sky-50 text-sky-800 border-sky-200',
                                        default => 'bg-amber-50 text-amber-800 border-amber-200',
                                    };
                                    $tingkatEnum = \App\Enums\TingkatPelanggaran::tryFrom($item->tingkat);
                                    $badgeTingkat = match ($item->tingkat) {
                                        'BERAT' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        'SEDANG' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        default => 'bg-gray-100 text-gray-700 border-gray-200',
                                    };
                                @endphp
                                <tr class="hover:bg-emerald-50/20 transition">
                                    <td class="px-5 py-3.5 whitespace-nowrap text-gray-600 font-medium">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-5 py-3.5 font-bold text-gray-900">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                                                {{ strtoupper(substr($item->santri?->nama_lengkap ?? 'S', 0, 2)) }}
                                            </div>
                                            <div>
                                                <span>{{ $item->santri?->nama_lengkap ?? '-' }}</span>
                                                <span class="block text-[11px] font-normal text-gray-500">({{ $item->santri?->nis ?? '-' }})</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-gray-800 font-medium">{{ $item->kategori }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeTingkat }}">
                                            {{ $tingkatEnum?->label() ?? $item->tingkat }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-700 max-w-xs truncate">{{ $item->deskripsi }}</td>
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeStatus }}">
                                            {{ $statusEnum?->label() ?? $item->status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $item->tindak_lanjut ?: '-' }}</td>
                                    @if ($bisaTulis)
                                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('pelanggaran.edit', $item) }}"
                                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                    {{ __('Tindak Lanjut') }}
                                                </a>
                                                <form method="POST" action="{{ route('pelanggaran.destroy', $item) }}" class="inline"
                                                      onsubmit="return confirm('{{ __('Hapus catatan pelanggaran ini?') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                        {{ __('Hapus') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $bisaTulis ? 8 : 7 }}" class="px-6 py-8 text-center text-gray-400">
                                        {{ __('Belum ada pelanggaran yang cocok dengan filter.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($pelanggaran->hasPages())
                    <div class="p-4 border-t border-gray-100 bg-[#f8faf9]">{{ $pelanggaran->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>