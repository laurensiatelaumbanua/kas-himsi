<?php
include '../config/koneksi.php';
session_start();

// Cek login & role
if (!isset($_SESSION['log']) || $_SESSION['role'] !== 'bendahara_himsi') {
    header("location:../index.php");
    exit;
}

// Arahkan ke handler utama proses_transaksi.php
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    header("location:proses_transaksi.php?aksi=hapus&id=$id");
} else {
    header("location:../pages/transaksi.php");
}
exit;
?>