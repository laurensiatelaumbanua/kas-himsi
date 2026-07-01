<?php
include '../config/koneksi.php';
session_start();

// Cek login & role
if (!isset($_SESSION['log']) || $_SESSION['role'] !== 'bendahara_himsi') {
    header("location:../index.php");
    exit;
}

// Cek request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location:../pages/transaksi.php");
    exit;
}

$tgl  = mysqli_real_escape_string($conn, $_POST['tgl'] ?? '');
$tipe = mysqli_real_escape_string($conn, $_POST['tipe'] ?? '');
$kat  = mysqli_real_escape_string($conn, $_POST['kat'] ?? '');
$nom  = mysqli_real_escape_string($conn, $_POST['nom'] ?? '');
$ket  = mysqli_real_escape_string($conn, $_POST['ket'] ?? '');

// Validasi field wajib
if (empty($tgl) || empty($tipe) || empty($kat) || empty($nom)) {
    echo "<script>alert('Semua field wajib diisi!'); history.back();</script>";
    exit;
}

// Validasi tipe
if (!in_array($tipe, ['Masuk', 'Keluar'])) {
    echo "<script>alert('Tipe transaksi tidak valid!'); history.back();</script>";
    exit;
}

$query = mysqli_query($conn, "INSERT INTO transaksi (tanggal, tgl_transaksi, tipe, kategori, nominal, keterangan) 
                               VALUES ('$tgl', '$tgl', '$tipe', '$kat', '$nom', '$ket')");

if ($query) {
    echo "<script>alert('Transaksi berhasil disimpan!'); window.location.href='../pages/transaksi.php';</script>";
} else {
    echo "<script>alert('Gagal menyimpan: " . mysqli_error($conn) . "'); history.back();</script>";
}
?>