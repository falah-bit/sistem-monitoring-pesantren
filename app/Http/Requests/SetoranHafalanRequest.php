<?php

namespace App\Http\Requests;

use App\Enums\JenisSetoran;
use App\Models\Santri;
use App\Support\DaftarSurah;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetoranHafalanRequest extends FormRequest
{
    /**
     * Persiapkan data sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $surahMulai = $this->input('surah_mulai', $this->input('surah'));
        $surahSelesai = $this->input('surah_selesai', $surahMulai);

        $merge = [];
        if (! $this->has('surah') && $surahMulai) {
            $merge['surah'] = ($surahMulai === $surahSelesai || blank($surahSelesai))
                ? $surahMulai
                : "{$surahMulai} - {$surahSelesai}";
        }
        if (! $this->has('surah_mulai') && $this->has('surah')) {
            $merge['surah_mulai'] = $this->input('surah');
        }
        if (! $this->has('surah_selesai') && $surahMulai) {
            $merge['surah_selesai'] = $surahSelesai;
        }

        if (! empty($merge)) {
            $this->merge($merge);
        }
    }

    /**
     * Guru hanya boleh menginput santri dari kelas yang diampu.
     */
    public function authorize(): bool
    {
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
            'tanggal' => ['required', 'date'],
            'surah' => ['required', 'string', 'max:255'],
            'surah_mulai' => ['nullable', 'string', 'max:255'],
            'surah_selesai' => ['nullable', 'string', 'max:255'],
            'ayat_mulai' => ['required', 'integer', 'min:1'],
            'ayat_selesai' => ['required', 'integer', 'min:1'],
            'jenis' => ['required', Rule::enum(JenisSetoran::class)],
            'catatan' => ['nullable', 'string'],
        ];
    }

    /**
     * Validasi kustom untuk memastikan batas surah dan ayat konsisten.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $surahMulai = $this->input('surah_mulai', $this->input('surah'));
            $surahSelesai = $this->input('surah_selesai', $surahMulai);
            $ayatMulai = (int) $this->input('ayat_mulai');
            $ayatSelesai = (int) $this->input('ayat_selesai');

            if ($surahMulai && $surahSelesai) {
                $infoMulai = DaftarSurah::findByName($surahMulai);
                $infoSelesai = DaftarSurah::findByName($surahSelesai);

                if ($infoMulai && $infoSelesai) {
                    if ($infoMulai['nomor'] > $infoSelesai['nomor']) {
                        $v->errors()->add('surah_selesai', 'Surah selesai tidak boleh mendahului surah dimulai.');
                    } elseif ($infoMulai['nomor'] === $infoSelesai['nomor'] && $ayatSelesai < $ayatMulai) {
                        $v->errors()->add('ayat_selesai', 'Ayat selesai harus lebih besar atau sama dengan ayat mulai.');
                    }
                } elseif ($surahMulai === $surahSelesai && $ayatSelesai < $ayatMulai) {
                    $v->errors()->add('ayat_selesai', 'Ayat selesai harus lebih besar atau sama dengan ayat mulai.');
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'santri_id.required' => 'Santri wajib dipilih.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'surah.required' => 'Surah wajib diisi.',
            'ayat_mulai.required' => 'Ayat mulai wajib diisi.',
            'ayat_selesai.required' => 'Ayat selesai wajib diisi.',
            'ayat_selesai.gte' => 'Ayat selesai harus lebih besar atau sama dengan ayat mulai.',
            'jenis.required' => 'Jenis setoran wajib dipilih.',
        ];
    }
}
