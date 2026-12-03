<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'kategori' => ['nullable', 'string', 'in:proyek,karir,diskusi'],
            'layanan' => ['nullable', 'string', 'in:web,uiux,laravel,python,lainnya'],
            'pesan' => ['required', 'string', 'max:5000'],
            'source' => ['nullable', 'string', 'in:home,contact'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email yang dimasukkan tidak valid.',
            'pesan.required' => 'Isi pesan wajib diisi.',
        ];
    }
}
