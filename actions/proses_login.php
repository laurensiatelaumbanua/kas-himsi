<?php
session_start();
include '../config/koneksi.php';

$u = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
$p = md5($_POST['password'] ?? '');

$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");

if($q && mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_assoc($q);
    $_SESSION['log']  = true;
    $_SESSION['user'] = $u;
    $_SESSION['role'] = $data['role'];
    header("location:../pages/dashboard.php");
} else {
    header("location:../index.php?error=1");
}
exit;
?>