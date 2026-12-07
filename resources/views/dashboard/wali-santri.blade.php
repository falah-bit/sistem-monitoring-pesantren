<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Wali Santri') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Ringkasan perkembangan hafalan, kehadiran, kedisiplinan, dan administrasi ananda.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-8 lg:px-10 space-y-6">

            <!-- Banner Sambutan & Tanggal (Sesuai Gaya Kotak-Kotak Role Lain) -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 flex flex-wrap items-center gap-2">
                        <span>Assalamu’alaikum, Bpk/Ibu {{ auth()->user()->nama }}</span>
                        <span class="text-2xl" role="img" aria-label="wave">👋</span>
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ __('Selamat datang di Sistem Manajemen Monitoring Pondok Pesantren Hamalatul Quran') }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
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

                    <a href="{{ route('portal-wali.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>{{ __('Portal Anak') }}</span>
                    </a>
                </div>
            </div>

            <!-- 4 Kartu Metrik KPI (Kotak-Kotak) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- 1. Ananda Terdaftar -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Ananda Terdaftar') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['jumlahAnak'] ?? 0 }}</p>
                        <p class="text-[11px] text-gray-400">{{ __('santri binaan') }}</p>
                    </div>
                </div>

                <!-- 2. Total Setoran Hafalan -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#ecfdf5] text-emerald-800">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Total Setoran') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $data['totalSetoran'] ?? 0 }}</p>
                        <p class="text-[11px] text-gray-400">{{ $data['totalAyat'] ?? 0 }} {{ __('ayat tercatat') }}</p>
                    </div>
                </div>

                <!-- 3. Rata-rata Kehadiran -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#f0fdf4] text-emerald-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Kehadiran') }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($data['rataKehadiran'] ?? 0, 1, ',', '.') }}%</p>
                        <p class="text-[11px] text-gray-400">{{ $data['hadir'] ?? 0 }} / {{ $data['totalAbsensi'] ?? 0 }} {{ __('hadir') }}</p>
                    </div>
                </div>

                <!-- 4. Sisa Tagihan SPP -->
                <div class="flex items-center gap-4 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow transition">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#fffbeb] text-amber-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ __('Sisa Tagihan SPP') }}</p>
                        <p class="text-xl font-black text-gray-900 mt-0.5">Rp{{ number_format($data['totalSisaTagihan'] ?? 0, 0, ',', '.') }}</p>
                        <p class="text-[11px] text-gray-400">{{ __('akumulasi tagihan') }}</p>
                    </div>
                </div>
            </div>

            @if ($data['anak']->isEmpty())
                <div class="rounded-2xl bg-white border border-gray-100 p-8 text-center text-sm text-gray-500 shadow-sm">
                    <svg class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <p class="font-medium text-gray-700">{{ __('Belum ada data santri yang terhubung dengan akun Anda. Hubungi admin pesantren.') }}</p>
                </div>
            @else
                <!-- Ringkasan Cepat Ananda -->
                <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <div class="flex items-center justify-between bg-emerald-900 px-6 py-4 text-white">
                        <div class="flex items-center gap-2.5">
                            <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <div>
                                <h4 class="text-sm font-bold tracking-wide">{{ __('Ringkasan Ananda') }}</h4>
                                <span class="text-[11px] text-emerald-300">{{ __('Data bersifat hanya-baca (read-only)') }}</span>
                            </div>
                        </div>
                        <a href="{{ route('portal-wali.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-200 hover:text-white transition">
                            <span>{{ __('Lihat Detail Lengkap') }}</span>
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($data['anak'] as $item)
                            <div class="rounded-xl border-l-4 border-emerald-600 bg-emerald-50/40 p-4 border border-emerald-100 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white font-bold text-sm">
                                        {{ strtoupper(substr($item['nama'], 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h5 class="text-sm font-bold text-gray-900 truncate">{{ $item['nama'] }}</h5>
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            NIS: {{ $item['nis'] }} &middot; {{ $item['kelas'] }}
                                        </p>
                                        <div class="mt-2 flex flex-wrap gap-2 text-[11px]">
                                            <span class="inline-flex items-center rounded bg-white px-2 py-0.5 font-semibold text-emerald-800 border border-emerald-200">
                                                {{ $item['total_setoran'] }} {{ __('Setoran') }} ({{ $item['total_ayat'] }} {{ __('Ayat') }})
                                            </span>
                                            <span class="inline-flex items-center rounded bg-white px-2 py-0.5 font-semibold text-sky-800 border border-sky-200">
                                                {{ __('Hadir') }}: {{ number_format($item['persentase_hadir'], 1, ',', '.') }}%
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">{{ __('Sisa SPP') }}</p>
                                    <p class="text-sm font-bold {{ $item['total_sisa_tagihan'] > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                                        Rp{{ number_format($item['total_sisa_tagihan'], 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Konten Utama 2 Kolom -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- Kolom Kiri: Setoran & Kehadiran Terbaru Ananda (2 kolom) -->
                    <div class="lg:col-span-2 space-y-6">

                        <!-- Setoran Hafalan Terbaru Ananda -->
                        <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                            <div class="flex items-center justify-between bg-emerald-900 px-6 py-4 text-white">
                                <div class="flex items-center gap-2.5">
                                    <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    <h4 class="text-sm font-bold tracking-wide">{{ __('Setoran Hafalan Terbaru') }}</h4>
                                </div>
                                <a href="{{ route('portal-wali.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-200 hover:text-white transition">
                                    <span>{{ __('Portal Anak') }}</span>
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                            <th class="px-5 py-3.5">{{ __('Nama Santri') }}</th>
                                            <th class="px-4 py-3.5">{{ __('Surah & Ayat') }}</th>
                                            <th class="px-4 py-3.5 text-center">{{ __('Jumlah') }}</th>
                                            <th class="px-4 py-3.5 text-center">{{ __('Jenis') }}</th>
                                            <th class="px-5 py-3.5 text-right">{{ __('Tanggal') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 text-xs">
                                        @forelse ($data['setoranTerbaru'] as $setoran)
                                            <tr class="hover:bg-emerald-50/30 transition">
                                                <td class="px-5 py-3 font-medium text-gray-900">
                                                    <div class="flex items-center gap-3">
                                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                                                            {{ strtoupper(substr($setoran->santri?->nama_lengkap ?? 'S', 0, 2)) }}
                                                        </div>
                                                        <div>
                                                            <span class="font-bold text-gray-900">{{ $setoran->santri?->nama_lengkap ?? '-' }}</span>
                                                            <span class="block text-[11px] text-gray-400">{{ $setoran->santri?->kelas?->nama_kelas ?? '-' }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 text-gray-800 font-medium">
                                                    {{ $setoran->rincian_ayat }}
                                                </td>
                                                <td class="px-4 py-3 text-center text-gray-600">
                                                    {{ $setoran->jumlah_ayat_terhitung }} {{ __('Ayat') }}
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <span class="inline-flex items-center rounded bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800 border border-emerald-200">
                                                        {{ $setoran->jenis }}
                                                    </span>
                                                </td>
                                                <td class="px-5 py-3 text-right text-gray-500 font-medium whitespace-nowrap">
                                                    {{ $setoran->tanggal?->translatedFormat('d M Y') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                                                    {{ __('Belum ada catatan setoran hafalan terbaru.') }}
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Kehadiran Terbaru Ananda -->
                        <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                            <div class="flex items-center justify-between bg-emerald-900 px-6 py-4 text-white">
                                <div class="flex items-center gap-2.5">
                                    <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                    <h4 class="text-sm font-bold tracking-wide">{{ __('Kehadiran Terbaru') }}</h4>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                            <th class="px-5 py-3.5">{{ __('Nama Santri') }}</th>
                                            <th class="px-4 py-3.5 text-center">{{ __('Status') }}</th>
                                            <th class="px-4 py-3.5">{{ __('Catatan') }}</th>
                                            <th class="px-5 py-3.5 text-right">{{ __('Tanggal') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 text-xs">
                                        @forelse ($data['absensiTerbaru'] as $absen)
                                            @php
                                                $statusAbsen = \App\Enums\StatusAbsensi::tryFrom((string) $absen->status);
                                                $badgeAbsen = match ((string) $absen->status) {
                                                    'HADIR' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                    'IZIN' => 'bg-sky-50 text-sky-800 border-sky-200',
                                                    'SAKIT' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                    default => 'bg-rose-50 text-rose-800 border-rose-200',
                                                };
                                            @endphp
                                            <tr class="hover:bg-emerald-50/30 transition">
                                                <td class="px-5 py-3 font-bold text-gray-900">
                                                    {{ $absen->santri?->nama_lengkap ?? '-' }}
                                                    <span class="block text-[11px] font-normal text-gray-400">{{ $absen->santri?->kelas?->nama_kelas ?? '-' }}</span>
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeAbsen }}">
                                                        {{ $statusAbsen?->label() ?? $absen->status }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-gray-600">{{ $absen->catatan ?: '-' }}</td>
                                                <td class="px-5 py-3 text-right text-gray-500 font-medium whitespace-nowrap">
                                                    {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                                                    {{ __('Belum ada catatan absensi terbaru.') }}
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Pelanggaran Terbaru & Akses Cepat (1 kolom) -->
                    <div class="space-y-6">

                        <!-- Catatan Pelanggaran Terbaru -->
                        <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                            <div class="flex items-center justify-between bg-emerald-900 px-6 py-4 text-white">
                                <div class="flex items-center gap-2.5">
                                    <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <h4 class="text-sm font-bold tracking-wide">{{ __('Catatan Pelanggaran') }}</h4>
                                </div>
                                <a href="{{ route('pelanggaran.index') }}" class="text-xs font-semibold text-emerald-200 hover:text-white transition">
                                    {{ __('Lihat Semua') }} →
                                </a>
                            </div>

                            <div class="p-4 divide-y divide-gray-100">
                                @forelse ($data['pelanggaranTerbaru'] as $pelanggaran)
                                    @php
                                        $statusPlg = \App\Enums\StatusTindakLanjut::tryFrom((string) $pelanggaran->status);
                                    @endphp
                                    <div class="py-3.5 first:pt-1 last:pb-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <h5 class="text-xs font-bold text-gray-900">{{ $pelanggaran->santri?->nama_lengkap ?? '-' }}</h5>
                                            <span class="inline-flex items-center rounded-lg bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-800 border border-amber-200">
                                                {{ $statusPlg?->label() ?? $pelanggaran->status }}
                                            </span>
                                        </div>
                                        <p class="text-xs font-medium text-gray-700 mt-1">{{ $pelanggaran->kategori }}</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">
                                            {{ \Carbon\Carbon::parse($pelanggaran->tanggal)->translatedFormat('d M Y') }}
                                        </p>
                                    </div>
                                @empty
                                    <div class="text-center py-6 text-xs text-gray-400">
                                        {{ __('Alhamdulillah, tidak ada catatan pelanggaran untuk ananda.') }}
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Akses Cepat -->
                        <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                            <div class="flex items-center gap-2.5 bg-emerald-900 px-6 py-4 text-white">
                                <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <h4 class="text-sm font-bold tracking-wide">{{ __('Akses Cepat') }}</h4>
                            </div>

                            <div class="p-5 space-y-3">
                                <a href="{{ route('portal-wali.index') }}"
                                   class="group flex items-center gap-4 rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 hover:bg-emerald-100/70 hover:border-emerald-300 transition">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm shadow-emerald-700/20 group-hover:scale-105 transition">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-bold text-gray-900 group-hover:text-emerald-950">{{ __('Portal Anak') }}</h5>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ __('Rincian hafalan, kehadiran, dan SPP') }}</p>
                                    </div>
                                </a>

                                <a href="{{ route('pelanggaran.index') }}"
                                   class="group flex items-center gap-4 rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 hover:bg-emerald-100/70 hover:border-emerald-300 transition">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm shadow-emerald-700/20 group-hover:scale-105 transition">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-bold text-gray-900 group-hover:text-emerald-950">{{ __('Riwayat Pelanggaran') }}</h5>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ __('Pantau kedisiplinan dan pembinaan') }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
