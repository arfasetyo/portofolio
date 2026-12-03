<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    protected $table = 'tbl_data_pribadi';

    protected $fillable = [
        'nim',
        'nama',
        'tagline',
        'bio_ringkas',
        'bio_lengkap',
        'fokus_utama',
        'pendekatan',
        'status_kerja',
        'domisili',
        'email',
        'github_url',
        'instagram_url',
        'linkedin_url',
        'website_url',
        'footer_text',
        'copyright_text',
        'badges',
        'avatar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bio_lengkap' => 'array',
            'badges' => 'array',
        ];
    }

    /**
     * Retrieve the primary profile record or a sensible default instance.
     */
    public static function current(): self
    {
        return self::query()->first() ?? new self([
            'nim' => '125103XXX (Placeholder)',
            'nama' => 'Arfa Setyo Bimo',
            'tagline' => 'Web Development Enthusiast • Student • Beginner Developer',
            'bio_ringkas' => 'Halo, saya Bimo. Saya seorang mahasiswa yang sedang mendalami dunia pengembangan website modern dan teknologi perangkat lunak. Saya senang belajar hal baru dan mencoba membuat sesuatu dari apa yang saya pelajari.',
            'bio_lengkap' => [
                'Halo, nama saya Bimo. Saya adalah seorang mahasiswa yang sedang aktif mempelajari pengembangan website dan pemrograman menggunakan HTML, CSS, PHP, Python, serta framework Laravel.',
                'Saya percaya bahwa setiap baris kode dan proyek kecil yang saya kerjakan merupakan pijakan penting untuk terus bertumbuh menjadi pengembang perangkat lunak yang andal.',
            ],
            'fokus_utama' => 'Belajar Web Development & Framework Laravel',
            'pendekatan' => 'Belajar sedikit demi sedikit secara konsisten',
            'status_kerja' => 'STUDENT · BEGINNER DEVELOPER',
            'domisili' => 'Jakarta, Indonesia',
            'email' => 'arfabimo31@gmail.com',
            'github_url' => 'https://github.com/arfasetyo',
            'instagram_url' => 'https://www.instagram.com/arfabimoo_/',
            'linkedin_url' => '',
            'website_url' => '',
            'footer_text' => 'bimo. — personal portfolio',
            'copyright_text' => '© 2026 Bimo. Made while learning.',
            'badges' => [
                '# Web Development',
                '# Laravel 13',
                '# HTML & Tailwind CSS',
                '# Always Learning',
            ],
            'avatar' => 'img/bimo.jpeg',
        ]);
    }
}
