<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($judul) }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800">{{ __($judul) }}</h3>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Kelola akun dan identitas ') }}{{ $peranLabel }}{{ __(' yang terdaftar di pesantren.') }}
                </p>
            </div>

            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="rounded-lg border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="flex flex-wrap items-end justify-between gap-4 border-b border-gray-100 p-6">
                    <form method="GET" action="{{ route($slug.'.index') }}" class="flex flex-wrap items-end gap-2">
                        <div>
                            <x-input-label for="q" :value="__('Cari')" />
                            <x-text-input id="q" name="q" class="mt-1" :value="$keyword"
                                          placeholder="{{ __('Nama, username, atau NIP') }}" />
                        </div>
                        <x-primary-button>{{ __('Cari') }}</x-primary-button>
                        @if ($keyword !== '')
                            <a href="{{ route($slug.'.index') }}"
                               class="mb-1 text-sm text-gray-600 underline hover:text-gray-900">{{ __('Reset') }}</a>
                        @endif
                    </form>

                    <a href="{{ route($slug.'.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                        {{ __($tombolTambah) }}
                    </a>
                </div>

                <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Nama') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Username') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('NIP') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('No. Telepon') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-medium text-gray-500 uppercase">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($staf as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-medium">{{ $item->nama }}</td>
                                <td class="px-4 py-3 text-sm">{{ $item->username }}</td>
                                <td class="px-4 py-3 text-sm">{{ $item->nip ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm">{{ $item->no_telepon ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route($slug.'.edit', $item) }}" class="text-indigo-600 hover:text-indigo-900">
                                            {{ __('Ubah') }}
                                        </a>
                                        @if (! auth()->user()->is($item))
                                            <form method="POST" action="{{ route($slug.'.destroy', $item) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    {{ __('Hapus') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500">
                                    {{ __('Belum ada data ') }}{{ $peranLabel }}{{ __('.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
                <div class="p-4">{{ $staf->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
