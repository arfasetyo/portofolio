<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_portofolio_bimo";

$koneksi = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>