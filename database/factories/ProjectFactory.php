<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor' => '01',
            'nama' => fake()->words(3, true),
            'singkatan' => strtoupper(fake()->lexify('???')),
            'kategori' => fake()->randomElement(['WEB', 'GAME', 'SYSTEM']),
            'gambar' => 'img/pro1.png',
            'meta' => 'Proyek Akademik',
            'deskripsi' => fake()->paragraph(),
            'teknologi' => ['HTML5', 'CSS3', 'Laravel'],
            'peran' => 'Web Developer',
            'status' => 'Aktif',
            'link_url' => fake()->url(),
            'link_text' => 'Lihat Proyek →',
            'fitur_kunci' => [fake()->sentence(), fake()->sentence()],
            'tahun' => '2026',
            'is_featured' => true,
            'urutan' => fake()->numberBetween(1, 10),
        ];
    }
}
