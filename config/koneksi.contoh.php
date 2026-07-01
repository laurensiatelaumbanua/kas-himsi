<?php
// ==========================================================
// CONTOH KONEKSI DATABASE - untuk dipush ke GitHub (aman)
// Salin file ini jadi "koneksi.php" lalu isi kredensial asli
// (lokal: XAMPP / online: InfinityFree), JANGAN commit file
// koneksi.php ke Git karena sudah masuk .gitignore.
// ==========================================================

$host = "localhost";        // XAMPP: localhost | InfinityFree: sqlxxx.infinityfree.com
$user = "USERNAME_DB";      // XAMPP: root | InfinityFree: epiz_xxxxxxx_username
$pass = "PASSWORD_DB";      // XAMPP: (kosongkan) | InfinityFree: password DB kamu
$db   = "NAMA_DATABASE";    // XAMPP: db_kas_himsi | InfinityFree: epiz_xxxxxxx_db

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>
