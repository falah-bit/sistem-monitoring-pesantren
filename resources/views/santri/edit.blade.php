<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Data Santri') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('santri.update', $santri) }}" class="space-y-6">
                    @method('PUT')
                    @include('santri._form')

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                        <a href="{{ route('santri.index') }}"
                           class="text-sm text-gray-600 underline hover:text-gray-900">
                            {{ __('Batal') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
