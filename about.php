<?php
include 'koneksi.php';

// Mengambil data profil
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM tbl_data_pribadi LIMIT 1"
);

if (!$query) {
    die("Error data profil: " . mysqli_error($koneksi));
}

$profil = mysqli_fetch_assoc($query);

// Membuat tabel skill jika belum tersedia
$buat_tabel = mysqli_query($koneksi, "
    CREATE TABLE IF NOT EXISTS tbl_skill (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nomor VARCHAR(5),
        nama_skill VARCHAR(100),
        deskripsi TEXT,
        urutan INT
    )
");

if (!$buat_tabel) {
    die("Gagal membuat tabel skill: " . mysqli_error($koneksi));
}

// Mengecek jumlah data skill
$cek_skill = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM tbl_skill"
);

if (!$cek_skill) {
    die("Gagal mengecek skill: " . mysqli_error($koneksi));
}

$jumlah_skill = mysqli_fetch_assoc($cek_skill);

// Mengisi data awal jika tabel masih kosong
if ($jumlah_skill['total'] == 0) {
    mysqli_query($koneksi, "
        INSERT INTO tbl_skill
        (nomor, nama_skill, deskripsi, urutan)
        VALUES
        ('01', 'HTML', 'Membuat struktur dasar dan menyusun konten halaman website.', 1),
        ('02', 'CSS', 'Mengatur warna, ukuran, jarak, dan tampilan halaman website.', 2),
        ('03', 'Microsoft Office', 'Menggunakan Word, Excel, dan PowerPoint untuk kebutuhan belajar.', 3)
    ");
}

// Mengambil data skill
$query_skill = mysqli_query(
    $koneksi,
    "SELECT * FROM tbl_skill ORDER BY urutan ASC"
);

if (!$query_skill) {
    die("Error mengambil data skill: " . mysqli_error($koneksi));
}

// Mengamankan output
function aman($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About | Bimo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container">

                <a class="navbar-brand" href="index.php">
                    bimo<span>.</span>
                </a>

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainMenu"
                    aria-controls="mainMenu"
                    aria-expanded="false"
                    aria-label="Buka navigasi">

                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainMenu">

                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="about.php">About</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact</a>
                        </li>

                    </ul>

                </div>
            </div>
        </nav>
    </header>


    <!-- MAIN CONTENT -->
    <main>

        <!-- PAGE HERO -->
        <section class="page-hero">
            <div class="container">

                <p class="eyebrow">A LITTLE INTRODUCTION</p>

                <h1>
                    More about <em>me.</em>
                </h1>

                <p class="page-lead">
                    Saya masih dalam proses belajar, dan setiap hal kecil yang saya pelajari menjadi langkah untuk berkembang.
                </p>

            </div>
        </section>


        <!-- ABOUT CONTENT -->
        <section class="about-content">

            <div class="container">

                <div class="row g-5 align-items-start">

                    <div class="col-md-5">

                        <div class="about-photo-wrap">

                            <img
                                src="img/bimo.jpeg"
                                alt="Foto Bimo"
                                class="about-photo"
                            >

                        </div>

                    </div>


                    <div class="col-md-7">

                        <p class="eyebrow">WHO I AM</p>

                        <h2>
                            Halo, nama saya <?= aman($profil['nama'] ?? ''); ?>.
                        </h2>

                        <p>
                            <?= aman($profil['deskripsi'] ?? ''); ?>
                        </p>

                        <p>
                            Saya masih berada di tahap awal, jadi saya ingin terus berlatih, mencoba hal baru, dan meningkatkan kemampuan dalam membuat website yang sederhana serta mudah digunakan.
                        </p>


                        <div class="about-fact">

                            <span class="fact-label">
                                CURRENT FOCUS
                            </span>

                            <strong>
                                Belajar web development
                            </strong>

                        </div>


                        <div class="about-fact">

                            <span class="fact-label">
                                MY APPROACH
                            </span>

                            <strong>
                                Belajar sedikit demi sedikit
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- SKILLS SECTION -->
        <section class="skills-section">

            <div class="container">

                <p class="eyebrow">
                    WHAT I'M LEARNING
                </p>

                <h2>
                    Skills in progress<span>.</span>
                </h2>


                <div class="row g-3 mt-3">

                    <?php while ($skill = mysqli_fetch_assoc($query_skill)) { ?>

                        <div class="col-12 col-md-4">

                            <article class="skill-card h-100">

                                <span class="skill-index">
                                    <?= aman($skill['nomor']); ?>
                                </span>

                                <h3>
                                    <?= aman($skill['nama_skill']); ?>
                                </h3>

                                <p>
                                    <?= aman($skill['deskripsi']); ?>
                                </p>

                            </article>

                        </div>

                    <?php } ?>

                </div>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">

            <p class="mb-0">
                <?= aman($profil['footer'] ?? ''); ?>
            </p>

            <p class="mb-0">
                <?= aman($profil['copyright'] ?? ''); ?>
            </p>

        </div>

    </footer>


    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
