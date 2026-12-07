<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Absensi Harian Santri') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Catat dan pantau kehadiran santri setiap hari untuk memantau kedisiplinan dan keaktifan.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-8 lg:px-10 space-y-6">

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
                    <div class="font-bold mb-1">{{ __('Terjadi kesalahan validasi:') }}</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Banner Header Islami -->
            <div class="relative overflow-hidden rounded-2xl bg-white border border-emerald-100 p-6 sm:p-7 shadow-sm">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-white shadow-md shadow-emerald-800/20">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-emerald-950">
                                {{ __('Absensi Harian Santri') }}
                            </h3>
                            <p class="text-sm text-emerald-700/90 mt-0.5">
                                {{ __('Catat kehadiran santri setiap hari untuk memantau kedisiplinan dan keaktifan mereka.') }}
                            </p>
                        </div>
                    </div>

                    <!-- Tanggal Masehi & Hijriah -->
                    <div class="flex items-center gap-3 bg-emerald-50/70 border border-emerald-200/60 rounded-2xl px-4 py-3 shrink-0">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-800 text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-emerald-950">{{ now()->translatedFormat('l, d F Y') }}</p>
                            <p class="text-[11px] text-emerald-700/80">{{ now()->format('Y') - 579 }} H (Tahun Hijriah)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Kelas & Tanggal serta Kartu Ringkasan Kehadiran -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
                <!-- Form Pilih Kelas & Tanggal Absensi -->
                <div class="lg:col-span-6 rounded-2xl bg-white border border-gray-100 p-5 shadow-sm flex flex-col justify-center">
                    <form method="GET" action="{{ route('absensi.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        <input type="hidden" name="bulan" value="{{ $selectedBulan }}" />

                        <!-- Dropdown Kelas -->
                        <div class="sm:col-span-5">
                            <label for="filter_kelas_id" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Kelas') }}</label>
                            <select id="filter_kelas_id" name="kelas_id" onchange="this.form.submit()"
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                @if (!auth()->user()->hasRole('guru'))
                                    <option value="">{{ __('Semua Kelas') }}</option>
                                @endif
                                @foreach ($kelasList ?? [] as $kls)
                                    <option value="{{ $kls->id }}" @selected($selectedKelasId == $kls->id)>
                                        {{ $kls->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Input Tanggal Absensi (Format Tampilan Pasti dd/mm/yyyy & Bisa Diklik Langsung untuk Membuka Kalender) -->
                        <div class="sm:col-span-4" x-data="{
                            tampil: '{{ \Carbon\Carbon::parse($selectedTanggal)->format('d/m/Y') }}',
                            ubahTanggal(val) {
                                if (!val) return;
                                let parts = val.split('-');
                                if (parts.length === 3) {
                                    this.tampil = parts[2] + '/' + parts[1] + '/' + parts[0];
                                }
                                this.$el.closest('form').submit();
                            }
                        }">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                {{ __('Tanggal Absensi (dd/mm/yyyy)') }}
                            </label>
                            <div class="relative">
                                <!-- Teks Display dd/mm/yyyy -->
                                <input type="text"
                                       x-model="tampil"
                                       readonly
                                       placeholder="dd/mm/yyyy"
                                       class="w-full rounded-xl border-gray-200 pr-9 text-xs focus:border-emerald-600 focus:ring-emerald-600 font-medium bg-white text-gray-900 pointer-events-none" />

                                <!-- Ikon Kalender -->
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-emerald-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <!-- Native Date Input (Transparan menutupi seluruh wadah, klik di mana saja langsung membuka kalender) -->
                                <input type="date"
                                       name="tanggal"
                                       value="{{ $selectedTanggal }}"
                                       @change="ubahTanggal($event.target.value)"
                                       onclick="this.showPicker && this.showPicker()"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       title="{{ __('Pilih Tanggal Absensi (dd/mm/yyyy)') }}" />
                            </div>
                        </div>

                        <!-- Tombol Tampilkan -->
                        <div class="sm:col-span-3">
                            <button type="submit" class="w-full flex items-center justify-center gap-1.5 px-3 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-sm transition">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>{{ __('Tampilkan') }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- 3 Kartu Metrik Hadir / Izin / Alpha (Kanan: 6 Kolom) -->
                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- Hadir -->
                    <div class="rounded-2xl bg-[#ecfdf5] border border-emerald-200/60 p-4 shadow-sm flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm shadow-emerald-700/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider">{{ __('Hadir') }}</p>
                            <p class="text-xl font-black text-emerald-950 mt-0.5">
                                {{ $kpi['hadir'] ?? 0 }}
                                <span class="text-xs font-semibold text-emerald-700">({{ $kpi['hadir_pct'] ?? 0 }}%)</span>
                            </p>
                        </div>
                    </div>

                    <!-- Izin / Sakit -->
                    <div class="rounded-2xl bg-[#f0f9ff] border border-sky-200/60 p-4 shadow-sm flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-600 text-white shadow-sm shadow-sky-600/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-sky-800 uppercase tracking-wider">{{ __('Izin') }}</p>
                            <p class="text-xl font-black text-sky-950 mt-0.5">
                                {{ $kpi['izin'] ?? 0 }}
                                <span class="text-xs font-semibold text-sky-700">({{ $kpi['izin_pct'] ?? 0 }}%)</span>
                            </p>
                        </div>
                    </div>

                    <!-- Alpha -->
                    <div class="rounded-2xl bg-[#fff1f2] border border-rose-200/60 p-4 shadow-sm flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-600 text-white shadow-sm shadow-rose-600/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-rose-800 uppercase tracking-wider">{{ __('Alpha') }}</p>
                            <p class="text-xl font-black text-rose-950 mt-0.5">
                                {{ $kpi['alpha'] ?? 0 }}
                                <span class="text-xs font-semibold text-rose-700">({{ $kpi['alpha_pct'] ?? 0 }}%)</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LEMBAR PRESENSI HARIAN KELAS (Pilih Hari & Kelas -> Muncul Nama Santri & Pilihan Hadir/Izin/Sakit/Alpa di Samping Kanan) -->
            @role('guru')
                @php
                    $currentKelas = $kelasList->firstWhere('id', $selectedKelasId);
                @endphp
                <div x-data="{
                    tandaiSemua(status) {
                        document.querySelectorAll('.radio-kehadiran-' + status).forEach(el => {
                            el.checked = true;
                            el.dispatchEvent(new Event('change'));
                        });
                    }
                }" class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <!-- Header Lembar Presensi Kelas -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-emerald-900 px-6 py-4 text-white">
                        <div class="flex items-center gap-2.5">
                            <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            <div>
                                <h4 class="text-sm font-bold tracking-wide">
                                    {{ __('Lembar Presensi:') }} {{ $currentKelas?->nama_kelas ?? __('Pilih Kelas') }}
                                </h4>
                                <span class="text-xs text-emerald-200">
                                    {{ \Carbon\Carbon::parse($selectedTanggal)->translatedFormat('l') }}, {{ \Carbon\Carbon::parse($selectedTanggal)->format('d/m/Y') }} &bull; {{ $santriKelas->count() }} santri terdaftar
                                </span>
                            </div>
                        </div>

                        <!-- Tombol Cepat: Tandai Semua Hadir -->
                        @if ($santriKelas->isNotEmpty())
                            <div class="flex items-center gap-2">
                                <button type="button" @click="tandaiSemua('HADIR')"
                                        class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-800 hover:bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-emerald-100 border border-emerald-700 transition">
                                    <svg class="h-3.5 w-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                                    <span>{{ __('Tandai Semua Hadir') }}</span>
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Form Presensi Santri -->
                    @if ($santriKelas->isNotEmpty())
                        <form method="POST" action="{{ route('absensi.batch') }}">
                            @csrf
                            <input type="hidden" name="kelas_id" value="{{ $selectedKelasId }}" />
                            <input type="hidden" name="tanggal" value="{{ $selectedTanggal }}" />

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                            <th class="px-4 py-3.5 text-center w-12">{{ __('No') }}</th>
                                            <th class="px-4 py-3.5 w-36">{{ __('NIS') }}</th>
                                            <th class="px-4 py-3.5">{{ __('Nama Santri') }}</th>
                                            <th class="px-5 py-3.5 text-center w-80">{{ __('Status Kehadiran (Pilih Salah Satu)') }}</th>
                                            <th class="px-4 py-3.5 w-64">{{ __('Keterangan (Opsional)') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 text-xs">
                                        @foreach ($santriKelas as $idx => $s)
                                            @php
                                                $catatanHariIni = $s->absensi->first();
                                                $currentStatus = $catatanHariIni ? ($catatanHariIni->status instanceof \App\Enums\StatusAbsensi ? $catatanHariIni->status->value : $catatanHariIni->status) : null;
                                                $currentKet = $catatanHariIni?->catatan ?? '';
                                            @endphp
                                            <tr class="hover:bg-emerald-50/20 transition">
                                                <td class="px-4 py-3.5 text-center text-gray-400 font-medium">
                                                    {{ $idx + 1 }}
                                                    <input type="hidden" name="kehadiran[{{ $idx }}][santri_id]" value="{{ $s->id }}" />
                                                </td>
                                                <td class="px-4 py-3.5 font-mono font-medium text-gray-700">
                                                    {{ $s->nis }}
                                                </td>
                                                <td class="px-4 py-3.5 font-bold text-gray-900">
                                                    <div class="flex items-center gap-3">
                                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                                                            {{ strtoupper(substr($s->nama_lengkap, 0, 2)) }}
                                                        </div>
                                                        <div>
                                                            <span class="font-bold text-gray-900">{{ $s->nama_lengkap }}</span>
                                                            @if ($catatanHariIni)
                                                                <span class="inline-flex items-center gap-1 text-[10px] text-emerald-800 font-bold bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200 mt-0.5">
                                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                                    {{ __('Sudah diabsen') }}
                                                                </span>
                                                            @else
                                                                <span class="inline-flex items-center gap-1 text-[10px] text-gray-500 font-medium bg-gray-100 px-1.5 py-0.5 rounded border border-gray-200 mt-0.5">
                                                                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                                                    {{ __('Belum diabsen') }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>

                                                <!-- Status Kehadiran (Hadir, Izin, Sakit, Alpa di samping kanan nama) -->
                                                <td class="px-5 py-3.5 text-center">
                                                    <div class="inline-flex items-center gap-1 p-1 bg-gray-100/80 border border-gray-200/70 rounded-xl">
                                                        <!-- Hadir -->
                                                        <label class="cursor-pointer select-none">
                                                            <input type="radio" name="kehadiran[{{ $idx }}][status]" value="HADIR"
                                                                   class="sr-only peer radio-kehadiran-HADIR"
                                                                   @checked($currentStatus === 'HADIR') />
                                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium text-gray-500 hover:text-gray-800 hover:bg-white/60 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:font-bold peer-checked:shadow-xs transition">
                                                                {{ __('Hadir') }}
                                                            </span>
                                                        </label>

                                                        <!-- Izin -->
                                                        <label class="cursor-pointer select-none">
                                                            <input type="radio" name="kehadiran[{{ $idx }}][status]" value="IZIN"
                                                                   class="sr-only peer radio-kehadiran-IZIN"
                                                                   @checked($currentStatus === 'IZIN') />
                                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium text-gray-500 hover:text-gray-800 hover:bg-white/60 peer-checked:bg-sky-600 peer-checked:text-white peer-checked:font-bold peer-checked:shadow-xs transition">
                                                                {{ __('Izin') }}
                                                            </span>
                                                        </label>

                                                        <!-- Sakit -->
                                                        <label class="cursor-pointer select-none">
                                                            <input type="radio" name="kehadiran[{{ $idx }}][status]" value="SAKIT"
                                                                   class="sr-only peer radio-kehadiran-SAKIT"
                                                                   @checked($currentStatus === 'SAKIT') />
                                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium text-gray-500 hover:text-gray-800 hover:bg-white/60 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:font-bold peer-checked:shadow-xs transition">
                                                                {{ __('Sakit') }}
                                                            </span>
                                                        </label>

                                                        <!-- Alpa -->
                                                        <label class="cursor-pointer select-none">
                                                            <input type="radio" name="kehadiran[{{ $idx }}][status]" value="ALPA"
                                                                   class="sr-only peer radio-kehadiran-ALPA"
                                                                   @checked($currentStatus === 'ALPA') />
                                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium text-gray-500 hover:text-gray-800 hover:bg-white/60 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:font-bold peer-checked:shadow-xs transition">
                                                                {{ __('Alpa') }}
                                                            </span>
                                                        </label>
                                                    </div>
                                                </td>

                                                <!-- Keterangan -->
                                                <td class="px-4 py-3.5">
                                                    <input type="text" name="kehadiran[{{ $idx }}][catatan]" value="{{ $currentKet }}"
                                                           placeholder="Catatan jika izin/sakit/alpa..."
                                                           class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600" />
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Tombol Simpan Presensi Kelas -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-gray-100 bg-[#f8faf9] p-4 sm:px-6">
                                <p class="text-xs text-gray-500">
                                    {{ __('Data kehadiran seluruh santri di kelas ini akan diperbarui dan disimpan secara bersamaan.') }}
                                </p>
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-800 transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>{{ __('Simpan Presensi Kelas') }}</span>
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="p-8 text-center text-sm text-gray-400">
                            {{ __('Silakan pilih kelas terlebih dahulu untuk menampilkan daftar santri.') }}
                        </div>
                    @endif
                </div>
            @endrole

            <!-- REKAP PER SANTRI (DIATUR PER BULAN, RESET SETIAP TANGGAL 1, DILENGKAPI TOMBOL CETAK LAPORAN) -->
            <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                <!-- Header Rekap Bulanan -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-emerald-900 px-6 py-4 text-white">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <div>
                            <h4 class="text-sm font-bold tracking-wide">{{ __('Rekap per Santri') }}</h4>
                            <span class="text-xs text-emerald-200">
                                {{ __('Periode:') }} {{ \Carbon\Carbon::parse($selectedBulan . '-01')->translatedFormat('F Y') }} &bull; {{ __('Akumulasi bulanan (reset setiap tanggal 1)') }}
                            </span>
                        </div>
                    </div>

                    <!-- Filter Bulan & Tombol Cetak Laporan di Rekap -->
                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Pemilih Bulan Rekap -->
                        <form method="GET" action="{{ route('absensi.index') }}" class="flex items-center gap-2">
                            @if (!empty($selectedKelasId))
                                <input type="hidden" name="kelas_id" value="{{ $selectedKelasId }}" />
                            @endif
                            @if (!empty($selectedTanggal))
                                <input type="hidden" name="tanggal" value="{{ $selectedTanggal }}" />
                            @endif
                            <label class="text-xs text-emerald-100 font-medium">{{ __('Bulan:') }}</label>
                            <input type="month" name="bulan" value="{{ $selectedBulan }}" onchange="this.form.submit()"
                                   class="rounded-xl border-emerald-700 bg-emerald-800/80 text-white text-xs px-3 py-1.5 focus:border-emerald-400 focus:ring-emerald-400" />
                        </form>

                        <!-- Tombol Cetak Laporan -->
                        <button type="button" onclick="window.print()"
                                class="inline-flex items-center gap-2 rounded-xl bg-white hover:bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-900 shadow-sm transition">
                            <svg class="h-4 w-4 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>{{ __('Cetak Laporan') }}</span>
                        </button>
                    </div>
                </div>

                <!-- Table Content Rekap -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 bg-[#f8faf9] text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                <th class="px-4 py-3.5 text-center w-12">{{ __('No') }}</th>
                                <th class="px-5 py-3.5">{{ __('Santri') }}</th>
                                <th class="px-4 py-3.5">{{ __('Kelas') }}</th>
                                @foreach ($statuses as $option)
                                    <th class="px-4 py-3.5 text-center">{{ $option->label() }}</th>
                                @endforeach
                                <th class="px-4 py-3.5 text-center font-bold text-gray-800">{{ __('Total') }}</th>
                                <th class="px-5 py-3.5">{{ __('Catatan / Keterangan') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($rekap as $idx => $item)
                                <tr class="hover:bg-emerald-50/20 transition">
                                    <td class="px-4 py-3.5 text-center text-gray-400 font-medium">
                                        {{ $idx + 1 }}
                                    </td>
                                    <td class="px-5 py-3.5 font-bold text-gray-900">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                                                {{ strtoupper(substr($item['santri']?->nama_lengkap ?? 'S', 0, 2)) }}
                                            </div>
                                            <div>
                                                <span class="font-bold text-gray-900">{{ $item['santri']?->nama_lengkap ?? '-' }}</span>
                                                <span class="block text-[11px] text-gray-400 font-mono font-normal">({{ $item['santri']?->nis ?? '-' }})</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 font-medium text-gray-600">
                                        {{ $item['santri']?->kelas?->nama_kelas ?? '-' }}
                                    </td>
                                    @foreach ($statuses as $option)
                                        <td class="px-4 py-3.5 text-center font-medium text-gray-700">
                                            {{ $item['jumlah'][$option->value] ?? 0 }}
                                        </td>
                                    @endforeach
                                    <td class="px-4 py-3.5 text-center font-black text-emerald-950">
                                        {{ $item['total'] }}
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-500">
                                        @if (!empty($item['catatan']) && count($item['catatan']) > 0)
                                            <div class="space-y-1">
                                                @foreach ($item['catatan'] as $cat)
                                                    <span class="inline-block rounded-md bg-gray-100 px-2 py-0.5 text-[11px] text-gray-700">
                                                        {{ $cat }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($statuses) + 4 }}" class="px-6 py-8 text-center text-gray-400">
                                        {{ __('Belum ada data santri pada kelas ini.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>