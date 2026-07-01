<?php 
include '../config/koneksi.php'; 
session_start();

if(!isset($_SESSION['log'])){ 
    header("location:../index.php"); 
    exit; 
}

// Hanya bendahara_himsi yang boleh akses
$role = $_SESSION['role'] ?? 'bendahara_himsi';
if($role !== 'bendahara_himsi'){
    header("location:dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - KAS HIMSI</title>
    <style>
        /* CSS RESET & BASE STYLES */
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; }
        body { background-color: #e2ece6; display: flex; color: #2d3748; }
        
        /* SIDEBAR COMPONENT */
        .sidebar { width: 260px; background: #0f2e22; height: 100vh; position: fixed; color: #fff; padding-bottom: 25px; display: flex; flex-direction: column; justify-content: space-between; z-index: 100; box-shadow: 4px 0 15px rgba(0,0,0,0.05); }
        .sidebar-brand { background: #0a2218; padding: 22px 20px; text-align: center; font-size: 18px; font-weight: 700; letter-spacing: 1.5px; border-bottom: 1px solid rgba(255,255,255,0.05); color: #fbbf24; }
        .profile { text-align: center; padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(0,0,0,0.15); }
        .avatar { width: 75px; height: 75px; border-radius: 50%; margin: 0 auto 12px; border: 3px solid #fbbf24; background: url('../assets/Logo.jpeg') center/cover; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .profile h4 { font-size: 13px; margin-bottom: 5px; font-weight: 600; text-transform: uppercase; color: #f1f5f9; letter-spacing: 0.5px; }
        .status-online { font-size: 11px; color: #4ade80; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .nav-group { margin-top: 20px; display: flex; flex-direction: column; gap: 4px; padding: 0 8px; }
        .nav-item { padding: 12px 20px; display: flex; align-items: center; gap: 14px; color: #94a3b8; text-decoration: none; font-size: 14px; transition: 0.2s; border-radius: 8px; }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .active { background: #fbbf24; color: #0a2218; font-weight: 600; }
        .btn-logout { background: #ef4444; color: #fff; padding: 12px; margin: 0 20px; text-align: center; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.2s; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); }
        .btn-logout:hover { background: #dc2626; }

        /* MAIN LAYOUT WRAPPER */
        .main { margin-left: 260px; width: calc(100% - 260px); }
        .content-body { padding: 40px; }
        .welcome-text { font-size: 26px; font-weight: 700; color: #0f2e22; margin-bottom: 25px; }
        
        /* CARD COMPONENTS */
        .content-box { background: #edf5f1; border-radius: 12px; box-shadow: 0 6px 15px rgba(15, 46, 34, 0.06); overflow: hidden; border: 1px solid #cddcd4; margin-bottom: 30px; }
        .header-box { padding: 20px 25px; font-size: 16px; font-weight: 700; color: #fff; border-bottom: 1px solid #cddcd4; background: linear-gradient(to right, #0f2e22, #164332); display: flex; align-items: center; gap: 10px; }
        .header-box-masuk { padding: 20px 25px; font-size: 16px; font-weight: 700; color: #fff; border-bottom: 1px solid #cddcd4; background: linear-gradient(to right, #14532d, #166534); display: flex; align-items: center; gap: 10px; }
        
        /* FORM COMPONENTS */
        .form-padding { padding: 25px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        label { display: block; font-size: 11px; font-weight: 700; color: #4a5d4e; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        input, select, textarea { width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #cddcd4; background: #f4f9f6; outline: none; font-size: 14px; font-weight: 600; color: #1e293b; transition: 0.2s; }
        input:focus, select:focus, textarea:focus { border-color: #16a34a; background: #fff; box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1); }
        .btn-simpan { background: #fbbf24; color: #0a2218; border: none; padding: 14px; width: 100%; border-radius: 6px; font-weight: 700; cursor: pointer; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; transition: 0.2s; box-shadow: 0 4px 10px rgba(251, 191, 36, 0.2); display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-simpan:hover { background: #f59e0b; }
        .btn-simpan-masuk { background: #16a34a; color: #fff; border: none; padding: 14px; width: 100%; border-radius: 6px; font-weight: 700; cursor: pointer; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; transition: 0.2s; box-shadow: 0 4px 10px rgba(22, 163, 74, 0.2); display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-simpan-masuk:hover { background: #15803d; }

        /* TABLE STYLES */
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #d7e6de; color: #2d4236; font-size: 12px; font-weight: 700; padding: 16px 24px; border-bottom: 2px solid #b3cbd1; text-transform: uppercase; letter-spacing: 0.5px; }
        tr { border-bottom: 1px solid #dcdfdc; transition: background 0.15s; }
        tr:hover { background: #e0ece6; }
        td { padding: 16px 24px; font-size: 14px; color: #1e293b; font-weight: 500; vertical-align: middle; }
        
        /* COMPONENT BADGES & ACTIONS */
        .badge { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
        .badge-keluar { background: #dc2626; color: #fff; }
        .badge-masuk { background: #16a34a; color: #fff; }
        
        .btn-hapus { background: #ef4444; color: #fff; text-decoration: none; font-weight: 700; padding: 6px 14px; border-radius: 6px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border: none; cursor: pointer; }
        .btn-hapus:hover { background: #b91c1c; }
        
        /* SVG Icon Style */
        .svg-icon { width: 16px; height: 16px; fill: currentColor; display: inline-block; vertical-align: middle; }
    </style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="sidebar-brand">KAS HIMSI</div>
        <div class="profile">
            <div class="avatar"></div>
            <h4>BENDAHARA HIMSI</h4>
            <div class="status-online">● ONLINE</div>
        </div>
        <div class="nav-group">
            <a href="dashboard.php" class="nav-item">Dashboard</a>
            <a href="transaksi.php" class="nav-item active">Transaksi</a>
            <a href="laporan.php" class="nav-item">Laporan</a>
            <a href="iuran.php" class="nav-item">Setoran Kelas</a>
            <a href="pengaturan.php" class="nav-item">Pengaturan</a>
        </div>
    </div>
    <a href="../auth/logout.php" class="btn-logout">Keluar</a>
</div>

<div class="main">
    <div class="content-body">
        <h2 class="welcome-text">Pengelolaan Transaksi</h2>

        <!-- ========== FORM PENGELUARAN ========== -->
        <div class="content-box">
            <div class="header-box">
                <svg class="svg-icon" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                <span>Tambah Transaksi Pengeluaran</span>
            </div>
            <div class="form-padding">
                <form action="../actions/proses_transaksi.php?aksi=tambah" method="POST">
                    <input type="hidden" name="tipe" value="Keluar">
                    <div class="form-grid">
                        <div>
                            <label>Tanggal</label>
                            <input type="date" name="tgl" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div>
                            <label>Kategori Pengeluaran</label>
                            <input type="text" name="kat" placeholder="Contoh: ATK, Konsumsi, Kegiatan" required>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div>
                            <label>Nominal (Rp)</label>
                            <input type="number" name="nom" placeholder="Masukkan angka saja" required>
                        </div>
                        <div>
                            <label>Keterangan (Opsional)</label>
                            <input type="text" name="ket" placeholder="Keterangan tambahan...">
                        </div>
                    </div>
                    <input type="hidden" name="angkatan" value="">
                    <button type="submit" class="btn-simpan">
                        <svg class="svg-icon" viewBox="0 0 24 24"><path d="M17 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10v4z"/></svg>
                        Simpan Pengeluaran
                    </button>
                </form>
            </div>
        </div>

        <!-- ========== TABEL RIWAYAT PENGELUARAN ========== -->
        <div class="content-box">
            <div class="header-box">
                <svg class="svg-icon" viewBox="0 0 24 24"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                <span>Riwayat Pengeluaran</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">NO</th>
                        <th style="width: 140px;">TANGGAL</th>
                        <th>KATEGORI</th>
                        <th>KETERANGAN</th>
                        <th style="text-align: right; width: 180px;">JUMLAH NOMINAL</th>
                        <th style="text-align: center; width: 100px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = mysqli_query($conn, "SELECT * FROM transaksi WHERE tipe='Keluar' ORDER BY id DESC");
                    if ($res && mysqli_num_rows($res) > 0) {
                        $no = 1;
                        while($d = mysqli_fetch_assoc($res)){
                            $tgl_display = $d['tgl_transaksi'] ?? $d['tanggal'] ?? '-';
                            $ket = !empty($d['keterangan']) ? $d['keterangan'] : '-';
                            echo "<tr>
                                    <td style='text-align: center; font-weight: 600; color: #4a5d4e;'>" . $no++ . "</td>
                                    <td style='white-space: nowrap;'>" . date('d M Y', strtotime($tgl_display)) . "</td>
                                    <td style='font-weight: 600; color: #0a2218;'>{$d['kategori']}</td>
                                    <td style='color: #64748b;'>{$ket}</td>
                                    <td style='text-align: right; font-weight: 700; color: #dc2626;'>Rp " . number_format($d['nominal'], 0, ',', '.') . "</td>
                                    <td style='text-align: center;'>
                                        <a href='../actions/proses_transaksi.php?aksi=hapus&id={$d['id']}' class='btn-hapus' onclick='return confirm(\"Yakin ingin menghapus data pengeluaran ini?\")'>
                                            Hapus
                                        </a>
                                    </td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; color:#556b5c; padding:40px;'>Belum ada data pengeluaran</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- ========== FORM PEMASUKAN ========== -->
        <div class="content-box">
            <div class="header-box-masuk">
                <svg class="svg-icon" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-4H7l5-5 5 5h-4v4z"/></svg>
                <span>Tambah Transaksi Pemasukan</span>
            </div>
            <div class="form-padding">
                <form action="../actions/proses_transaksi.php?aksi=tambah_masuk" method="POST">
                    <input type="hidden" name="tipe" value="Masuk">
                    <div class="form-grid">
                        <div>
                            <label>Tanggal</label>
                            <input type="date" name="tgl" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div>
                            <label>Sumber Pemasukan</label>
                            <select name="sumber" id="sumber_pemasukan" required onchange="toggleSumberLain(this.value)">
                                <option value="">-- Pilih Sumber --</option>
                                <option value="Setoran Kelas">Setoran Kelas</option>
                                <option value="Hadiah / Penghargaan">Hadiah / Penghargaan</option>
                                <option value="Donasi">Donasi</option>
                                <option value="Dana Kegiatan">Dana Kegiatan</option>
                                <option value="Sponsorship">Sponsorship</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-grid" id="row_sumber_lain" style="display:none;">
                        <div></div>
                        <div>
                            <label>Sebutkan Sumber Lainnya</label>
                            <input type="text" name="sumber_lain" id="sumber_lain" placeholder="Contoh: Penjualan merchandise...">
                        </div>
                    </div>
                    <div class="form-grid">
                        <div>
                            <label>Nominal (Rp)</label>
                            <input type="number" name="nom" placeholder="Masukkan angka saja" required>
                        </div>
                        <div>
                            <label>Keterangan (Opsional)</label>
                            <input type="text" name="ket" placeholder="Contoh: Hadiah lomba debat tingkat provinsi...">
                        </div>
                    </div>
                    <input type="hidden" name="angkatan" value="">
                    <button type="submit" class="btn-simpan-masuk">
                        <svg class="svg-icon" viewBox="0 0 24 24"><path d="M17 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10v4z"/></svg>
                        Simpan Pemasukan
                    </button>
                </form>
            </div>
        </div>

        <!-- ========== TABEL RIWAYAT PEMASUKAN ========== -->
        <div class="content-box">
            <div class="header-box-masuk">
                <svg class="svg-icon" viewBox="0 0 24 24"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                <span>Riwayat Pemasukan</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">NO</th>
                        <th style="width: 140px;">TANGGAL</th>
                        <th>SUMBER</th>
                        <th>KETERANGAN</th>
                        <th style="text-align: right; width: 180px;">JUMLAH NOMINAL</th>
                        <th style="text-align: center; width: 100px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res_masuk = mysqli_query($conn, "SELECT * FROM transaksi WHERE tipe='Masuk' ORDER BY id DESC");
                    if ($res_masuk && mysqli_num_rows($res_masuk) > 0) {
                        $no2 = 1;
                        while($d2 = mysqli_fetch_assoc($res_masuk)){
                            $tgl2 = $d2['tgl_transaksi'] ?? $d2['tanggal'] ?? '-';
                            $ket2 = !empty($d2['keterangan']) ? $d2['keterangan'] : '-';
                            echo "<tr>
                                    <td style='text-align: center; font-weight: 600; color: #4a5d4e;'>" . $no2++ . "</td>
                                    <td style='white-space: nowrap;'>" . date('d M Y', strtotime($tgl2)) . "</td>
                                    <td style='font-weight: 600; color: #14532d;'>{$d2['kategori']}</td>
                                    <td style='color: #64748b;'>{$ket2}</td>
                                    <td style='text-align: right; font-weight: 700; color: #16a34a;'>Rp " . number_format($d2['nominal'], 0, ',', '.') . "</td>
                                    <td style='text-align: center;'>
                                        <a href='../actions/proses_transaksi.php?aksi=hapus&id={$d2['id']}' class='btn-hapus' onclick='return confirm(\"Yakin ingin menghapus data pemasukan ini?\")'>
                                            Hapus
                                        </a>
                                    </td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; color:#556b5c; padding:40px;'>Belum ada data pemasukan</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
function toggleSumberLain(val) {
    var row = document.getElementById('row_sumber_lain');
    var input = document.getElementById('sumber_lain');
    if (val === 'Lainnya') {
        row.style.display = 'grid';
        input.required = true;
    } else {
        row.style.display = 'none';
        input.required = false;
        input.value = '';
    }
}
</script>

</body>
</html>