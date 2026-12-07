<?php

namespace App\Http\Requests;

use App\Enums\StatusAbsensi;
use App\Models\Santri;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AbsensiRequest extends FormRequest
{
    /**
     * Hanya guru yang menginput, dan hanya untuk santri di kelas yang diampu.
     */
    public function authorize(): bool
    {
        if (! $this->user()?->hasRole('guru')) {
            return false;
        }

        $santriId = $this->input('santri_id');

        if (blank($santriId)) {
            // Biarkan validasi yang memberi pesan field wajib.
            return true;
        }

        return Santri::diKelasGuru($this->user()->id)->whereKey($santriId)->exists();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'santri_id' => ['required', 'integer', 'exists:santri,id'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::enum(StatusAbsensi::class)],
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
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date_format' => 'Tanggal harus berformat YYYY-MM-DD.',
            'status.required' => 'Status absensi wajib dipilih.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
