<?php

namespace App\Http\Requests;

use App\Enums\JenisPembayaran;
use App\Models\DataSPP;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PembayaranSppRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var DataSPP $dataSpp */
        $dataSpp = $this->route('dataSpp');

        return [
            'nominal_bayar' => [
                'required',
                'integer',
                'min:1',
                'max:'.$dataSpp->hitungSisaTagihan(),
            ],
            'tanggal_bayar' => ['required', 'date'],
            'jenis' => ['required', Rule::enum(JenisPembayaran::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nominal_bayar.required' => 'Nominal bayar wajib diisi.',
            'nominal_bayar.min' => 'Nominal bayar harus lebih dari 0.',
            'nominal_bayar.max' => 'Nominal melebihi sisa tagihan (:max). Nominal tidak diubah otomatis, silakan perbaiki.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
            'jenis.required' => 'Jenis pembayaran wajib dipilih.',
        ];
    }
}
