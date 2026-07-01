<?php 
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['log'])){ 
    header("location:../auth/login.php"); 
    exit; 
}

$role     = $_SESSION['role'] ?? 'bendahara_himsi';
$user_now = $_SESSION['user'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='". mysqli_real_escape_string($conn, $user_now) ."'");
$data  = mysqli_fetch_array($query);

if(isset($_POST['simpan'])){
    $user_baru      = mysqli_real_escape_string($conn, $_POST['username']);
    $password_input = $_POST['password'];
    
    if(!empty($password_input)){
        $pass_baru  = md5($password_input);
        $sql_update = "UPDATE users SET username='$user_baru', password='$pass_baru' WHERE username='$user_now'";
    } else {
        $sql_update = "UPDATE users SET username='$user_baru' WHERE username='$user_now'";
    }
    
    $update = mysqli_query($conn, $sql_update);
    
    if($update){
        $_SESSION['user'] = $user_baru;
        echo "<script>alert('Berhasil diubah! Silakan Login Kembali'); window.location='../auth/logout.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui data akun.');</script>";
    }
}

// Label berdasarkan role
if($role === 'bendahara_himsi') {
    $label_sidebar  = 'BENDAHARA';
    $label_role     = 'Bendahara HIMSI';
    $badge_text     = 'AKUN TERVERIFIKASI';
    $badge_bg       = '#c6f6d5';
    $badge_color    = '#166534';
    $card_header    = 'KEAMANAN & AKSES UTAMA';
} else {
    $label_sidebar  = 'BENDAHARA KELAS';
    $label_role     = 'Bendahara Kelas 2023';
    $badge_text     = 'AKUN AKTIF';
    $badge_bg       = '#dbeafe';
    $badge_color    = '#1d4ed8';
    $card_header    = 'KEAMANAN & AKSES AKUN';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - KAS HIMSI</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; }
        body { background-color: #e2ece6; display: flex; color: #2d3748; }
        .sidebar { width: 260px; background: #0f2e22; height: 100vh; position: fixed; color: #fff; padding-bottom: 25px; display: flex; flex-direction: column; justify-content: space-between; z-index: 100; box-shadow: 4px 0 15px rgba(0,0,0,0.05); }
        .sidebar-brand { background: #0a2218; padding: 22px 20px; text-align: center; font-size: 18px; font-weight: 700; letter-spacing: 1.5px; border-bottom: 1px solid rgba(255,255,255,0.05); color: #fbbf24; }
        .profile-side { text-align: center; padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(0,0,0,0.15); }
        .avatar { width: 75px; height: 75px; border-radius: 50%; margin: 0 auto 12px; border: 3px solid #fbbf24; background: url('../assets/Logo.jpeg') center/cover; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .profile-side h4 { font-size: 13px; margin-bottom: 5px; font-weight: 600; text-transform: uppercase; color: #f1f5f9; letter-spacing: 0.5px; }
        .status-online { font-size: 11px; color: #4ade80; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .nav-group { margin-top: 20px; display: flex; flex-direction: column; gap: 4px; padding: 0 8px; }
        .nav-item { padding: 12px 20px; display: flex; align-items: center; gap: 14px; color: #94a3b8; text-decoration: none; font-size: 14px; transition: 0.2s; border-radius: 8px; }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .active { background: #fbbf24; color: #0a2218; font-weight: 600; }
        .btn-logout { background: #ef4444; color: #fff; padding: 12px; margin: 0 20px; text-align: center; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.2s; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); }
        .btn-logout:hover { background: #dc2626; }
        .main { margin-left: 260px; width: calc(100% - 260px); min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; }
        .welcome-text { font-size: 26px; font-weight: 700; color: #0f2e22; margin-bottom: 35px; align-self: flex-start; max-width: 900px; width: 100%; margin-left: auto; margin-right: auto; }
        .content-wrapper { display: flex; gap: 24px; max-width: 900px; width: 100%; }
        .card { background: #edf5f1; border-radius: 12px; box-shadow: 0 6px 15px rgba(15, 46, 34, 0.06); border: 1px solid #cddcd4; overflow: hidden; }
        .card-profile { width: 300px; text-align: center; padding: 40px 20px; display: flex; flex-direction: column; align-items: center; background: #fff; }
        .profile-img { width: 110px; height: 110px; border-radius: 50%; border: 3px solid #16a34a; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-bottom: 15px; }
        .profile-name { font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
        .profile-role { color: #64748b; font-size: 13px; font-weight: 600; margin-bottom: 15px; }
        .badge-verified { padding: 8px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 6px; }
        .card-form { flex: 1; display: flex; flex-direction: column; }
        .card-header { padding: 20px 25px; font-size: 15px; font-weight: 700; color: #fff; border-bottom: 1px solid #cddcd4; background: linear-gradient(to right, #0f2e22, #164332); }
        .card-body { padding: 30px; }
        label { display: block; font-size: 11px; font-weight: 700; color: #4a5d4e; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        input { width: 100%; padding: 12px 14px; border-radius: 6px; border: 1px solid #cddcd4; background: #f4f9f6; outline: none; font-size: 14px; font-weight: 600; color: #1e293b; margin-bottom: 20px; transition: 0.2s; }
        input:focus { border-color: #16a34a; background: #fff; }
        .btn-simpan { background: #fbbf24; color: #0a2218; border: none; padding: 14px; width: 100%; border-radius: 6px; font-weight: 700; cursor: pointer; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; transition: 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-simpan:hover { background: #f59e0b; }
    </style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="sidebar-brand">KAS HIMSI</div>
        <div class="profile-side">
            <div class="avatar"></div>
            <h4><?php echo htmlspecialchars($label_sidebar); ?></h4>
            <div class="status-online">● ONLINE</div>
        </div>
        <div class="nav-group">
            <?php if($role === 'bendahara_himsi'): ?>
                <a href="dashboard.php" class="nav-item">Dashboard</a>
                <a href="transaksi.php" class="nav-item">Transaksi</a>
                <a href="laporan.php" class="nav-item">Laporan</a>
                <a href="iuran.php" class="nav-item">Setoran Kelas</a>
                <a href="pengaturan.php" class="nav-item active">Pengaturan</a>
            <?php else: ?>
                <a href="dashboard.php" class="nav-item">Dashboard</a>
                <a href="iuran.php" class="nav-item">Iuran Anggota</a>
                <a href="laporan.php" class="nav-item">Laporan</a>
                <a href="pengaturan.php" class="nav-item active">Pengaturan</a>
            <?php endif; ?>
        </div>
    </div>
    <a href="../auth/logout.php" class="btn-logout">Keluar</a>
</div>

<div class="main">
    <h1 class="welcome-text">Pengaturan Akun</h1>
    <div class="content-wrapper">
        <div class="card card-profile">
            <img src="../assets/Logo.jpeg" class="profile-img" alt="Profile">
            <h3 class="profile-name"><?php echo htmlspecialchars($data['username'] ?? $user_now); ?></h3>
            <p class="profile-role"><?php echo htmlspecialchars($label_role); ?></p>
            <div class="badge-verified" style="background:<?php echo $badge_bg; ?>;color:<?php echo $badge_color; ?>;">
                <?php echo htmlspecialchars($badge_text); ?>
            </div>
        </div>
        <div class="card card-form">
            <div class="card-header"><?php echo htmlspecialchars($card_header); ?></div>
            <div class="card-body">
                <form method="POST">
                    <label>Username Baru</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($data['username'] ?? $user_now); ?>" required autocomplete="off">
                    
                    <label>Password Baru (Kosongkan jika tidak ingin diubah)</label>
                    <input type="password" name="password" placeholder="Masukkan password baru">
                    
                    <button type="submit" name="simpan" class="btn-simpan">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>