<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nim' => '125103XXX',
            'nama' => fake()->name(),
            'tagline' => 'Web Development Enthusiast • Student',
            'bio_ringkas' => fake()->paragraph(),
            'bio_lengkap' => [fake()->paragraph(), fake()->paragraph()],
            'fokus_utama' => 'Belajar Web Development & Laravel',
            'pendekatan' => 'Belajar sedikit demi sedikit',
            'status_kerja' => 'STUDENT · BEGINNER DEVELOPER',
            'domisili' => 'Jakarta, Indonesia',
            'email' => fake()->safeEmail(),
            'github_url' => 'https://github.com/arfasetyo',
            'instagram_url' => 'https://www.instagram.com/arfabimoo_/',
            'linkedin_url' => '',
            'website_url' => '',
            'footer_text' => 'bimo. — personal portfolio',
            'copyright_text' => '© 2026 Bimo. Made while learning.',
            'badges' => ['# Web Development', '# Laravel 13'],
            'avatar' => 'img/bimo.jpeg',
        ];
    }
}
