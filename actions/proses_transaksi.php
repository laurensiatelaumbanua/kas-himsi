<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['log'])) {
    header("location:../index.php");
    exit;
}

$aksi = $_GET['aksi'] ?? '';
$role = $_SESSION['role'] ?? 'bendahara_himsi';

// Hanya bendahara_himsi yang boleh tambah/hapus transaksi
if($role !== 'bendahara_himsi') {
    header("location:../pages/dashboard.php");
    exit;
}

// 1. PROSES TAMBAH TRANSAKSI PENGELUARAN
if ($aksi == 'tambah') {
    $tgl      = mysqli_real_escape_string($conn, $_POST['tgl']);
    $tipe     = 'Keluar'; // Selalu pengeluaran
    $kat      = mysqli_real_escape_string($conn, $_POST['kat']);
    $angkatan = mysqli_real_escape_string($conn, $_POST['angkatan'] ?? '');
    $nom      = mysqli_real_escape_string($conn, $_POST['nom']);
    $ket      = mysqli_real_escape_string($conn, $_POST['ket'] ?? '');

    $query = "INSERT INTO transaksi (tanggal, tgl_transaksi, tipe, kategori, angkatan, nominal, keterangan) 
              VALUES ('$tgl', '$tgl', '$tipe', '$kat', '$angkatan', '$nom', '$ket')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pengeluaran berhasil disimpan!'); window.location.href='../pages/transaksi.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan: " . mysqli_error($conn) . "'); window.location.href='../pages/transaksi.php';</script>";
    }
}

// 2. PROSES TAMBAH TRANSAKSI PEMASUKAN
if ($aksi == 'tambah_masuk') {
    $tgl      = mysqli_real_escape_string($conn, $_POST['tgl']);
    $tipe     = 'Masuk';
    $sumber   = mysqli_real_escape_string($conn, $_POST['sumber']);
    // Jika "Lainnya", pakai isi kolom sumber_lain sebagai kategori
    if ($sumber === 'Lainnya') {
        $kat = mysqli_real_escape_string($conn, $_POST['sumber_lain'] ?? 'Lainnya');
    } else {
        $kat = $sumber;
    }
    $angkatan = mysqli_real_escape_string($conn, $_POST['angkatan'] ?? '');
    $nom      = mysqli_real_escape_string($conn, $_POST['nom']);
    $ket      = mysqli_real_escape_string($conn, $_POST['ket'] ?? '');

    $query = "INSERT INTO transaksi (tanggal, tgl_transaksi, tipe, kategori, angkatan, nominal, keterangan) 
              VALUES ('$tgl', '$tgl', '$tipe', '$kat', '$angkatan', '$nom', '$ket')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pemasukan berhasil disimpan!'); window.location.href='../pages/transaksi.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan: " . mysqli_error($conn) . "'); window.location.href='../pages/transaksi.php';</script>";
    }
}

// 3. PROSES HAPUS TRANSAKSI (pengeluaran maupun pemasukan)
if ($aksi == 'hapus') {
    $id = (int)$_GET['id'];
    if ($id > 0) {
        $query_hapus = mysqli_query($conn, "DELETE FROM transaksi WHERE id = '$id'");
        if ($query_hapus) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.href='../pages/transaksi.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data!'); window.location.href='../pages/transaksi.php';</script>";
        }
    } else {
        header("location:../pages/transaksi.php");
    }
}
?>