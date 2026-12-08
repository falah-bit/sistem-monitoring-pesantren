<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembayaran SPP') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-lg font-semibold">{{ $santri->nama_lengkap }}</p>
                <p class="text-sm text-gray-600">
                    NIS {{ $santri->nis }} — {{ $santri->kelas?->nama_kelas }}
                </p>
                @role('admin')
                    <a href="{{ route('spp.cari') }}" class="mt-2 inline-block text-sm text-indigo-600 hover:text-indigo-900">
                        {{ __('Cari santri lain') }}
                    </a>
                @else
                    <a href="{{ route('laporan.tunggakan') }}" class="mt-2 inline-block text-sm text-emerald-700 hover:text-emerald-900">
                        ← {{ __('Kembali ke Laporan Tunggakan') }}
                    </a>
                @endrole
            </div>

            <h3 class="text-lg font-semibold text-gray-800">{{ __('Tagihan per Bulan') }}</h3>

            @forelse ($tagihan as $item)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold">{{ $item->bulan_tagihan }}</p>
                            <p class="text-sm text-gray-600">
                                {{ __('Tagihan') }}: Rp {{ number_format($item->nominal_tagihan, 0, ',', '.') }}
                                · {{ __('Dibayar') }}: Rp {{ number_format($item->total_dibayar, 0, ',', '.') }}
                            </p>
                            <p class="text-sm text-gray-600">
                                {{ __('Sisa') }}: Rp {{ number_format($item->hitungSisaTagihan(), 0, ',', '.') }}
                                · {{ __('Status') }}: {{ $item->status }}
                            </p>
                        </div>
                    </div>

                    @if ($item->hitungSisaTagihan() > 0)
                        @role('admin')
                            <form method="POST" action="{{ route('spp.pembayaran', $item) }}"
                                  class="mt-4 grid gap-3 sm:grid-cols-4">
                                @csrf

                                <div>
                                    <x-input-label for="nominal_bayar_{{ $item->id }}" :value="__('Nominal')" />
                                    <x-text-input id="nominal_bayar_{{ $item->id }}" name="nominal_bayar"
                                                  type="number" min="1" max="{{ $item->hitungSisaTagihan() }}"
                                                  class="mt-1 block w-full" :value="old('nominal_bayar')" required />
                                </div>

                                <div>
                                    <x-input-label for="tanggal_bayar_{{ $item->id }}" :value="__('Tanggal Bayar')" />
                                    <x-text-input id="tanggal_bayar_{{ $item->id }}" name="tanggal_bayar"
                                                  type="date" class="mt-1 block w-full"
                                                  :value="old('tanggal_bayar', today()->toDateString())" required />
                                </div>

                                <div>
                                    <x-input-label for="jenis_{{ $item->id }}" :value="__('Jenis')" />
                                    <select id="jenis_{{ $item->id }}" name="jenis" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach ($jenis as $option)
                                            <option value="{{ $option->value }}" @selected(old('jenis') === $option->value)>
                                                {{ $option->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="flex items-end">
                                    <x-primary-button>{{ __('Bayar') }}</x-primary-button>
                                </div>
                            </form>
                        @else
                            <p class="mt-3 text-sm text-amber-700">{{ __('Menunggu pembayaran (akses lihat saja).') }}</p>
                        @endrole
                    @else
                        <p class="mt-3 text-sm font-medium text-green-700">{{ __('Tagihan telah lunas.') }}</p>
                    @endif
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-500">
                    {{ __('Belum ada tagihan untuk santri ini.') }}
                </div>
            @endforelse

            <h3 class="text-lg font-semibold text-gray-800">{{ __('Riwayat Pembayaran') }}</h3>

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('No. Kuitansi') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Tanggal') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Bulan Tagihan') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Nominal') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Jenis') }}</th>
                            @role('admin')
                                <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Aksi') }}</th>
                            @endrole
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($riwayat as $item)
                            <tr>
                                <td class="px-4 py-3 text-sm">{{ $item->no_kuitansi }}</td>
                                <td class="px-4 py-3 text-sm">{{ $item->tanggal_bayar?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-sm">{{ $item->dataSpp?->bulan_tagihan }}</td>
                                <td class="px-4 py-3 text-sm">Rp {{ number_format($item->nominal_bayar, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-sm">{{ $item->jenis }}</td>
                                @role('admin')
                                    <td class="px-4 py-3 text-sm">
                                        <a href="{{ route('pembayaran.kuitansi', $item) }}" target="_blank"
                                           class="text-indigo-600 hover:text-indigo-900">
                                            {{ __('Cetak') }}
                                        </a>
                                        <span class="mx-1 text-gray-300">|</span>
                                        <a href="{{ route('pembayaran.kuitansi', ['pembayaran' => $item, 'download' => 1]) }}"
                                           class="text-indigo-600 hover:text-indigo-900">
                                            {{ __('Unduh PDF') }}
                                        </a>
                                    </td>
                                @endrole
                            </tr>
                        @empty
                            <tr>
                                <td colspan="@role('admin') 6 @else 5 @endrole" class="px-4 py-3 text-sm text-gray-500">
                                    {{ __('Belum ada pembayaran.') }}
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
