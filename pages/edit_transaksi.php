<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['log'])) {
    header("location:../index.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id'] ?? '');
if (empty($id)) {
    header("location:dashboard.php");
    exit;
}

// Ambil data lama
$query = mysqli_query($conn, "SELECT * FROM transaksi WHERE id = '$id'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='dashboard.php';</script>";
    exit;
}

// Logika Simpan Update
if (isset($_POST['update'])) {
    $tipe      = mysqli_real_escape_string($conn, $_POST['tipe']);
    $nominal   = mysqli_real_escape_string($conn, $_POST['nominal']);
    $tanggal   = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $keterangan= mysqli_real_escape_string($conn, $_POST['keterangan']);

    $update = mysqli_query($conn, "UPDATE transaksi SET 
        tipe='$tipe', nominal='$nominal', tanggal='$tanggal', 
        tgl_transaksi='$tanggal', kategori='$kategori', keterangan='$keterangan' 
        WHERE id='$id'");
    if ($update) {
        echo "<script>alert('Perubahan berhasil disimpan!'); window.location.href='transaksi.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - KAS HIMSI</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; }
        body { background-color: #e2ece6; display: flex; align-items: center; justify-content: center; min-height: 100vh; color: #2d3748; }
        
        .form-card { background: #edf5f1; width: 100%; max-width: 450px; padding: 35px 30px; border-radius: 12px; box-shadow: 0 6px 15px rgba(15, 46, 34, 0.08); border: 1px solid #cddcd4; border-top: 5px solid #16a34a; }
        h2 { font-size: 22px; color: #0f2e22; margin-bottom: 25px; text-align: center; font-weight: 700; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 11px; font-weight: 700; color: #4a5d4e; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        input, select { width: 100%; padding: 12px 14px; font-size: 14px; border: 1px solid #c8d6cd; border-radius: 6px; outline: none; background-color: #fff; color: #2d3748; font-weight: 600; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        input:focus, select:focus { border-color: #16a34a; box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1); }
        
        .btn-group { display: flex; gap: 12px; margin-top: 30px; }
        button, .btn-batal { flex: 1; padding: 12px; font-size: 14px; font-weight: 700; border-radius: 6px; text-align: center; text-decoration: none; cursor: pointer; border: none; transition: 0.2s; }
        
        button { background: #fbbf24; color: #0a2218; box-shadow: 0 4px 10px rgba(251, 191, 36, 0.15); }
        button:hover { background: #f59e0b; }
        .btn-batal { background: #d7e6de; color: #2d4236; border: 1px solid #b3cbd1; }
        .btn-batal:hover { background: #cddcd4; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Edit Data Transaksi</h2>
    <form method="POST">
        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= htmlspecialchars($data['tanggal'] ?? $data['tgl_transaksi'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Transaksi</label>
            <select name="tipe" required>
                <option value="Masuk" <?= $data['tipe'] == 'Masuk' ? 'selected' : '' ?>>Pemasukan (Masuk)</option>
                <option value="Keluar" <?= $data['tipe'] == 'Keluar' ? 'selected' : '' ?>>Pengeluaran (Keluar)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="kategori" value="<?= htmlspecialchars($data['kategori'] ?? '') ?>" required placeholder="Contoh: ATK, Konsumsi, Setoran Kelas">
        </div>
        
        <div class="form-group">
            <label>Jumlah Nominal (Rp)</label>
            <input type="number" name="nominal" value="<?= htmlspecialchars($data['nominal']) ?>" required min="1">
        </div>

        <div class="form-group">
            <label>Keterangan (Opsional)</label>
            <input type="text" name="keterangan" value="<?= htmlspecialchars($data['keterangan'] ?? '') ?>" placeholder="Keterangan tambahan...">
        </div>
        
        <div class="btn-group">
            <a href="transaksi.php" class="btn-batal">Batal</a>
            <button type="submit" name="update">Simpan Perubahan</button>
        </div>
    </form>
</div>

</body>
</html>