<?php 
include '../config/koneksi.php'; 
session_start();

if (!isset($_SESSION['log'])) { 
    header("location:../index.php"); 
    exit;
}

$role = $_SESSION['role'] ?? 'bendahara_himsi';
$user = $_SESSION['user'] ?? '';

$query_stats = mysqli_query($conn, "SELECT 
    SUM(CASE WHEN tipe='Masuk' THEN nominal ELSE 0 END) as masuk,
    SUM(CASE WHEN tipe='Keluar' THEN nominal ELSE 0 END) as keluar,
    COUNT(id) as total_transaksi
    FROM transaksi");
$stats = mysqli_fetch_assoc($query_stats);

$total_masuk  = $stats['masuk'] ?? 0;
$total_keluar = $stats['keluar'] ?? 0;
$saldo        = $total_masuk - $total_keluar;
$count        = $stats['total_transaksi'] ?? 0;

$bulan_ini = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('n');
$tahun_ini = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$bulan_indo_full = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                    7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];

if($role === 'bendahara_2023') {
    $q_iuran = mysqli_query($conn, "SELECT SUM(nominal) as total, COUNT(id) as jml FROM iuran_kelas WHERE bulan='$bulan_ini' AND tahun='$tahun_ini'");
    $d_iuran = mysqli_fetch_assoc($q_iuran);
    $iuran_bulan_ini = $d_iuran['total'] ?? 0;
    $jml_bayar = $d_iuran['jml'] ?? 0;
    // Total anggota
    $q_total_anggota = mysqli_query($conn, "SELECT COUNT(id) as total FROM anggota_2023");
    $d_total_anggota = mysqli_fetch_assoc($q_total_anggota);
    $total_anggota = $d_total_anggota['total'] ?? 0;
    // Anggota belum bayar bulan ini (ada di anggota_2023 tapi NIM-nya tidak ada di iuran_kelas bulan ini)
    $q_belum = mysqli_query($conn, "SELECT COUNT(id) as c FROM anggota_2023 WHERE nim NOT IN (SELECT nim FROM iuran_kelas WHERE bulan='$bulan_ini' AND tahun='$tahun_ini')");
    $d_belum = mysqli_fetch_assoc($q_belum);
    $belum_bayar = $d_belum['c'] ?? 0;
    // Saldo kas kelas = total semua iuran - total yang sudah disetor ke HIMSI
    $q_total_iuran = mysqli_query($conn, "SELECT SUM(nominal) as total FROM iuran_kelas WHERE dicatat_oleh='$user'");
    $d_total_iuran = mysqli_fetch_assoc($q_total_iuran);
    $total_semua_iuran = $d_total_iuran['total'] ?? 0;
    $q_setor_diterima = mysqli_query($conn, "SELECT SUM(nominal) as total FROM setoran_kelas WHERE dari_user='$user' AND status='Diterima'");
    $d_setor_diterima = mysqli_fetch_assoc($q_setor_diterima);
    $total_sudah_setor = $d_setor_diterima['total'] ?? 0;
    $saldo_kelas = $total_semua_iuran - $total_sudah_setor;
} else {
    $q_notif = mysqli_query($conn, "SELECT COUNT(id) as c FROM setoran_kelas WHERE status='Menunggu'");
    $d_notif = mysqli_fetch_assoc($q_notif);
    $notif_menunggu = $d_notif['c'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KAS HIMSI</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; }
        body { background-color: #e2ece6; display: flex; color: #2d3748; }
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
        .notif-badge { background: #ef4444; color: #fff; border-radius: 50%; width: 20px; height: 20px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; margin-left: auto; }
        .main { margin-left: 260px; width: calc(100% - 260px); }
        .content-body { padding: 40px; }
        .welcome-text { font-size: 26px; font-weight: 700; color: #0f2e22; margin-bottom: 25px; }
        .grid-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-box { border-radius: 12px; padding: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 10px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.02); }
        .stat-saldo { border-left: 5px solid #2563eb; background: linear-gradient(to right, #e6f0fa, #fff); }
        .stat-masuk { border-left: 5px solid #16a34a; background: linear-gradient(to right, #e6f4ea, #fff); }
        .stat-keluar { border-left: 5px solid #dc2626; background: linear-gradient(to right, #fce8e6, #fff); }
        .stat-total { border-left: 5px solid #7c3aed; background: linear-gradient(to right, #f3e8ff, #fff); }
        .stat-info p { font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-info h3 { font-size: 20px; color: #1e293b; font-weight: 700; margin-top: 6px; white-space: nowrap; }
        .stat-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border: 1px solid #edf2f7; }
        .content-box { background: #edf5f1; border-radius: 12px; box-shadow: 0 6px 15px rgba(15, 46, 34, 0.06); overflow: hidden; border: 1px solid #cddcd4; }
        .header-box { padding: 20px 25px; font-size: 16px; font-weight: 700; color: #fff; border-bottom: 1px solid #cddcd4; background: linear-gradient(to right, #0f2e22, #164332); display: flex; justify-content: space-between; align-items: center; }
        .btn-tambah { background: #fbbf24; color: #0a2218; padding: 10px 18px; font-size: 13px; border-radius: 6px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 8px; transition: 0.2s; }
        .btn-tambah:hover { background: #f59e0b; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #d7e6de; color: #2d4236; font-size: 12px; font-weight: 700; padding: 16px 24px; border-bottom: 2px solid #b3cbd1; text-transform: uppercase; letter-spacing: 0.5px; }
        tr { border-bottom: 1px solid #dcdfdc; transition: background 0.15s; }
        tr:hover { background: #e0ece6; }
        td { padding: 16px 24px; font-size: 14px; color: #1e293b; font-weight: 500; vertical-align: middle; }
        .badge { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
        .badge-masuk { background: #16a34a; color: #fff; }
        .badge-keluar { background: #dc2626; color: #fff; }
        .action-group { display: flex; gap: 6px; justify-content: center; }
        .btn-edit { background: #2563eb; color: #fff; text-decoration: none; font-weight: 700; padding: 6px 12px; border-radius: 6px; font-size: 12px; display: inline-flex; align-items: center; gap: 4px; transition: 0.2s; }
        .btn-edit:hover { background: #1d4ed8; }
        .btn-hapus { background: #ef4444; color: #fff; text-decoration: none; font-weight: 700; padding: 6px 12px; border-radius: 6px; font-size: 12px; display: inline-flex; align-items: center; gap: 4px; transition: 0.2s; border: none; cursor: pointer; }
        .btn-hapus:hover { background: #b91c1c; }
    </style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="sidebar-brand">KAS HIMSI</div>
        <div class="profile">
            <div class="avatar"></div>
            <h4><?= ($role === 'bendahara_himsi') ? 'BENDAHARA HIMSI' : 'BENDAHARA 2023' ?></h4>
            <div class="status-online">● ONLINE</div>
        </div>
        <div class="nav-group">
            <a href="dashboard.php" class="nav-item active">Dashboard</a>
            <?php if($role === 'bendahara_himsi'): ?>
                <a href="transaksi.php" class="nav-item">Transaksi</a>
                <a href="laporan.php" class="nav-item">Laporan</a>
                <a href="iuran.php" class="nav-item">Setoran Kelas <?php if(!empty($notif_menunggu) && $notif_menunggu > 0): ?><span class="notif-badge"><?=$notif_menunggu?></span><?php endif; ?></a>
                <a href="pengaturan.php" class="nav-item">Pengaturan</a>
            <?php else: ?>
                <a href="iuran.php" class="nav-item">Iuran Anggota</a>
                <a href="laporan.php" class="nav-item">Laporan</a>
                <a href="pengaturan.php" class="nav-item">Pengaturan</a>
            <?php endif; ?>
        </div>
    </div>
    <a href="../auth/logout.php" class="btn-logout">Keluar</a>
</div>

<div class="main">
    <div class="content-body">
        <h2 class="welcome-text">
            <?= ($role === 'bendahara_himsi') ? 'Dashboard Bendahara HIMSI' : 'Dashboard Bendahara Kelas 2023' ?>
        </h2>

        <?php if($role === 'bendahara_himsi'): ?>
            <div class="grid-stats">
                <div class="stat-box stat-saldo"><div class="stat-info"><p>Saldo Kas HIMSI</p><h3 style="color:#2563eb;">Rp <?= number_format($saldo, 0, ',', '.') ?></h3></div><div class="stat-icon"><svg style="width:24px;height:24px;fill:#2563eb;" viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg></div></div>
                <div class="stat-box stat-masuk"><div class="stat-info"><p>Total Pemasukan</p><h3 style="color:#16a34a;">Rp <?= number_format($total_masuk, 0, ',', '.') ?></h3></div><div class="stat-icon"><svg style="width:24px;height:24px;fill:#16a34a;" viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6h-6z"/></svg></div></div>
                <div class="stat-box stat-keluar"><div class="stat-info"><p>Total Pengeluaran</p><h3 style="color:#dc2626;">Rp <?= number_format($total_keluar, 0, ',', '.') ?></h3></div><div class="stat-icon"><svg style="width:24px;height:24px;fill:#dc2626;" viewBox="0 0 24 24"><path d="M16 18l2.29-2.29-4.88-4.88-4 4L2 7.41 3.41 6l6 6 4-4 6.3 6.29L22 12v6h-6z"/></svg></div></div>
                <div class="stat-box stat-total"><div class="stat-info"><p>Total Transaksi</p><h3 style="color:#7c3aed;"><?= $count ?> Data</h3></div><div class="stat-icon"><svg style="width:24px;height:24px;fill:#7c3aed;" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg></div></div>
            </div>
            
            <div class="content-box">
                <div class="header-box">
                    <span>Transaksi Terbaru</span>
                    <a href="transaksi.php" class="btn-tambah">+ Tambah Transaksi</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width:60px;text-align:center;">NO</th>
                            <th style="width:140px;">TANGGAL</th>
                            <th>KATEGORI</th>
                            <th style="text-align:right;width:180px;">NOMINAL</th>
                            <th style="text-align:center;width:120px;">TIPE</th>
                            <th style="text-align:center;width:160px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id DESC LIMIT 10");
                        if($res && mysqli_num_rows($res) > 0) {
                            $no = 1;
                            while($d = mysqli_fetch_assoc($res)) {
                                $tgl = $d['tgl_transaksi'] ?? $d['tanggal'] ?? '-';
                                $badge = ($d['tipe'] == 'Masuk') ? 'badge-masuk' : 'badge-keluar';
                                echo "<tr>
                                    <td style='text-align:center;font-weight:600;color:#4a5d4e;'>{$no}</td>
                                    <td>" . date('d M Y', strtotime($tgl)) . "</td>
                                    <td style='font-weight:600;color:#0a2218;'>{$d['kategori']}</td>
                                    <td style='text-align:right;font-weight:700;'>Rp " . number_format($d['nominal'],0,',','.') . "</td>
                                    <td style='text-align:center;'><span class='badge {$badge}'>{$d['tipe']}</span></td>
                                    <td style='text-align:center;'>
                                        <div class='action-group'>
                                            <a href='edit_transaksi.php?id={$d['id']}' class='btn-edit'>✏️ Edit</a>
                                            <a href='../actions/proses_transaksi.php?aksi=hapus&id={$d['id']}' class='btn-hapus' onclick='return confirm(\"Yakin ingin menghapus?\")'>🗑️ Hapus</a>
                                        </div>
                                    </td>
                                </tr>";
                                $no++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="grid-stats" style="grid-template-columns: repeat(4, 1fr);">
                <div class="stat-box stat-saldo">
                    <div class="stat-info">
                        <p>Saldo Kas Kelas</p>
                        <h3 style="color:#2563eb;">Rp <?= number_format($saldo_kelas, 0, ',', '.') ?></h3>
                    </div>
                    <div class="stat-icon"><svg style="width:24px;height:24px;fill:#2563eb;" viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg></div>
                </div>
                <div class="stat-box stat-masuk">
                    <div class="stat-info">
                        <p>Iuran Terkumpul Bulan Ini</p>
                        <h3 style="color:#16a34a;">Rp <?= number_format($iuran_bulan_ini, 0, ',', '.') ?></h3>
                    </div>
                    <div class="stat-icon"><svg style="width:24px;height:24px;fill:#16a34a;" viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6h-6z"/></svg></div>
                </div>
                <div class="stat-box stat-total">
                    <div class="stat-info">
                        <p>Sudah Bayar Bulan Ini</p>
                        <h3 style="color:#7c3aed;"><?= $jml_bayar ?> / <?= $total_anggota ?> Anggota</h3>
                    </div>
                    <div class="stat-icon"><svg style="width:24px;height:24px;fill:#7c3aed;" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></div>
                </div>
                <div class="stat-box stat-keluar">
                    <div class="stat-info">
                        <p>Belum Bayar Bulan Ini</p>
                        <h3 style="color:#dc2626;"><?= $belum_bayar ?> Anggota</h3>
                    </div>
                    <div class="stat-icon"><svg style="width:24px;height:24px;fill:#dc2626;" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg></div>
                </div>
            </div>

            <div class="content-box">
                <div class="header-box">
                    <span>Rekap Iuran — <?= $bulan_indo_full[$bulan_ini] . ' ' . $tahun_ini ?></span>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <form method="GET" style="display:flex;align-items:center;gap:8px;margin:0;">
                            <select name="bulan" onchange="this.form.submit()" style="padding:7px 10px;border-radius:6px;border:none;font-size:13px;font-weight:600;background:#fff;color:#0a2218;cursor:pointer;">
                                <?php foreach($bulan_indo_full as $nb => $nm): ?>
                                    <option value="<?=$nb?>" <?= ($bulan_ini==$nb)?'selected':'' ?>><?=$nm?></option>
                                <?php endforeach; ?>
                            </select>
                            <select name="tahun" onchange="this.form.submit()" style="padding:7px 10px;border-radius:6px;border:none;font-size:13px;font-weight:600;background:#fff;color:#0a2218;cursor:pointer;">
                                <?php for($y=date('Y'); $y>=2023; $y--): ?>
                                    <option value="<?=$y?>" <?= ($tahun_ini==$y)?'selected':'' ?>><?=$y?></option>
                                <?php endfor; ?>
                            </select>
                        </form>
                        <a href="iuran.php" class="btn-tambah">+ Catat Iuran</a>
                    </div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width:50px;text-align:center;">NO</th>
                            <th>NIM</th>
                            <th>NAMA ANGGOTA</th>
                            <th>TANGGAL</th>
                            <th style="text-align:right;">NOMINAL</th>
                            <th style="text-align:center;width:160px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM iuran_kelas WHERE bulan='$bulan_ini' AND tahun='$tahun_ini' ORDER BY id ASC");
                        if($res && mysqli_num_rows($res) > 0) {
                            $no = 1;
                            while($row = mysqli_fetch_assoc($res)) {
                                echo "<tr>
                                    <td style='text-align:center;font-weight:600;'>{$no}</td>
                                    <td>{$row['nim']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>" . date('d M Y', strtotime($row['tanggal'])) . "</td>
                                    <td style='text-align:right;font-weight:700;'>Rp " . number_format($row['nominal'],0,',','.') . "</td>
                                    <td style='text-align:center;'>
                                        <div class='action-group'>
                                            <a href='edit_iuran.php?id={$row['id']}' class='btn-edit'>✏️ Edit</a>
                                            <a href='../actions/proses_iuran.php?aksi=hapus&id={$row['id']}' class='btn-hapus' onclick='return confirm(\"Yakin ingin menghapus?\")'>🗑️ Hapus</a>
                                        </div>
                                    </td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;padding:20px;'>Belum ada data.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    </div>
</div>
</body>
</html>