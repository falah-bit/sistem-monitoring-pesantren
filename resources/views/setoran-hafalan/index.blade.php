<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Setoran Hafalan Santri') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Kelola dan catat kemajuan hafalan Al-Qur\'an santri bimbingan Anda.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8"
         x-data="{
             modalOpen: false,
             activeSantriId: null,
             activeSantriNama: '',
             activeSantriKelas: '',
             openModal(id, nama, kelas) {
                 this.activeSantriId = id;
                 this.activeSantriNama = nama;
                 this.activeSantriKelas = kelas;
                 this.modalOpen = true;
             },
             closeModal() {
                 this.modalOpen = false;
                 this.activeSantriId = null;
             }
         }">
        <div class="w-full px-4 sm:px-8 lg:px-10 space-y-6">

            @if (session('success'))
                <div class="flex items-center gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-sm font-semibold text-emerald-800 shadow-sm">
                    <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Banner Setoran Hafalan -->
            <div class="relative overflow-hidden rounded-2xl bg-white border border-emerald-100 p-6 sm:p-7 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-white shadow-md shadow-emerald-800/20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-emerald-950">
                            {{ __('Setoran Hafalan') }}
                        </h3>
                        <p class="text-sm text-emerald-700/90 mt-0.5">
                            {{ __('Catatan ziyadah dan muroja\'ah seluruh santri di kelas binaan Anda.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tabel Setoran Hafalan Seluruh Santri Binaan -->
            <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                <!-- Header Tabel -->
                <div class="flex items-center justify-between bg-emerald-900 px-6 py-4 text-white">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <h4 class="text-sm font-bold tracking-wide">{{ __('Setoran Hafalan') }}</h4>
                    </div>
                    <span class="text-xs text-emerald-200">
                        {{ __('Total :count santri bimbingan', ['count' => $santri->total()]) }}
                    </span>
                </div>

                <!-- Table Content -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                <th class="px-5 py-3.5 text-center w-12">{{ __('No') }}</th>
                                <th class="px-5 py-3.5">{{ __('NIS') }}</th>
                                <th class="px-5 py-3.5">{{ __('Nama Santri') }}</th>
                                <th class="px-5 py-3.5">{{ __('Kelas') }}</th>
                                <th class="px-5 py-3.5 text-center">{{ __('Total Setoran') }}</th>
                                <th class="px-5 py-3.5">{{ __('Setoran Terakhir') }}</th>
                                <th class="px-5 py-3.5 text-right">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($santri as $idx => $s)
                                @php
                                    $lastSetoran = $s->setoranHafalan->first();
                                @endphp
                                <tr class="hover:bg-emerald-50/20 transition">
                                    <td class="px-5 py-3.5 text-center font-medium text-gray-400">
                                        {{ $santri->firstItem() + $idx }}
                                    </td>
                                    <td class="px-5 py-3.5 font-mono text-gray-600 font-medium">
                                        {{ $s->nis }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                                                {{ strtoupper(substr($s->nama_lengkap, 0, 2)) }}
                                            </div>
                                            <span class="font-bold text-gray-900">{{ $s->nama_lengkap }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-600 font-medium">
                                        {{ $s->kelas?->nama_kelas ?? '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        <span class="font-bold text-gray-800">{{ $s->setoranHafalan->count() }}</span>
                                        <span class="text-gray-400 block text-[10px]">{{ $s->rekapHafalan?->total_ayat ?? 0 }} ayat</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-600">
                                        @if ($lastSetoran)
                                            <div class="font-bold text-gray-800">
                                                @if ($lastSetoran->surah_mulai && $lastSetoran->surah_selesai && $lastSetoran->surah_mulai !== $lastSetoran->surah_selesai)
                                                    {{ $lastSetoran->surah_mulai }} ({{ $lastSetoran->ayat_mulai }}) – {{ $lastSetoran->surah_selesai }} ({{ $lastSetoran->ayat_selesai }})
                                                @else
                                                    {{ $lastSetoran->surah }} ({{ $lastSetoran->ayat_mulai }}-{{ $lastSetoran->ayat_selesai }})
                                                @endif
                                            </div>
                                            <div class="text-[11px] text-gray-400">
                                                {{ $lastSetoran->tanggal?->translatedFormat('d M Y') }} &middot; {{ $lastSetoran->jenis }}
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic">{{ __('Belum setor') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-2">
                                            <!-- Tombol Kecil Riwayat -->
                                            <button type="button"
                                                    @click="openModal({{ $s->id }}, '{{ addslashes($s->nama_lengkap) }}', '{{ addslashes($s->kelas?->nama_kelas ?? '-') }}')"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800 shadow-sm transition"
                                                    title="{{ __('Lihat Riwayat Setoran') }}">
                                                <svg class="h-3.5 w-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>{{ __('Riwayat') }}</span>
                                            </button>

                                            <!-- Opsi Tambah Setoran -->
                                            <a href="{{ route('setoran-hafalan.create', ['santri_id' => $s->id]) }}"
                                               class="inline-flex items-center gap-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white px-3 py-1.5 text-xs font-semibold shadow-sm transition">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                                <span>{{ __('+ Tambah Setoran') }}</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                        {{ __('Belum ada santri di kelas bimbingan Anda.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($santri->hasPages())
                    <div class="border-t border-gray-100 p-4">
                        {{ $santri->links() }}
                    </div>
                @endif
            </div>

        </div>

        <!-- Modal Riwayat Setoran Hafalan -->
        <div x-show="modalOpen"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                <!-- Backdrop -->
                <div x-show="modalOpen"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click="closeModal()"
                     class="fixed inset-0 bg-gray-900/50 backdrop-blur-xs transition-opacity"></div>

                <!-- Modal Dialog -->
                <div x-show="modalOpen"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-3xl">

                    <!-- Modal Header -->
                    <div class="flex items-center justify-between border-b border-gray-100 bg-emerald-900 px-6 py-4 text-white">
                        <div class="flex items-center gap-2.5">
                            <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-bold tracking-wide text-white">{{ __('Riwayat Setoran Hafalan') }}</h3>
                                <p class="text-xs text-emerald-200 mt-0.5">
                                    <span x-text="activeSantriNama"></span> &middot; <span x-text="activeSantriKelas"></span>
                                </p>
                            </div>
                        </div>
                        <button type="button" @click="closeModal()" class="rounded-lg p-1 text-emerald-300 hover:text-white hover:bg-emerald-800 transition">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Content (Riwayat per Santri) -->
                    <div class="p-6">
                        @foreach ($santri as $s)
                            <div x-show="activeSantriId === {{ $s->id }}">
                                @if ($s->setoranHafalan->count() > 0)
                                    <div class="overflow-x-auto max-h-96">
                                        <table class="w-full text-left border-collapse text-xs">
                                            <thead>
                                                <tr class="border-b border-gray-100 bg-gray-50 text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                                    <th class="px-4 py-2.5">{{ __('Tanggal') }}</th>
                                                    <th class="px-4 py-2.5">{{ __('Surah') }}</th>
                                                    <th class="px-3 py-2.5 text-center">{{ __('Ayat') }}</th>
                                                    <th class="px-3 py-2.5 text-center">{{ __('Jenis') }}</th>
                                                    <th class="px-4 py-2.5">{{ __('Catatan') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                @foreach ($s->setoranHafalan as $item)
                                                    <tr class="hover:bg-emerald-50/20 transition">
                                                        <td class="px-4 py-2.5 text-gray-600 font-medium whitespace-nowrap">{{ $item->tanggal?->translatedFormat('d/m/Y') }}</td>
                                                        <td class="px-4 py-2.5 font-bold text-gray-800">
                                                            @if ($item->surah_mulai && $item->surah_selesai && $item->surah_mulai !== $item->surah_selesai)
                                                                {{ $item->surah_mulai }} – {{ $item->surah_selesai }}
                                                            @else
                                                                {{ $item->surah }}
                                                            @endif
                                                        </td>
                                                        <td class="px-3 py-2.5 text-center font-mono text-gray-700">
                                                            @if ($item->surah_mulai && $item->surah_selesai && $item->surah_mulai !== $item->surah_selesai)
                                                                {{ $item->ayat_mulai }} s.d. {{ $item->ayat_selesai }}
                                                            @else
                                                                {{ $item->ayat_mulai }} – {{ $item->ayat_selesai }}
                                                            @endif
                                                        </td>
                                                        <td class="px-3 py-2.5 text-center">
                                                            <span class="inline-flex items-center rounded bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 border border-emerald-200">
                                                                {{ $item->jenis }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-2.5 text-gray-500">{{ $item->catatan ?: '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="py-8 text-center text-xs text-gray-400">
                                        <p>{{ __('Belum ada riwayat setoran hafalan untuk santri ini.') }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Modal Footer -->
                    <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-xs text-gray-400">Sistem Monitoring Pesantren</span>
                        <button type="button" @click="closeModal()" class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                            {{ __('Tutup') }}
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
