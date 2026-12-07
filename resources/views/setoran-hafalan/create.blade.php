<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Input Setoran Hafalan') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Catat kemajuan ziyadah atau muroja\'ah santri bimbingan Anda.') }}
                </p>
            </div>
            <a href="{{ route('setoran-hafalan.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-800 hover:text-emerald-950 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                <span>{{ __('Kembali ke Riwayat') }}</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-6 sm:px-8 space-y-6">

            <!-- Card Banner -->
            <div class="rounded-2xl bg-white border border-emerald-100 p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-white shadow-md shadow-emerald-800/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-emerald-950">{{ __('Form Setoran Santri') }}</h3>
                        <p class="text-xs text-emerald-700/80 mt-0.5">
                            {{ __('Pastikan data santri, surah, dan ayat yang dimasukkan sudah akurat.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm"
                 x-data="{
                     surahList: {{ Js::from($daftarSurah) }},
                     riwayatSantri: {{ Js::from($riwayatTerakhir) }},
                     selectedSantriId: '{{ old('santri_id', $santriId ?? '') }}',
                     surahMulai: '{{ old('surah_mulai', old('surah', '')) }}',
                     surahSelesai: '{{ old('surah_selesai', old('surah', '')) }}',
                     ayatMulai: {{ (int) old('ayat_mulai', 1) }},
                     ayatSelesai: {{ (int) old('ayat_selesai', 1) }},
                     hasOldInput: {{ (old('surah_mulai') || old('surah')) ? 'true' : 'false' }},

                     get currentSurahMulai() {
                         return this.surahList.find(s => s.nama === this.surahMulai) || this.surahList[0];
                     },
                     get currentSurahSelesai() {
                         return this.surahList.find(s => s.nama === this.surahSelesai) || this.surahList[0];
                     },
                     get maxAyatMulai() {
                         return this.currentSurahMulai ? this.currentSurahMulai.jumlah_ayat : 7;
                     },
                     get maxAyatSelesai() {
                         return this.currentSurahSelesai ? this.currentSurahSelesai.jumlah_ayat : 7;
                     },
                     get isSameSurah() {
                         return this.surahMulai === this.surahSelesai;
                     },
                     get infoTerakhir() {
                         if (!this.selectedSantriId || !this.riwayatSantri[this.selectedSantriId]) {
                             return null;
                         }
                         return this.riwayatSantri[this.selectedSantriId];
                     },

                     init() {
                         if (!this.hasOldInput && this.selectedSantriId) {
                             this.applyNextSetoran();
                         } else {
                             if (!this.surahMulai) this.surahMulai = this.surahList[0].nama;
                             if (!this.surahSelesai) this.surahSelesai = this.surahMulai;
                             this.syncAyatLimits();
                         }
                     },

                     onSantriChange() {
                         this.applyNextSetoran();
                     },

                     applyNextSetoran() {
                         const info = this.infoTerakhir;
                         if (info) {
                             this.surahMulai = info.next_surah_mulai;
                             this.surahSelesai = info.next_surah_selesai;
                             this.ayatMulai = info.next_ayat_mulai;
                             this.ayatSelesai = info.next_ayat_selesai;
                         } else {
                             this.surahMulai = this.surahList[0].nama;
                             this.surahSelesai = this.surahList[0].nama;
                             this.ayatMulai = 1;
                             this.ayatSelesai = Math.min(7, this.maxAyatSelesai);
                         }
                     },

                     onSurahMulaiChange() {
                         const curStart = this.currentSurahMulai;
                         const curEnd = this.currentSurahSelesai;
                         if (!curEnd || curEnd.nomor < curStart.nomor) {
                             this.surahSelesai = this.surahMulai;
                         }
                         if (this.ayatMulai > this.maxAyatMulai) {
                             this.ayatMulai = 1;
                         }
                         this.syncAyatLimits();
                     },

                     onSurahSelesaiChange() {
                         const curStart = this.currentSurahMulai;
                         const curEnd = this.currentSurahSelesai;
                         if (curEnd && curStart && curEnd.nomor < curStart.nomor) {
                             this.surahSelesai = this.surahMulai;
                         }
                         if (this.ayatSelesai > this.maxAyatSelesai) {
                             this.ayatSelesai = this.maxAyatSelesai;
                         }
                         this.syncAyatLimits();
                     },

                     onAyatMulaiChange() {
                         this.ayatMulai = parseInt(this.ayatMulai) || 1;
                         if (this.ayatMulai < 1) this.ayatMulai = 1;
                         if (this.ayatMulai > this.maxAyatMulai) this.ayatMulai = this.maxAyatMulai;
                         if (this.isSameSurah && this.ayatSelesai < this.ayatMulai) {
                             this.ayatSelesai = this.ayatMulai;
                         }
                     },

                     onAyatSelesaiChange() {
                         this.ayatSelesai = parseInt(this.ayatSelesai) || this.ayatMulai;
                         if (this.ayatSelesai > this.maxAyatSelesai) this.ayatSelesai = this.maxAyatSelesai;
                         if (this.isSameSurah && this.ayatSelesai < this.ayatMulai) {
                             this.ayatSelesai = this.ayatMulai;
                         }
                     },

                     syncAyatLimits() {
                         if (this.ayatMulai > this.maxAyatMulai) this.ayatMulai = 1;
                         if (this.ayatSelesai > this.maxAyatSelesai) this.ayatSelesai = this.maxAyatSelesai;
                         if (this.isSameSurah && this.ayatSelesai < this.ayatMulai) {
                             this.ayatSelesai = this.ayatMulai;
                         }
                     }
                 }">
                <div class="bg-emerald-900 px-6 py-4 text-white flex items-center justify-between">
                    <h4 class="text-sm font-bold tracking-wide">{{ __('Rincian Setoran Hafalan') }}</h4>
                    <span class="text-xs text-emerald-200">114 Surah Al-Qur'an</span>
                </div>

                <form method="POST" action="{{ route('setoran-hafalan.store') }}" class="p-6 sm:p-8 space-y-6">
                    @csrf

                    <!-- Hidden Surah Name for standard database/legacy compatibility -->
                    <input type="hidden" name="surah" :value="isSameSurah ? surahMulai : (surahMulai + ' - ' + surahSelesai)">

                    <!-- Santri & Tanggal -->
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="santri_id" class="block text-xs font-bold text-gray-700 mb-1.5">{{ __('Nama Santri') }} *</label>
                            <select id="santri_id" name="santri_id" required
                                    x-model="selectedSantriId" @change="onSantriChange()"
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">-- {{ __('Pilih Santri Bimbingan') }} --</option>
                                @foreach ($santri->groupBy('kelas.nama_kelas') as $namaKelas => $daftar)
                                    <optgroup label="{{ $namaKelas }}">
                                        @foreach ($daftar as $item)
                                            <option value="{{ $item->id }}" @selected(old('santri_id', $santriId) == $item->id)>
                                                {{ $item->nama_lengkap }} ({{ $item->nis }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('santri_id')" class="mt-1" />
                        </div>

                        <div>
                            <label for="tanggal" class="block text-xs font-bold text-gray-700 mb-1.5">{{ __('Tanggal Setoran') }} *</label>
                            <input id="tanggal" name="tanggal" type="date" required
                                   value="{{ old('tanggal', today()->toDateString()) }}"
                                   class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600" />
                            <x-input-error :messages="$errors->get('tanggal')" class="mt-1" />
                        </div>
                    </div>

                    <!-- Tampilan Informasi Setoran Terakhir Santri -->
                    <div x-show="selectedSantriId" x-cloak class="transition-all">
                        <template x-if="infoTerakhir && infoTerakhir.ada_riwayat">
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-4 shadow-2xs">
                                <div class="flex items-start gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-800 text-white shadow-xs">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-950">{{ __('Setoran Terakhir') }}:</span>
                                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-white px-2.5 py-1 text-xs font-black text-emerald-900 border border-emerald-200 shadow-2xs">
                                                <template x-if="infoTerakhir.surah_mulai && infoTerakhir.surah_selesai && infoTerakhir.surah_mulai !== infoTerakhir.surah_selesai">
                                                    <span x-text="infoTerakhir.surah_mulai + ' (' + infoTerakhir.ayat_mulai + ') s.d. ' + infoTerakhir.surah_selesai + ' (' + infoTerakhir.ayat_selesai + ')'"></span>
                                                </template>
                                                <template x-if="!infoTerakhir.surah_mulai || infoTerakhir.surah_mulai === infoTerakhir.surah_selesai">
                                                    <span>
                                                        <span x-text="infoTerakhir.surah"></span>
                                                        <span class="text-emerald-400 font-medium">&middot;</span>
                                                        <span x-text="'Ayat ' + infoTerakhir.ayat_mulai + ' – ' + infoTerakhir.ayat_selesai"></span>
                                                    </span>
                                                </template>
                                            </span>
                                            <span class="inline-flex items-center rounded-md bg-emerald-100/90 px-2 py-0.5 text-[11px] font-semibold text-emerald-800"
                                                  x-text="infoTerakhir.jenis"></span>
                                            <span class="text-xs text-emerald-700" x-text="infoTerakhir.tanggal"></span>
                                        </div>
                                        <p class="mt-1.5 text-xs text-emerald-800 flex items-center gap-1.5">
                                            <svg class="h-4 w-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                            <span>
                                                {{ __('Form otomatis melanjutkan ke') }} <strong x-text="infoTerakhir.next_surah_mulai"></strong> {{ __('mulai') }} <strong x-text="'Ayat ' + infoTerakhir.next_ayat_mulai"></strong>.
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="infoTerakhir && !infoTerakhir.ada_riwayat">
                            <div class="rounded-xl border border-sky-200 bg-sky-50/80 p-4 shadow-2xs">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-700 text-white shadow-xs">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h5 class="text-xs font-bold text-sky-950">{{ __('Santri Belum Memiliki Catatan Setoran') }}</h5>
                                        <p class="text-xs text-sky-700 mt-0.5">
                                            {{ __('Form otomatis disiapkan untuk setoran perdana santri mulai dari Surah Al-Fatihah Ayat 1.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Surah Dimulai & Surah Selesai -->
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="surah_mulai" class="block text-xs font-bold text-gray-700">{{ __('Nama Surah Dimulai') }} *</label>
                                <span class="text-[11px] font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200"
                                      x-text="currentSurahMulai ? currentSurahMulai.nama + ' (' + currentSurahMulai.jumlah_ayat + ' Ayat)' : ''">
                                </span>
                            </div>
                            <select id="surah_mulai" name="surah_mulai" required x-model="surahMulai" @change="onSurahMulaiChange()"
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                @foreach ($daftarSurah as $item)
                                    <option value="{{ $item['nama'] }}" @selected(old('surah_mulai', old('surah')) === $item['nama'])>
                                        {{ $item['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('surah_mulai')" class="mt-1" />
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="surah_selesai" class="block text-xs font-bold text-gray-700">{{ __('Nama Surah Selesai') }} *</label>
                                <span class="text-[11px] font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200"
                                      x-text="currentSurahSelesai ? currentSurahSelesai.nama + ' (' + currentSurahSelesai.jumlah_ayat + ' Ayat)' : ''">
                                </span>
                            </div>
                            <select id="surah_selesai" name="surah_selesai" required x-model="surahSelesai" @change="onSurahSelesaiChange()"
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                @foreach ($daftarSurah as $item)
                                    <option value="{{ $item['nama'] }}" @selected(old('surah_selesai', old('surah')) === $item['nama'])>
                                        {{ $item['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('surah_selesai')" class="mt-1" />
                        </div>
                    </div>

                    <!-- Ayat Mulai & Ayat Selesai (Dinamis Sesuai Surah Masing-Masing) -->
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="ayat_mulai" class="block text-xs font-bold text-gray-700 mb-1.5">
                                {{ __('Ayat Mulai') }} * <span class="font-normal text-gray-400" x-text="'(1 – ' + maxAyatMulai + ')'"></span>
                            </label>
                            <select id="ayat_mulai" name="ayat_mulai" required
                                    x-model.number="ayatMulai" @change="onAyatMulaiChange()"
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                <template x-for="i in maxAyatMulai" :key="'m-' + i">
                                    <option :value="i" x-text="'Ayat ' + i" :selected="ayatMulai == i"></option>
                                </template>
                            </select>
                            <x-input-error :messages="$errors->get('ayat_mulai')" class="mt-1" />
                        </div>

                        <div>
                            <label for="ayat_selesai" class="block text-xs font-bold text-gray-700 mb-1.5">
                                {{ __('Ayat Selesai') }} * <span class="font-normal text-gray-400" x-text="'(1 – ' + maxAyatSelesai + ')'"></span>
                            </label>
                            <select id="ayat_selesai" name="ayat_selesai" required
                                    x-model.number="ayatSelesai" @change="onAyatSelesaiChange()"
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                <template x-for="i in maxAyatSelesai" :key="'s-' + i">
                                    <option :value="i" x-text="'Ayat ' + i" :selected="ayatSelesai == i" :disabled="isSameSurah && i < ayatMulai"></option>
                                </template>
                            </select>
                            <x-input-error :messages="$errors->get('ayat_selesai')" class="mt-1" />
                        </div>
                    </div>

                    <!-- Jenis Setoran -->
                    <div>
                        <label for="jenis" class="block text-xs font-bold text-gray-700 mb-1.5">{{ __('Jenis Setoran') }} *</label>
                        <select id="jenis" name="jenis" required
                                class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                            <option value="">-- {{ __('Pilih Jenis Setoran') }} --</option>
                            @foreach ($jenis as $item)
                                <option value="{{ $item->value }}" @selected(old('jenis') === $item->value)>
                                    {{ $item->label() }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('jenis')" class="mt-1" />
                    </div>

                    <!-- Catatan -->
                    <div>
                        <label for="catatan" class="block text-xs font-bold text-gray-700 mb-1.5">{{ __('Catatan / Evaluasi (opsional)') }}</label>
                        <textarea id="catatan" name="catatan" rows="3"
                                  placeholder="Contoh: Tajwid sangat baik, perhatikan kelancaran makhraj huruf..."
                                  class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">{{ old('catatan') }}</textarea>
                        <x-input-error :messages="$errors->get('catatan')" class="mt-1" />
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-800 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            <span>{{ __('Simpan Setoran') }}</span>
                        </button>
                        <a href="{{ route('setoran-hafalan.index') }}"
                           class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                            {{ __('Batal') }}
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
