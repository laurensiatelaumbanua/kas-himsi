<?php
include '../config/koneksi.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['log'])) {
    header("location:../index.php");
    exit;
}

// Logika Hapus
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    
    // Jalankan query hapus
    $hapus = mysqli_query($conn, "DELETE FROM iuran_kelas WHERE id='$id'");
    
    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='../pages/dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='../pages/dashboard.php';</script>";
    }
}

// Logika Update (jika sudah ada sebelumnya)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $nominal = $_POST['nominal'];
    $tanggal = $_POST['tanggal'];

    mysqli_query($conn, "UPDATE iuran_kelas SET nim='$nim', nama='$nama', nominal='$nominal', tanggal='$tanggal' WHERE id='$id'");
    header("location:../pages/dashboard.php");
}
?>