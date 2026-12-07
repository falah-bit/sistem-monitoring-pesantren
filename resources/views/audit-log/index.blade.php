<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Audit Log Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-600">
                    {{ __('Catatan aktivitas keuangan bersifat read-only dan tidak dapat diubah.') }}
                </p>

                <form method="GET" action="{{ route('audit-log.index') }}" class="mt-4 grid gap-3 sm:grid-cols-4">
                    <div>
                        <x-input-label for="q" :value="__('Kata kunci')" />
                        <x-text-input id="q" name="q" class="mt-1 block w-full"
                                      :value="$filter['q'] ?? ''"
                                      placeholder="{{ __('Nama, aksi, atau deskripsi') }}" />
                    </div>

                    <div>
                        <x-input-label for="aksi" :value="__('Aksi')" />
                        <select id="aksi" name="aksi"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- {{ __('Semua') }} --</option>
                            @foreach ($aksiOptions as $option)
                                <option value="{{ $option->value }}" @selected(($filter['aksi'] ?? '') === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="dari" :value="__('Dari')" />
                        <x-text-input id="dari" name="dari" type="date" class="mt-1 block w-full"
                                      :value="$filter['dari'] ?? ''" />
                    </div>

                    <div>
                        <x-input-label for="sampai" :value="__('Sampai')" />
                        <x-text-input id="sampai" name="sampai" type="date" class="mt-1 block w-full"
                                      :value="$filter['sampai'] ?? ''" />
                    </div>

                    <div class="sm:col-span-4 flex items-center gap-4">
                        <x-primary-button>{{ __('Filter') }}</x-primary-button>
                        <a href="{{ route('audit-log.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Waktu') }}</th>
                                <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Pengguna') }}</th>
                                <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Aksi') }}</th>
                                <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Deskripsi') }}</th>
                                <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('No. Kuitansi') }}</th>
                                <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Nominal') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($log as $item)
                                <tr>
                                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                                        {{ $item->created_at?->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">{{ $item->user?->nama ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $item->aksi }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $item->deskripsi }}</td>
                                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                                        {{ $item->metadata['no_kuitansi'] ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                                        @isset($item->metadata['nominal_bayar'])
                                            Rp {{ number_format($item->metadata['nominal_bayar'], 0, ',', '.') }}
                                        @else
                                            -
                                        @endisset
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-3 text-sm text-gray-500">
                                        {{ __('Belum ada aktivitas keuangan.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $log->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
