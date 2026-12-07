<?php

namespace App\Http\Requests;

use App\Enums\StatusSantri;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SantriRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $santri = $this->route('santri');

        $nis = Rule::unique('santri', 'nis');
        if ($santri instanceof Santri) {
            $nis->ignore($santri);
        }

        $waliId = $this->input('wali_id');
        $waliRules = $waliId === '__new__'
            ? [Rule::in(['__new__'])]
            : [
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereIn('id', User::role('wali_santri')->pluck('id'));
                }),
            ];

        return [
            'nis' => ['required', 'string', 'max:50', $nis],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'jalan' => ['required', 'string', 'max:255'],
            'desa' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kabupaten' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::enum(StatusSantri::class)],
            'wali_id' => array_merge(['nullable'], $waliRules),
            'wali_nama' => [$waliId === '__new__' ? 'required' : 'nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'jalan.required' => 'Jalan wajib diisi.',
            'desa.required' => 'Desa wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kabupaten.required' => 'Kabupaten wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'wali_id.integer' => 'Wali tidak valid.',
            'wali_id.exists' => 'Wali tidak ditemukan.',
            'wali_nama.required' => 'Nama wali baru wajib diisi.',
        ];
    }
}
