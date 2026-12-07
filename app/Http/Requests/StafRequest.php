<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StafRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $staf = $this->route('staf');

        $username = Rule::unique('users', 'username');
        $nip = Rule::unique('users', 'nip');
        $email = Rule::unique('users', 'email');

        if ($staf instanceof User) {
            $username->ignore($staf);
            $nip->ignore($staf);
            $email->ignore($staf);
        }

        return [
            'username' => ['required', 'string', 'max:50', $username],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', $email],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'nip' => ['nullable', 'string', 'max:50', $nip],
            'password' => ['nullable', 'string', 'min:3', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'password.min' => 'Password minimal 3 karakter.',
        ];
    }
}
