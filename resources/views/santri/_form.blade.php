@csrf

<div>
    <x-input-label for="nis" :value="__('NIS')" />
    <x-text-input id="nis" name="nis" type="text" class="mt-1 block w-full"
                  :value="old('nis', $santri->nis ?? '')" required autofocus />
    <x-input-error :messages="$errors->get('nis')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="nama_lengkap" :value="__('Nama Lengkap')" />
    <x-text-input id="nama_lengkap" name="nama_lengkap" type="text" class="mt-1 block w-full"
                  :value="old('nama_lengkap', $santri->nama_lengkap ?? '')" required />
    <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="kelas_id" :value="__('Kelas')" />
    <select id="kelas_id" name="kelas_id" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">-- {{ __('Pilih Kelas') }} --</option>
        @foreach ($kelas as $item)
            <option value="{{ $item->id }}" @selected(old('kelas_id', $santri->kelas_id ?? '') == $item->id)>
                {{ $item->nama_kelas }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('kelas_id')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="status" :value="__('Status')" />
    <select id="status" name="status" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @foreach ($statuses as $status)
            <option value="{{ $status->value }}" @selected(old('status', $santri->status ?? 'AKTIF') === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>

<div class="mt-4"
     x-data="{ waliBaru: {{ old('wali_id', $santri->wali_id ?? '') === '__new__' ? 'true' : 'false' }} }">
    <x-input-label for="wali_id" :value="__('Wali (opsional)')" />
    <select id="wali_id" name="wali_id"
            @change="waliBaru = $event.target.value === '__new__'"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">-- {{ __('Tanpa Wali') }} --</option>
        @foreach ($wali as $item)
            <option value="{{ $item->id }}" @selected(old('wali_id', $santri->wali_id ?? '') == $item->id)>
                {{ $item->nama }} ({{ $item->username }})
            </option>
        @endforeach
        <option value="__new__" @selected(old('wali_id', $santri->wali_id ?? '') === '__new__')>
            + {{ __('Wali baru (ketik manual)') }}
        </option>
    </select>
    <x-input-error :messages="$errors->get('wali_id')" class="mt-2" />

    <div x-show="waliBaru" class="mt-3 rounded-md border border-gray-200 bg-gray-50 p-3" x-cloak>
        <x-input-label for="wali_nama" :value="__('Nama Wali Baru')" />
        <x-text-input id="wali_nama" name="wali_nama" type="text" class="mt-1 block w-full"
                      :value="old('wali_nama')"
                      placeholder="{{ __('Contoh: Dewi Sartika') }}" />
        <p class="mt-1 text-xs text-gray-500">
            {{ __('Akun wali akan dibuat otomatis dengan password 123.') }}
        </p>
        <x-input-error :messages="$errors->get('wali_nama')" class="mt-2" />
    </div>
</div>

<p class="mt-6 text-sm font-medium text-gray-700">{{ __('Alamat') }}</p>

<div class="mt-2">
    <x-input-label for="jalan" :value="__('Jalan')" />
    <x-text-input id="jalan" name="jalan" type="text" class="mt-1 block w-full"
                  :value="old('jalan', $santri->alamat?->jalan ?? '')" required />
    <x-input-error :messages="$errors->get('jalan')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="desa" :value="__('Desa')" />
    <x-text-input id="desa" name="desa" type="text" class="mt-1 block w-full"
                  :value="old('desa', $santri->alamat?->desa ?? '')" required />
    <x-input-error :messages="$errors->get('desa')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="kecamatan" :value="__('Kecamatan')" />
    <x-text-input id="kecamatan" name="kecamatan" type="text" class="mt-1 block w-full"
                  :value="old('kecamatan', $santri->alamat?->kecamatan ?? '')" required />
    <x-input-error :messages="$errors->get('kecamatan')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="kabupaten" :value="__('Kabupaten')" />
    <x-text-input id="kabupaten" name="kabupaten" type="text" class="mt-1 block w-full"
                  :value="old('kabupaten', $santri->alamat?->kabupaten ?? '')" required />
    <x-input-error :messages="$errors->get('kabupaten')" class="mt-2" />
</div>
