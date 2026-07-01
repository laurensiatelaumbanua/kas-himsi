<?php 
include '../config/koneksi.php'; 
session_start();

if(!isset($_SESSION['log'])){ 
    header("location:../index.php"); 
    exit;
}

$role = $_SESSION['role'] ?? 'bendahara_himsi';
$user = $_SESSION['user'] ?? '';

$bulan_indo_full = [
    1=>'Januari', 2=>'Februari', 3=>'Maret',    4=>'April',
    5=>'Mei',     6=>'Juni',     7=>'Juli',       8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November',  12=>'Desember'
];

if($role === 'bendahara_himsi') {
    $filter_bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;
    $filter_tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : 0;

    $where_himsi = '';
    if($filter_bulan > 0 && $filter_tahun > 0) {
        $where_himsi = "WHERE MONTH(tanggal)='$filter_bulan' AND YEAR(tanggal)='$filter_tahun'";
    } elseif($filter_tahun > 0) {
        $where_himsi = "WHERE YEAR(tanggal)='$filter_tahun'";
    } elseif($filter_bulan > 0) {
        $where_himsi = "WHERE MONTH(tanggal)='$filter_bulan'";
    }

    $res = mysqli_query($conn, "SELECT * FROM transaksi $where_himsi ORDER BY tanggal ASC, id ASC");

    if($filter_bulan > 0 && $filter_tahun > 0) {
        $label_bulan_himsi = $bulan_indo_full[$filter_bulan].' '.$filter_tahun;
    } elseif($filter_tahun > 0) {
        $label_bulan_himsi = 'Tahun '.$filter_tahun;
    } elseif($filter_bulan > 0) {
        $label_bulan_himsi = $bulan_indo_full[$filter_bulan].' (Semua Tahun)';
    } else {
        $label_bulan_himsi = 'Semua Periode';
    }
} else {
    $filter_bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('n');
    $filter_tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

    $res = mysqli_query($conn, "SELECT * FROM iuran_kelas 
        WHERE dicatat_oleh='$user' AND bulan='$filter_bulan' AND tahun='$filter_tahun' 
        ORDER BY tanggal ASC, id ASC");

    $q_setor = mysqli_query($conn, "SELECT SUM(nominal) as total_setor FROM setoran_kelas 
        WHERE dari_user='$user' AND status='Diterima'");
    $d_setor = mysqli_fetch_assoc($q_setor);
    $total_sudah_setor = $d_setor['total_setor'] ?? 0;

    $q_riwayat = mysqli_query($conn, "SELECT * FROM setoran_kelas 
        WHERE dari_user='$user' ORDER BY id DESC");
}

$tgl_cetak = date('d F Y, H:i');
$label_bulan = isset($filter_bulan) && $role !== 'bendahara_himsi' ? $bulan_indo_full[$filter_bulan].' '.$filter_tahun : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - KAS HIMSI</title>
    <style>
        /* ===== BASE ===== */
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; }
        body { background: #e2ece6; display: flex; color: #2d3748; }

        /* ===== SIDEBAR ===== */
        .sidebar { width: 260px; background: #0f2e22; height: 100vh; position: fixed; color: #fff; padding-bottom: 25px; display: flex; flex-direction: column; justify-content: space-between; z-index: 100; box-shadow: 4px 0 15px rgba(0,0,0,0.08); }
        .sidebar-brand { background: #0a2218; padding: 22px 20px; text-align: center; font-size: 18px; font-weight: 700; letter-spacing: 1.5px; border-bottom: 1px solid rgba(255,255,255,0.05); color: #fbbf24; }
        .profile { text-align: center; padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(0,0,0,0.15); }
        .avatar { width: 75px; height: 75px; border-radius: 50%; margin: 0 auto 12px; border: 3px solid #fbbf24; background: url('../assets/Logo.jpeg') center/cover; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .profile h4 { font-size: 13px; margin-bottom: 5px; font-weight: 600; text-transform: uppercase; color: #f1f5f9; letter-spacing: 0.5px; }
        .status-online { font-size: 11px; color: #4ade80; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .nav-group { margin-top: 20px; display: flex; flex-direction: column; gap: 4px; padding: 0 8px; }
        .nav-item { padding: 12px 20px; display: flex; align-items: center; gap: 14px; color: #94a3b8; text-decoration: none; font-size: 14px; transition: 0.2s; border-radius: 8px; }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .active { background: #fbbf24; color: #0a2218; font-weight: 700; }
        .btn-logout { background: #ef4444; color: #fff; padding: 12px; margin: 0 20px; text-align: center; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.2s; }
        .btn-logout:hover { background: #dc2626; }

        /* ===== MAIN ===== */
        .main { margin-left: 260px; width: calc(100% - 260px); }
        .content-body { padding: 36px 40px; }

        /* ===== PAGE HEADER ===== */
        .page-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 28px; }
        .page-title { font-size: 24px; font-weight: 700; color: #0f2e22; }
        .page-subtitle { font-size: 13px; color: #64748b; margin-top: 4px; font-weight: 500; }

        /* ===== FILTER BAR ===== */
        .filter-bar { display: flex; align-items: center; gap: 8px; }
        .filter-bar select { padding: 9px 14px; border-radius: 8px; border: 1.5px solid #cddcd4; font-size: 13px; font-weight: 600; background: #fff; color: #0a2218; cursor: pointer; outline: none; transition: 0.2s; }
        .filter-bar select:focus { border-color: #16a34a; }

        /* ===== CARD ===== */
        .card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(15,46,34,0.07); border: 1px solid #e2ebe6; margin-bottom: 28px; overflow: hidden; }
        .card-header { padding: 18px 26px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e8f0eb; }
        .card-header-dark { background: linear-gradient(135deg, #0f2e22 0%, #1a4433 100%); }
        .card-header-green { background: linear-gradient(135deg, #14532d 0%, #166534 100%); }
        .card-title { font-size: 15px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 10px; }
        .card-title-icon { width: 32px; height: 32px; background: rgba(255,255,255,0.12); border-radius: 8px; display: flex; align-items: center; justify-content: center; }

        /* ===== PRINT BUTTON ===== */
        .btn-print { background: #fbbf24; color: #0a2218; padding: 9px 16px; font-size: 12px; border-radius: 7px; font-weight: 700; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 7px; transition: 0.2s; letter-spacing: 0.3px; box-shadow: 0 2px 8px rgba(251,191,36,0.3); }
        .btn-print:hover { background: #f59e0b; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(251,191,36,0.4); }

        /* ===== TABLE ===== */
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #f0f7f3; color: #2d5a3d; font-size: 11px; font-weight: 700; padding: 13px 22px; border-bottom: 2px solid #d4e8db; text-transform: uppercase; letter-spacing: 0.8px; white-space: nowrap; }
        tbody tr { border-bottom: 1px solid #eef3f0; transition: background 0.12s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f5fbf7; }
        tbody td { padding: 14px 22px; font-size: 14px; color: #334155; font-weight: 500; vertical-align: middle; }

        /* ===== SUMMARY ROW ===== */
        .summary-row { background: #f0f7f3 !important; border-top: 2px solid #c8e0d0 !important; }
        .summary-row td { font-weight: 700 !important; color: #0f2e22 !important; font-size: 13px !important; padding: 14px 22px !important; }
        .summary-row:hover { background: #e8f4ee !important; }

        /* ===== BADGES ===== */
        .badge { padding: 5px 13px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; letter-spacing: 0.3px; }
        .badge-diterima { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
        .badge-menunggu { background: #fef9c3; color: #a16207; border: 1px solid #fde047; }
        .badge-ditolak  { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
        .badge-dot { width: 6px; height: 6px; border-radius: 50%; display: inline-block; }
        .dot-diterima { background: #16a34a; }
        .dot-menunggu  { background: #ca8a04; }
        .dot-ditolak   { background: #dc2626; }

        /* ===== NO DATA ===== */
        .no-data { text-align: center; padding: 50px 20px; color: #94a3b8; }
        .no-data svg { width: 40px; height: 40px; fill: #cbd5e1; margin-bottom: 12px; }
        .no-data p { font-size: 14px; font-weight: 500; }

        /* ===== SVG ICON ===== */
        .svg-icon { width: 15px; height: 15px; fill: currentColor; display: inline-block; vertical-align: middle; }

        /* ===== PRINT HEADER (hidden on screen) ===== */
        .print-header { display: none; }

        /* ===== PRINT STYLES ===== */
        @media print {
            @page { margin: 12mm 12mm 12mm 12mm; size: A4 portrait; }

            .sidebar, .btn-print, .filter-bar, .page-header { display: none !important; }
            .main { margin-left: 0 !important; width: 100% !important; }
            .content-body { padding: 0 !important; }
            body { background: #fff !important; display: block !important; }

            .print-header {
                display: block !important;
                text-align: center;
                border-bottom: 3px double #0f2e22;
                padding-bottom: 10px;
                margin-bottom: 14px;
            }
            .print-header .kop-logo {
                width: 55px;
                height: 55px;
                border-radius: 50%;
                object-fit: cover;
                margin-bottom: 6px;
                border: 2px solid #0f2e22;
            }
            .print-header .kop-org {
                font-size: 18px;
                font-weight: 900;
                color: #0f2e22;
                letter-spacing: 2px;
                text-transform: uppercase;
                margin-bottom: 2px;
            }
            .print-header .kop-sub {
                font-size: 11px;
                color: #334155;
                margin-bottom: 2px;
            }
            .print-header .kop-judul {
                font-size: 14px;
                font-weight: 700;
                color: #0f2e22;
                margin-top: 6px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .print-header .kop-periode {
                font-size: 11px;
                color: #475569;
                margin-top: 2px;
            }
            .print-header .kop-cetak {
                font-size: 10px;
                color: #94a3b8;
                margin-top: 3px;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #bbb !important;
                margin-bottom: 14px !important;
                border-radius: 0 !important;
                overflow: visible !important;
            }
            .card-header-dark, .card-header-green {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .card-header {
                padding: 10px 14px !important;
            }
            .card-title { font-size: 12px !important; }
            .card-title-icon { width: 24px !important; height: 24px !important; }

            thead th {
                background: #e8f5ee !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                padding: 8px 10px !important;
                font-size: 9px !important;
            }
            tbody td {
                padding: 7px 10px !important;
                font-size: 11px !important;
            }
            .summary-row td {
                padding: 7px 10px !important;
                font-size: 10px !important;
            }
            .summary-row {
                background: #e8f5ee !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .badge {
                border: 1px solid #ccc !important;
                font-size: 9px !important;
                padding: 2px 6px !important;
            }
            .badge-diterima { background: #dcfce7 !important; color: #15803d !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .badge-menunggu { background: #fef9c3 !important; color: #a16207 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .badge-ditolak  { background: #fee2e2 !important; color: #b91c1c !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <div>
        <div class="sidebar-brand">KAS HIMSI</div>
        <div class="profile">
            <div class="avatar"></div>
            <h4><?= ($role === 'bendahara_himsi') ? 'BENDAHARA HIMSI' : 'BENDAHARA 2023' ?></h4>
            <div class="status-online">● ONLINE</div>
        </div>
        <div class="nav-group">
            <a href="dashboard.php" class="nav-item">Dashboard</a>
            <?php if($role === 'bendahara_himsi'): ?>
                <a href="transaksi.php" class="nav-item">Transaksi</a>
                <a href="laporan.php" class="nav-item active">Laporan</a>
                <a href="iuran.php" class="nav-item">Setoran Kelas</a>
                <a href="pengaturan.php" class="nav-item">Pengaturan</a>
            <?php else: ?>
                <a href="iuran.php" class="nav-item">Iuran Anggota</a>
                <a href="laporan.php" class="nav-item active">Laporan</a>
                <a href="pengaturan.php" class="nav-item">Pengaturan</a>
            <?php endif; ?>
        </div>
    </div>
    <a href="../auth/logout.php" class="btn-logout">Keluar</a>
</div>

<!-- ===== MAIN ===== -->
<div class="main">
    <div class="content-body">

        <?php if($role === 'bendahara_himsi'): ?>
        <!-- ============================================================
             BENDAHARA HIMSI — LAPORAN KAS
        ============================================================ -->
        <div class="print-header">
            <img src="../assets/Logo.jpeg" class="kop-logo" alt="Logo HIMSI">
            <div class="kop-org">KAS HIMSI</div>
            <div class="kop-sub">Himpunan Mahasiswa Sistem Informasi</div>
            <div class="kop-judul">Laporan Keuangan Kas HIMSI</div>
            <div class="kop-periode">Rekapitulasi Transaksi &mdash; <?= $label_bulan_himsi ?></div>
            <div class="kop-cetak">Dicetak pada: <?= $tgl_cetak ?></div>
        </div>

        <div class="page-header">
            <div>
                <div class="page-title">Laporan Keuangan HIMSI</div>
                <div class="page-subtitle">Rekapitulasi transaksi kas HIMSI &mdash; <?= $label_bulan_himsi ?></div>
            </div>
            <div class="filter-bar">
                <form method="GET" style="display:flex;gap:8px;margin:0;align-items:center;">
                    <select name="bulan" onchange="this.form.submit()">
                        <option value="0" <?= ($filter_bulan==0)?'selected':'' ?>>Semua Bulan</option>
                        <?php foreach($bulan_indo_full as $nb => $nm): ?>
                            <option value="<?=$nb?>" <?= ($filter_bulan==$nb)?'selected':'' ?>><?=$nm?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="tahun" onchange="this.form.submit()">
                        <option value="0" <?= ($filter_tahun==0)?'selected':'' ?>>Semua Tahun</option>
                        <?php for($y=date('Y'); $y>=2023; $y--): ?>
                            <option value="<?=$y?>" <?= ($filter_tahun==$y)?'selected':'' ?>><?=$y?></option>
                        <?php endfor; ?>
                    </select>
                </form>
                <button onclick="window.print()" class="btn-print">
                    <svg class="svg-icon" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                    Cetak Laporan
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-header card-header-dark">
                <div class="card-title">
                    <div class="card-title-icon">
                        <svg style="width:17px;height:17px;fill:#fff;" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    </div>
                    Rekap Kas HIMSI &mdash; <?= $label_bulan_himsi ?>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;text-align:center;">No</th>
                        <th style="width:140px;">Tanggal</th>
                        <th>Kategori / Keterangan</th>
                        <th style="text-align:right;width:180px;color:#166534;">Pemasukan</th>
                        <th style="text-align:right;width:180px;color:#991b1b;">Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; $tm = 0; $tk = 0;
                    if($res && mysqli_num_rows($res) > 0) {
                        while($d = mysqli_fetch_array($res)){
                            $m = ($d['tipe'] == 'Masuk') ? $d['nominal'] : 0;
                            $k = ($d['tipe'] == 'Keluar') ? $d['nominal'] : 0;
                            $tm += $m; $tk += $k;
                            $dm = ($m > 0) ? '<span style="color:#16a34a;font-weight:700;">Rp '.number_format($m,0,',','.').'</span>' : '<span style="color:#cbd5e1;">—</span>';
                            $dk = ($k > 0) ? '<span style="color:#dc2626;font-weight:700;">Rp '.number_format($k,0,',','.').'</span>' : '<span style="color:#cbd5e1;">—</span>';
                            $tgl = isset($d['tanggal']) && $d['tanggal'] ? $d['tanggal'] : ($d['tgl_transaksi'] ?? '-');
                            $tgl_fmt = ($tgl != '-') ? date('d M Y', strtotime($tgl)) : '-';
                            echo "<tr>
                                <td style='text-align:center;font-weight:700;color:#94a3b8;font-size:12px;'>{$no}</td>
                                <td style='color:#64748b;font-size:13px;'>{$tgl_fmt}</td>
                                <td style='font-weight:600;color:#0f2e22;'>{$d['kategori']}</td>
                                <td style='text-align:right;'>{$dm}</td>
                                <td style='text-align:right;'>{$dk}</td>
                            </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='5'><div class='no-data'>
                            <svg viewBox='0 0 24 24'><path d='M20 6h-2.18c.07-.44.18-.88.18-1.34C18 2.54 15.86.4 13.14.4c-1.3 0-2.51.52-3.38 1.36L9 2.5l-.76-.74C7.37.92 6.16.4 4.86.4 2.14.4 0 2.54 0 5.26c0 .46.11.9.18 1.34H0v2h20V6zm-3 12H7L5 10h14l-2 8z'/></svg>
                            <p>Belum ada data transaksi untuk periode ini</p></div></td></tr>";
                    }
                    ?>
                    <?php if(($tm + $tk) > 0): ?>
                    <tr class="summary-row">
                        <td colspan="3" style="text-align:right;letter-spacing:0.5px;">TOTAL PEMASUKAN</td>
                        <td style="text-align:right;color:#16a34a !important;">Rp <?= number_format($tm,0,',','.') ?></td>
                        <td></td>
                    </tr>
                    <tr class="summary-row">
                        <td colspan="3" style="text-align:right;letter-spacing:0.5px;">TOTAL PENGELUARAN</td>
                        <td></td>
                        <td style="text-align:right;color:#dc2626 !important;">Rp <?= number_format($tk,0,',','.') ?></td>
                    </tr>
                    <tr class="summary-row" style="background:#e8f4ee !important;">
                        <td colspan="3" style="text-align:right;letter-spacing:0.5px;font-size:14px !important;">SALDO AKHIR KAS</td>
                        <td colspan="2" style="text-align:right;font-size:15px !important;color:#0f2e22 !important;">
                            Rp <?= number_format($tm - $tk, 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php else: ?>
        <!-- ============================================================
             BENDAHARA 2023 — LAPORAN IURAN + RIWAYAT SETORAN
        ============================================================ -->

        <div class="print-header">
            <img src="../assets/Logo.jpeg" class="kop-logo" alt="Logo HIMSI">
            <div class="kop-org">KAS HIMSI</div>
            <div class="kop-sub">Himpunan Mahasiswa Sistem Informasi</div>
            <div class="kop-judul">Laporan Keuangan Kelas 2023</div>
            <div class="kop-periode">Iuran Anggota &amp; Riwayat Setoran &mdash; <?= $label_bulan ?></div>
            <div class="kop-cetak">Bendahara: <?= htmlspecialchars($user) ?> &nbsp;|&nbsp; Dicetak: <?= $tgl_cetak ?></div>
        </div>

        <div class="page-header">
            <div>
                <div class="page-title">Laporan Keuangan Kelas 2023</div>
                <div class="page-subtitle">Iuran anggota &amp; riwayat setoran ke HIMSI</div>
            </div>
            <div class="filter-bar">
                <form method="GET" style="display:flex;gap:8px;margin:0;align-items:center;">
                    <select name="bulan" onchange="this.form.submit()">
                        <?php foreach($bulan_indo_full as $nb => $nm): ?>
                            <option value="<?=$nb?>" <?= ($filter_bulan==$nb)?'selected':'' ?>><?=$nm?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="tahun" onchange="this.form.submit()">
                        <?php for($y=date('Y'); $y>=2023; $y--): ?>
                            <option value="<?=$y?>" <?= ($filter_tahun==$y)?'selected':'' ?>><?=$y?></option>
                        <?php endfor; ?>
                    </select>
                </form>
                <button onclick="window.print()" class="btn-print">
                    <svg class="svg-icon" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                    Cetak Semua
                </button>
            </div>
        </div>

        <!-- KARTU 1: IURAN ANGGOTA -->
        <div class="card">
            <div class="card-header card-header-dark">
                <div class="card-title">
                    <div class="card-title-icon">
                        <svg style="width:17px;height:17px;fill:#fff;" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                    </div>
                    Rekap Iuran Anggota — <?= $bulan_indo_full[$filter_bulan].' '.$filter_tahun ?>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width:45px;text-align:center;">No</th>
                        <th style="width:120px;">Tanggal</th>
                        <th style="width:150px;">NIM</th>
                        <th>Nama Anggota</th>
                        <th style="text-align:right;width:160px;">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; $total_iuran = 0;
                    if($res && mysqli_num_rows($res) > 0) {
                        while($d = mysqli_fetch_array($res)){
                            $total_iuran += $d['nominal'];
                            $tgl_ts = strtotime($d['tanggal']);
                            $bulan_pendek = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                            $tgl_fmt = date('d', $tgl_ts) . ' ' . $bulan_pendek[(int)date('n',$tgl_ts)-1] . ' ' . date('Y',$tgl_ts);
                            echo "<tr>
                                <td style='text-align:center;font-weight:700;color:#94a3b8;font-size:12px;'>{$no}</td>
                                <td style='color:#64748b;font-size:13px;font-weight:600;'>{$tgl_fmt}</td>
                                <td style='font-family:monospace;font-size:13px;color:#475569;font-weight:600;'>{$d['nim']}</td>
                                <td style='font-weight:600;color:#0f2e22;'>{$d['nama']}</td>
                                <td style='text-align:right;font-weight:700;color:#16a34a;'>Rp " . number_format($d['nominal'],0,',','.') . "</td>
                            </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='5'><div class='no-data'><svg viewBox='0 0 24 24'><path d='M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z'/></svg><p>Belum ada data iuran bulan ini</p></div></td></tr>";
                    }
                    ?>
                    <?php if($total_iuran > 0): ?>
                    <tr class="summary-row">
                        <td colspan="4" style="text-align:right;letter-spacing:0.5px;">TOTAL IURAN TERKUMPUL</td>
                        <td style="text-align:right;color:#16a34a !important;font-size:14px !important;">Rp <?= number_format($total_iuran,0,',','.') ?></td>
                    </tr>
                    <tr class="summary-row">
                        <td colspan="4" style="text-align:right;letter-spacing:0.5px;">TOTAL SUDAH DISETORKAN KE HIMSI</td>
                        <td style="text-align:right;font-size:14px !important;">Rp <?= number_format($total_sudah_setor,0,',','.') ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- KARTU 2: RIWAYAT SETORAN -->
        <div class="card">
            <div class="card-header card-header-green">
                <div class="card-title">
                    <div class="card-title-icon">
                        <svg style="width:17px;height:17px;fill:#fff;" viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                    </div>
                    Riwayat Setoran ke HIMSI
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width:45px;text-align:center;">No</th>
                        <th style="width:130px;">Tanggal</th>
                        <th style="text-align:right;width:180px;">Nominal</th>
                        <th style="text-align:center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no_s = 1; $total_setoran = 0;
                    $bulan_pendek = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                    if($q_riwayat && mysqli_num_rows($q_riwayat) > 0) {
                        while($s = mysqli_fetch_assoc($q_riwayat)) {
                            $total_setoran += $s['nominal'];

                            $tgl_raw = '';
                            foreach(['tanggal_setor','tanggal','tgl_setor','tgl','created_at'] as $col) {
                                if(!empty($s[$col])) { $tgl_raw = $s[$col]; break; }
                            }

                            if($tgl_raw) {
                                $tgl_ts  = strtotime($tgl_raw);
                                $tgl_fmt = date('d', $tgl_ts) . ' ' . $bulan_pendek[(int)date('n',$tgl_ts)-1] . ' ' . date('Y',$tgl_ts);
                            } else {
                                $tgl_fmt = '—';
                            }

                            if($s['status'] == 'Diterima') {
                                $badge = "<span class='badge badge-diterima'><span class='badge-dot dot-diterima'></span> Diterima</span>";
                            } elseif($s['status'] == 'Ditolak') {
                                $badge = "<span class='badge badge-ditolak'><span class='badge-dot dot-ditolak'></span> Ditolak</span>";
                            } else {
                                $badge = "<span class='badge badge-menunggu'><span class='badge-dot dot-menunggu'></span> Menunggu</span>";
                            }

                            echo "<tr>
                                <td style='text-align:center;font-weight:700;color:#94a3b8;font-size:12px;'>{$no_s}</td>
                                <td style='color:#64748b;font-size:13px;font-weight:600;'>{$tgl_fmt}</td>
                                <td style='text-align:right;font-weight:700;color:#16a34a;'>Rp " . number_format($s['nominal'],0,',','.') . "</td>
                                <td style='text-align:center;'>{$badge}</td>
                            </tr>";
                            $no_s++;
                        }
                    } else {
                        echo "<tr><td colspan='4'><div class='no-data'>
                            <svg viewBox='0 0 24 24'><path d='M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z'/></svg>
                            <p>Belum ada riwayat setoran</p></div></td></tr>";
                    }
                    ?>
                    <?php if($total_setoran > 0): ?>
                    <tr class="summary-row" style="background:#e8f4ee !important;">
                        <td colspan="2" style="text-align:right;letter-spacing:0.5px;font-size:14px !important;">TOTAL SETORAN</td>
                        <td style="text-align:right;color:#16a34a !important;font-size:14px !important;">Rp <?= number_format($total_setoran,0,',','.') ?></td>
                        <td></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php endif; ?>

    </div>
</div>

</body>
</html>