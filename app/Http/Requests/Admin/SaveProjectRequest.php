<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SaveProjectRequest extends FormRequest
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
            'nomor' => ['nullable', 'string', 'max:10'],
            'nama' => ['required', 'string', 'max:150'],
            'singkatan' => ['required', 'string', 'max:10'],
            'kategori' => ['required', 'string', 'max:80'],
            'gambar' => ['nullable', 'string', 'max:255'],
            'meta' => ['nullable', 'string', 'max:100'],
            'tahun' => ['nullable', 'string', 'max:50'],
            'peran' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'string', 'max:50'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_featured' => ['nullable', 'boolean'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'link_text' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'teknologi_text' => ['nullable', 'string', 'max:1000'],
            'fitur_kunci_text' => ['nullable', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toProjectAttributes(): array
    {
        $validated = $this->validated();

        $teknologi = array_values(array_filter(
            array_map('trim', explode(',', $validated['teknologi_text'] ?? '')),
            static fn (string $tech): bool => $tech !== ''
        ));

        $fiturKunci = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $validated['fitur_kunci_text'] ?? '') ?: []),
            static fn (string $fitur): bool => $fitur !== ''
        ));

        return [
            'nomor' => $validated['nomor'] ?? '01',
            'nama' => $validated['nama'],
            'singkatan' => strtoupper($validated['singkatan']),
            'kategori' => $validated['kategori'],
            'gambar' => $validated['gambar'] ?? 'img/pro1.png',
            'meta' => $validated['meta'] ?? null,
            'tahun' => $validated['tahun'] ?? null,
            'peran' => $validated['peran'] ?? null,
            'status' => $validated['status'],
            'urutan' => (int) ($validated['urutan'] ?? 1),
            'is_featured' => $this->boolean('is_featured'),
            'link_url' => $validated['link_url'] ?? null,
            'link_text' => $validated['link_text'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'teknologi' => $teknologi,
            'fitur_kunci' => $fiturKunci,
        ];
    }
}
