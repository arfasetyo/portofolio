<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    /**
     * Seed the portfolio tables with Bimo's dataset.
     */
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'nim' => '125103XXX (Placeholder)',
                'nama' => 'Arfa Setyo Bimo',
                'tagline' => 'Web Development Enthusiast • Student • Beginner Developer',
                'bio_ringkas' => 'Halo, saya Bimo. Saya seorang mahasiswa yang sedang mendalami dunia pengembangan website modern dan teknologi perangkat lunak. Saya senang belajar hal baru, bereksperimen dengan kode, dan membangun aplikasi web yang bersih serta mudah digunakan.',
                'bio_lengkap' => [
                    'Halo, nama saya Bimo. Saya adalah seorang mahasiswa yang sedang aktif mempelajari pengembangan website dan pemrograman menggunakan HTML, CSS, PHP, Python, serta framework Laravel.',
                    'Saya percaya bahwa setiap baris kode dan proyek kecil yang saya kerjakan merupakan pijakan penting untuk terus bertumbuh menjadi pengembang perangkat lunak yang andal.',
                    'Saat ini saya fokus membangun antarmuka web yang rapi, responsif, serta terintegrasi penuh dengan basis data relasional.',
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
            ]
        );

        $projects = [
            [
                'id' => 1,
                'nomor' => '01',
                'nama' => 'Website Portofolio',
                'singkatan' => 'WEB',
                'kategori' => 'WEB',
                'gambar' => 'img/pro1.png',
                'meta' => 'Proyek Personal • 2026',
                'deskripsi' => 'Eksplorasi perancangan halaman web personal dengan palet warna sage green & cream untuk memperkenalkan profil diri, keahlian, dan karya.',
                'teknologi' => ['HTML5', 'CSS3', 'Bootstrap 5', 'Responsive UI'],
                'peran' => 'Frontend Developer',
                'status' => 'Selesai',
                'link_url' => 'https://github.com/arfasetyo/portofolio',
                'link_text' => 'Lihat Repositori',
                'fitur_kunci' => [
                    'Tata letak editorial bersih dengan palet Sage Green, Cream & Charcoal.',
                    'Halaman terpisah untuk Home, About, dan Contact yang responsif.',
                    'Integrasi awal formulir pesan ke basis data.',
                ],
                'tahun' => '2026',
                'is_featured' => true,
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'nomor' => '02',
                'nama' => 'Game Ular Python',
                'singkatan' => 'PYG',
                'kategori' => 'GAME',
                'gambar' => 'img/pro2.jpeg',
                'meta' => 'Latihan Pemrograman • 2025',
                'deskripsi' => 'Pengembangan game klasik Snake interaktif menggunakan bahasa Python dan pustaka Pygame untuk melatih logika algoritma serta manajemen state permainan.',
                'teknologi' => ['Python', 'Pygame', 'OOP', 'Game Loop'],
                'peran' => 'Python Developer',
                'status' => 'Selesai',
                'link_url' => '',
                'link_text' => 'Arsip Lokal',
                'fitur_kunci' => [
                    'Deteksi tumbukan (collision detection) dan pertumbuhan segmen dinamis.',
                    'Penghitungan skor real-time dan sistem restart permainan.',
                    'Kontrol arah responsif menggunakan keyboard event loop Pygame.',
                ],
                'tahun' => '2025',
                'is_featured' => true,
                'urutan' => 2,
            ],
            [
                'id' => 3,
                'nomor' => '03',
                'nama' => 'Sistem Booking Lapangan',
                'singkatan' => 'SBL',
                'kategori' => 'SYSTEM',
                'gambar' => 'img/pro3.jpeg',
                'meta' => 'Tugas Basis Data • 2026',
                'deskripsi' => 'Aplikasi web reservasi dan penjadwalan lapangan olahraga menggunakan framework Laravel pada mata kuliah Basis Data dengan pengelolaan jadwal terpusat.',
                'teknologi' => ['Laravel', 'PHP', 'MySQL', 'Blade'],
                'peran' => 'Fullstack Developer',
                'status' => 'Aktif',
                'link_url' => '',
                'link_text' => 'Proyek Akademik',
                'fitur_kunci' => [
                    'Pemilihan jadwal waktu dan lapangan dengan validasi bentrok.',
                    'Penyimpanan data pemesanan relasional di database.',
                    'Tampilan daftar booking yang terstruktur untuk pengguna.',
                ],
                'tahun' => '2026',
                'is_featured' => true,
                'urutan' => 3,
            ],
            [
                'id' => 4,
                'nomor' => '04',
                'nama' => 'Portofolio Bimo v2 (Laravel 13)',
                'singkatan' => 'BM2',
                'kategori' => 'FULLSTACK',
                'gambar' => 'img/pro1.png',
                'meta' => 'Pemrograman Web • 2026',
                'deskripsi' => 'Migrasi penuh website portofolio ke arsitektur MVC Laravel 13 dan Tailwind CSS v4 lengkap dengan fitur Backend Control Panel (CRUD) dan penyimpanan pesan ke database.',
                'teknologi' => ['Laravel 13', 'Tailwind CSS v4', 'Eloquent ORM', 'SQLite'],
                'peran' => 'Creator',
                'status' => 'Aktif',
                'link_url' => 'https://github.com/arfasetyo/portofolio',
                'link_text' => 'Sedang Dilihat',
                'fitur_kunci' => [
                    'Arsitektur MVC Laravel 13 dengan Eloquent ORM dan migrasi terstruktur.',
                    'Backend Control Panel (/admin) untuk mengelola profil, proyek, skill, dan pesan.',
                    'Validasi form server-side dengan proteksi CSRF Laravel.',
                ],
                'tahun' => '2026',
                'is_featured' => false,
                'urutan' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['id' => $project['id']], $project);
        }

        $educations = [
            [
                'id' => 1,
                'jurusan' => 'S1 Teknik Informatika (Placeholder)',
                'instansi' => 'Universitas Paramadina',
                'periode' => '2025 - Sekarang',
                'deskripsi' => 'Mendalami pemrograman web, basis data relasional, algoritma pemrograman, dan rekayasa perangkat lunak.',
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'jurusan' => 'Sekolah Menengah Atas / Kejuruan (Placeholder)',
                'instansi' => 'SMA / SMK Asal (Placeholder)',
                'periode' => '2022 - 2025',
                'deskripsi' => 'Aktif mempelajari dasar komputer, pengolahan dokumen digital, dan pengenalan pemrograman.',
                'urutan' => 2,
            ],
        ];

        foreach ($educations as $education) {
            Education::query()->updateOrCreate(['id' => $education['id']], $education);
        }

        $skills = [
            [
                'id' => 1,
                'nomor' => '01',
                'kategori' => 'spesialisasi',
                'judul' => 'HTML & Semantic Markup',
                'detail' => 'Membuat struktur dasar yang semantik, rapi, dan menyusun konten halaman website yang aksesibel.',
                'level' => 88,
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'nomor' => '02',
                'kategori' => 'spesialisasi',
                'judul' => 'CSS, Bootstrap & Tailwind CSS',
                'detail' => 'Mengatur tipografi, palet warna, tata letak responsif, dan estetika halaman website modern.',
                'level' => 85,
                'urutan' => 2,
            ],
            [
                'id' => 3,
                'nomor' => '03',
                'kategori' => 'spesialisasi',
                'judul' => 'PHP & Framework Laravel',
                'detail' => 'Membangun aplikasi web berbasis MVC dengan routing, Blade templating, dan Eloquent ORM.',
                'level' => 78,
                'urutan' => 3,
            ],
            [
                'id' => 4,
                'nomor' => '04',
                'kategori' => 'spesialisasi',
                'judul' => 'Python & Microsoft Office',
                'detail' => 'Eksplorasi logika pemrograman dengan Python/Pygame serta pengolahan dokumen dan data menggunakan Word, Excel, dan PowerPoint.',
                'level' => 82,
                'urutan' => 4,
            ],
            [
                'id' => 5,
                'nomor' => '01',
                'kategori' => 'metodologi',
                'judul' => 'Curious Mind & Eksplorasi',
                'detail' => 'Mempelajari konsep dasar dan membaca dokumentasi sebelum mencoba menulis baris kode.',
                'level' => 90,
                'urutan' => 1,
            ],
            [
                'id' => 6,
                'nomor' => '02',
                'kategori' => 'metodologi',
                'judul' => 'Praktik Bertahap',
                'detail' => 'Membangun fitur kecil demi fitur kecil secara konsisten agar mudah dipahami dan diuji.',
                'level' => 86,
                'urutan' => 2,
            ],
            [
                'id' => 7,
                'nomor' => '03',
                'kategori' => 'metodologi',
                'judul' => 'Desain Bersih & Sederhana',
                'detail' => 'Mengutamakan tampilan yang tenang, mudah dibaca, dan nyaman diakses di berbagai perangkat.',
                'level' => 85,
                'urutan' => 3,
            ],
            [
                'id' => 8,
                'nomor' => '04',
                'kategori' => 'metodologi',
                'judul' => 'Evaluasi & Iterasi',
                'detail' => 'Memperbaiki bug dan terus menyempurnakan proyek seiring bertambahnya ilmu baru.',
                'level' => 82,
                'urutan' => 4,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::query()->updateOrCreate(['id' => $skill['id']], $skill);
        }

        $experiences = [
            [
                'id' => 1,
                'posisi' => 'Web Development Learner & Creator',
                'instansi' => 'Proyek Akademik & Eksplorasi Mandiri',
                'periode' => '2025 - Sekarang',
                'deskripsi' => 'Mengembangkan berbagai proyek latihan mulai dari website statis HTML/CSS, aplikasi PHP native, hingga sistem berbasis framework Laravel.',
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'posisi' => 'Pengembang Proyek Basis Data',
                'instansi' => 'Tugas Kuliah Sistem Booking Lapangan',
                'periode' => '2026',
                'deskripsi' => 'Merancang skema tabel relasional dan antarmuka pemesanan lapangan berbasis Laravel & MySQL.',
                'urutan' => 2,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::query()->updateOrCreate(['id' => $experience['id']], $experience);
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@bimo.my.id'],
            [
                'name' => 'Arfa Setyo Bimo',
                'password' => Hash::make('password123'),
            ]
        );

        ContactMessage::query()->updateOrCreate(
            ['id' => 1],
            [
                'nama' => 'Hilmy Abiyyu',
                'email' => 'hilmy@example.com',
                'telepon' => null,
                'kategori' => 'diskusi',
                'layanan' => 'web',
                'pesan' => 'Halo Bimo! Keren banget desain portofolio barunya yang pakai Laravel 13 dan palet Sage Green.',
                'is_read' => false,
            ]
        );

        ContactMessage::query()->updateOrCreate(
            ['id' => 2],
            [
                'nama' => 'Raya Mahardika',
                'email' => 'raya@example.com',
                'telepon' => '+62 812-3456-7890',
                'kategori' => 'proyek',
                'layanan' => 'web',
                'pesan' => 'Hai Bimo, kalau ada waktu luang ayo kolaborasi bikin proyek web bareng lagi.',
                'is_read' => true,
            ]
        );
    }
}
