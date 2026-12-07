<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catat Pelanggaran') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Form pencatatan pelanggaran dan kedisiplinan santri.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-6 sm:px-8 space-y-6">
            @if ($errors->any())
                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Card Islami Modern -->
            <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                <div class="bg-emerald-900 px-6 py-4 text-white flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-800 text-emerald-200 shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold tracking-wide">{{ __('Form Pencatatan Pelanggaran') }}</h4>
                        <span class="text-xs text-emerald-200">{{ __('Pastikan data santri dan detail pelanggaran diisi dengan benar.') }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('pelanggaran.store') }}" class="p-6 sm:p-8 space-y-5">
                    @csrf

                    <div>
                        <label for="santri_id" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Santri *') }}</label>
                        <select id="santri_id" name="santri_id" required
                                class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                            <option value="">-- {{ __('Pilih Santri') }} --</option>
                            @foreach ($santri as $item)
                                <option value="{{ $item->id }}" @selected((string) old('santri_id') === (string) $item->id)>
                                    {{ $item->nama_lengkap }} ({{ $item->nis }}) - {{ $item->kelas?->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('santri_id')" class="mt-1.5" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Tanggal *') }}</label>
                            <input id="tanggal" name="tanggal" type="date" required
                                   value="{{ old('tanggal', today()->toDateString()) }}"
                                   class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600 font-medium cursor-pointer" />
                            <x-input-error :messages="$errors->get('tanggal')" class="mt-1.5" />
                        </div>

                        <div>
                            <label for="tingkat" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Tingkat Pelanggaran *') }}</label>
                            <select id="tingkat" name="tingkat" required
                                    class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">-- {{ __('Pilih Tingkat') }} --</option>
                                @foreach ($tingkatOptions as $option)
                                    <option value="{{ $option->value }}" @selected(old('tingkat') === $option->value)>
                                        {{ $option->label() }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('tingkat')" class="mt-1.5" />
                        </div>
                    </div>

                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Kategori Pelanggaran *') }}</label>
                        <input id="kategori" name="kategori" type="text" required list="daftar-kategori"
                               value="{{ old('kategori') }}" placeholder="{{ __('Contoh: Keterlambatan, Tidak Mengaji, Tidak Sholat Berjamaah') }}"
                               class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600 font-medium" />
                        <datalist id="daftar-kategori">
                            <option value="Keterlambatan"></option>
                            <option value="Tidak Mengaji"></option>
                            <option value="Tidak Sholat Berjamaah"></option>
                            <option value="Merokok"></option>
                            <option value="Bergaduh"></option>
                            <option value="Keluar Tanpa Izin"></option>
                            <option value="Lainnya"></option>
                        </datalist>
                        <x-input-error :messages="$errors->get('kategori')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Deskripsi / Kronologi *') }}</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" required
                                  placeholder="{{ __('Jelaskan detail pelanggaran yang dilakukan santri...') }}"
                                  class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">{{ old('deskripsi') }}</textarea>
                        <x-input-error :messages="$errors->get('deskripsi')" class="mt-1.5" />
                    </div>

                    <div class="flex items-center gap-3 pt-3 border-t border-gray-100">
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                            <span>{{ __('Simpan Pelanggaran') }}</span>
                        </button>
                        <a href="{{ route('pelanggaran.index') }}"
                           class="inline-flex items-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
                            {{ __('Batal') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>