<?php
include 'koneksi.php';

// Membuat tabel pesan jika belum tersedia
$buat_tabel = mysqli_query($koneksi, "
    CREATE TABLE IF NOT EXISTS tbl_pesan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        pesan TEXT NOT NULL,
        tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

if (!$buat_tabel) {
    die("Gagal membuat tabel pesan: " . mysqli_error($koneksi));
}


// Mengambil data profil
$query_profil = mysqli_query(
    $koneksi,
    "SELECT * FROM tbl_data_pribadi LIMIT 1"
);

if (!$query_profil) {
    die("Gagal mengambil data profil: " . mysqli_error($koneksi));
}

$profil = mysqli_fetch_assoc($query_profil);


// Variabel notifikasi
$pesan_status = "";
$jenis_status = "";

$nama = "";
$email = "";
$pesan = "";


// Proses pengiriman pesan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    // Validasi input
    if ($nama == "" || $email == "" || $pesan == "") {

        $pesan_status = "Semua kolom wajib diisi.";
        $jenis_status = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan_status = "Format email tidak valid.";
        $jenis_status = "danger";

    } else {

        // Menyimpan pesan menggunakan prepared statement
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO tbl_pesan (nama, email, pesan) VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            die("Gagal menyiapkan penyimpanan: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $nama,
            $email,
            $pesan
        );

        if (mysqli_stmt_execute($stmt)) {

            $pesan_status = "Pesan berhasil dikirim. Terima kasih sudah menghubungi saya!";
            $jenis_status = "success";

            // Mengosongkan form setelah berhasil
            $nama = "";
            $email = "";
            $pesan = "";

        } else {

            $pesan_status = "Pesan gagal dikirim. Silakan coba lagi.";
            $jenis_status = "danger";

        }

        mysqli_stmt_close($stmt);
    }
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

    <title>Contact | Bimo</title>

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
                            <a class="nav-link" href="about.php">About</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="contact.php">Contact</a>
                        </li>

                    </ul>

                </div>
            </div>
        </nav>
    </header>


    <!-- MAIN CONTENT -->
    <main>

        <!-- CONTACT HERO -->
        <section class="page-hero contact-hero">

            <div class="container">

                <p class="eyebrow">LET'S CONNECT</p>

                <h1>
                    Say <em>hello.</em>
                </h1>

                <p class="page-lead">
                    Punya pertanyaan atau ingin menyapa? Kamu bisa menghubungi saya melalui formulir atau Instagram.
                </p>

            </div>

        </section>


        <!-- CONTACT CONTENT -->
        <section class="contact-content">

            <div class="container">

                <div class="row g-5">


                    <!-- CONTACT INFORMATION -->
                    <div class="col-md-5">

                        <p class="eyebrow">GET IN TOUCH</p>

                        <h2>
                            Keep in touch<span>.</span>
                        </h2>

                        <p>
                            Saya masih terus belajar dan terbuka untuk bertukar informasi seputar dunia website.
                        </p>

                        <div class="social-box">

                            <span class="social-label">
                                INSTAGRAM
                            </span>

                            <a
                                href="https://www.instagram.com/arfabimoo_/"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                @arfabimoo_ ↗
                            </a>

                        </div>

                    </div>


                    <!-- CONTACT FORM -->
                    <div class="col-md-7">

                        <div class="contact-card">

                            <!-- NOTIFIKASI -->
                            <?php if ($pesan_status != "") { ?>

                                <div
                                    class="alert alert-<?= aman($jenis_status); ?>"
                                    role="alert"
                                >
                                    <?= aman($pesan_status); ?>
                                </div>

                            <?php } ?>


                            <!-- FORM -->
                            <form action="contact.php" method="POST">

                                <div class="mb-3">

                                    <label for="nama" class="form-label">
                                        Nama
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nama"
                                        name="nama"
                                        placeholder="Nama kamu"
                                        maxlength="100"
                                        value="<?= aman($nama); ?>"
                                        required
                                    >

                                </div>


                                <div class="mb-3">

                                    <label for="email" class="form-label">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        class="form-control"
                                        id="email"
                                        name="email"
                                        placeholder="nama@email.com"
                                        maxlength="150"
                                        value="<?= aman($email); ?>"
                                        required
                                    >

                                </div>


                                <div class="mb-3">

                                    <label for="pesan" class="form-label">
                                        Pesan
                                    </label>

                                    <textarea
                                        class="form-control"
                                        id="pesan"
                                        name="pesan"
                                        rows="5"
                                        placeholder="Tulis pesan di sini..."
                                        required
                                    ><?= aman($pesan); ?></textarea>

                                </div>


                                <button
                                    type="submit"
                                    class="btn btn-dark-green w-100"
                                >
                                    Kirim pesan ↗
                                </button>

                            </form>


                            <p class="form-note">
                                Formulir ini digunakan untuk mengirim pesan melalui website.
                            </p>

                        </div>

                    </div>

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
