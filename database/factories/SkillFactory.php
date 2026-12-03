<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor' => '01',
            'kategori' => fake()->randomElement(['spesialisasi', 'metodologi']),
            'judul' => fake()->word(),
            'detail' => fake()->sentence(),
            'level' => fake()->numberBetween(70, 95),
            'urutan' => fake()->numberBetween(1, 10),
        ];
    }
}
