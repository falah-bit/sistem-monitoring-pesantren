<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tindak Lanjut Pelanggaran') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Perbarui status dan catatan pembinaan tindak lanjut pelanggaran santri.') }}
        </p>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-8 space-y-6">
            @if ($errors->any())
                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Detail Pelanggaran Santri -->
            <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                <div class="bg-emerald-900 px-6 py-4 text-white flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-800 text-emerald-200 shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold tracking-wide">{{ __('Informasi Pelanggaran Santri') }}</h4>
                        <span class="text-xs text-emerald-200">{{ __('Tinjau riwayat kejadian sebelum menetapkan tindak lanjut pembinaan.') }}</span>
                    </div>
                </div>

                <div class="p-6">
                    <dl class="grid gap-4 sm:grid-cols-2 text-xs">
                        <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                            <dt class="text-gray-500 uppercase font-semibold text-[10px] tracking-wider">{{ __('Santri') }}</dt>
                            <dd class="mt-1 text-sm font-bold text-gray-900">
                                {{ $pelanggaran->santri?->nama_lengkap ?? '-' }}
                                <span class="font-normal text-gray-500">({{ $pelanggaran->santri?->nis ?? '-' }})</span>
                            </dd>
                        </div>
                        <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                            <dt class="text-gray-500 uppercase font-semibold text-[10px] tracking-wider">{{ __('Tanggal Kejadian') }}</dt>
                            <dd class="mt-1 text-sm font-bold text-gray-900">
                                {{ \Carbon\Carbon::parse($pelanggaran->tanggal)->translatedFormat('l, d F Y') }}
                            </dd>
                        </div>
                        <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                            <dt class="text-gray-500 uppercase font-semibold text-[10px] tracking-wider">{{ __('Kategori') }}</dt>
                            <dd class="mt-1 text-sm font-bold text-gray-900">{{ $pelanggaran->kategori }}</dd>
                        </div>
                        <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                            <dt class="text-gray-500 uppercase font-semibold text-[10px] tracking-wider">{{ __('Tingkat Pelanggaran') }}</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $pelanggaran->tingkat === 'BERAT' ? 'bg-rose-50 text-rose-800 border border-rose-200' : ($pelanggaran->tingkat === 'SEDANG' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-gray-100 text-gray-700') }}">
                                    {{ \App\Enums\TingkatPelanggaran::tryFrom($pelanggaran->tingkat)?->label() ?? $pelanggaran->tingkat }}
                                </span>
                            </dd>
                        </div>
                        <div class="sm:col-span-2 bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                            <dt class="text-gray-500 uppercase font-semibold text-[10px] tracking-wider">{{ __('Deskripsi / Kronologi') }}</dt>
                            <dd class="mt-1 text-xs text-gray-800 leading-relaxed">{{ $pelanggaran->deskripsi }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Form Penetapan Tindak Lanjut -->
            <div class="overflow-hidden rounded-2xl bg-white border border-gray-100 shadow-sm">
                <div class="border-b border-gray-100 bg-[#f8faf9] px-6 py-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-700">{{ __('Form Pembinaan & Tindak Lanjut') }}</h4>
                </div>

                <form method="POST" action="{{ route('pelanggaran.update', $pelanggaran) }}" class="p-6 sm:p-8 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="status" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('Status Tindak Lanjut *') }}</label>
                        <select id="status" name="status" required
                                class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                            @foreach ($statusOptions as $option)
                                <option value="{{ $option->value }}" @selected(old('status', $pelanggaran->status) === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="tindak_lanjut" class="block text-xs font-semibold text-gray-700 mb-1">
                            {{ __('Catatan Pembinaan / Sanksi / Tindak Lanjut (opsional)') }}
                        </label>
                        <textarea id="tindak_lanjut" name="tindak_lanjut" rows="4"
                                  placeholder="{{ __('Contoh: Diberikan nasehat oleh pengampu, hafalan tambahan 1 halaman, pemanggilan wali santri, dll.') }}"
                                  class="w-full rounded-xl border-gray-200 text-xs focus:border-emerald-600 focus:ring-emerald-600">{{ old('tindak_lanjut', $pelanggaran->tindak_lanjut) }}</textarea>
                        <x-input-error :messages="$errors->get('tindak_lanjut')" class="mt-1.5" />
                    </div>

                    <div class="flex items-center gap-3 pt-3 border-t border-gray-100">
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                            <span>{{ __('Simpan Tindak Lanjut') }}</span>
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