<?php
include 'koneksi.php';

// Mengambil data profil dari database
$query = mysqli_query($koneksi, "SELECT * FROM tbl_data_pribadi LIMIT 1");
$profil = mysqli_fetch_assoc($query);

// Mengambil data proyek dari database
$query_proyek = mysqli_query(
    $koneksi,
    "SELECT * FROM tbl_portofolio ORDER BY urutan ASC"
);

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

    <title>Bimo | Portfolio</title>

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
                            <a class="nav-link active" href="index.php">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="about.php">About</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact</a>
                        </li>

                    </ul>

                </div>
            </div>
        </nav>
    </header>


    <!-- HERO SECTION -->
    <main>

        <section class="hero-section">
            <div class="container">

                <div class="row align-items-center g-5">

                    <div class="col-lg-7">

                        <p class="eyebrow">HELLO, NICE TO MEET YOU</p>

                        <h1>
                            Learning,<br>
                            Creating, <em>Growing.</em>
                        </h1>

                        <p class="hero-copy">
                            <?= aman($profil['deskripsi'] ?? ''); ?>
                        </p>

                        <a href="#projects" class="btn btn-dark-green">
                            Lihat karya saya
                            <span aria-hidden="true">↗</span>
                        </a>

                    </div>

                    <div class="col-lg-5 text-center">

                        <div class="portrait-frame">

                            <img
                                src="img/bimo.jpeg"
                                alt="Foto Bimo"
                                class="portrait"
                            >

                            <div class="portrait-note">
                                <?= aman($profil['status'] ?? ''); ?>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </section>


        <!-- INTRO STRIP -->
        <section class="intro-strip">

            <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">

                <p class="mb-0">
                    Curious mind. Beginner developer.
                </p>

                <p class="mb-0">
                    Always learning something new <span>✳</span>
                </p>

            </div>

        </section>


        <!-- PROJECT SECTION -->
        <section class="projects-section" id="projects">

            <div class="container">

                <div class="section-heading">

                    <p class="eyebrow">A FEW THINGS I'VE EXPLORED</p>

                    <h2>Projects<span>.</span></h2>

                </div>

                <div class="row g-4">

                    <?php while ($proyek = mysqli_fetch_assoc($query_proyek)) { ?>

                        <div class="col-12 col-md-6 col-lg-4">

                            <article class="project-card h-100">

                                <div class="project-number">
                                    <?= aman($proyek['nomor']); ?>
                                    /
                                    <?= aman($proyek['kategori']); ?>
                                </div>

                                <img
                                    src="<?= aman($proyek['gambar']); ?>"
                                    alt="<?= aman($proyek['judul']); ?>"
                                    class="project-art"
                                >

                                <h3>
                                    <?= aman($proyek['judul']); ?>
                                </h3>

                                <p>
                                    <?= aman($proyek['deskripsi']); ?>
                                </p>

                                <span class="project-tag">
                                    <?= aman($proyek['teknologi']); ?>
                                </span>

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
