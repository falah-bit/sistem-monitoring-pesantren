<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InfakRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'santri_id' => [
                'required',
                'integer',
                Rule::exists('santri', 'id')->whereNull('deleted_at'),
            ],
            'nominal' => ['required', 'integer', 'min:1'],
            'tanggal_infak' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'santri_id.required' => 'Santri wajib dipilih.',
            'santri_id.exists' => 'Santri tidak ditemukan.',
            'nominal.required' => 'Nominal infak wajib diisi.',
            'nominal.integer' => 'Nominal infak harus berupa angka.',
            'nominal.min' => 'Nominal infak harus lebih dari 0.',
            'tanggal_infak.required' => 'Tanggal infak wajib diisi.',
            'tanggal_infak.date' => 'Tanggal infak tidak valid.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
