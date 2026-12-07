@csrf

<div>
    <x-input-label for="nama" :value="__('Nama Lengkap')" />
    <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
                  :value="old('nama', $staf->nama ?? '')" required autofocus />
    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="username" :value="__('Username')" />
    <x-text-input id="username" name="username" type="text" class="mt-1 block w-full"
                  :value="old('username', $staf->username ?? '')" required />
    <x-input-error :messages="$errors->get('username')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="email" :value="__('Email (opsional)')" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                  :value="old('email', $staf->email ?? '')" />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="no_telepon" :value="__('No. Telepon (opsional)')" />
    <x-text-input id="no_telepon" name="no_telepon" type="text" class="mt-1 block w-full"
                  :value="old('no_telepon', $staf->no_telepon ?? '')" />
    <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="nip" :value="__('NIP (opsional)')" />
    <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full"
                  :value="old('nip', $staf->nip ?? '')" />
    <x-input-error :messages="$errors->get('nip')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="password" :value="$staf ? __('Password baru (kosongkan jika tidak diubah)') : __('Password (kosongkan untuk memakai 123)')" />
    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>{{ __('Simpan') }}</x-primary-button>
    <a href="{{ route($slug.'.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
        {{ __('Batal') }}
    </a>
</div>
