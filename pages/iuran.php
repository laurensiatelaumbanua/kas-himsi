<?php 
include '../config/koneksi.php'; 
session_start();
if(!isset($_SESSION['log'])){ header("location:../index.php"); exit; }

$role = $_SESSION['role'] ?? 'bendahara_himsi';
$user = $_SESSION['user'] ?? '';

$bulan_indo = [
    1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',
    7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'
];
$bulan_pilihan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('n');
$tahun_pilihan = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

// =====================================================
// ROLE: bendahara_2023
// =====================================================
if($role === 'bendahara_2023') {

    // AJAX: cari nama berdasarkan NIM
    if(isset($_GET['cari_nim'])) {
        $nim = mysqli_real_escape_string($conn, $_GET['cari_nim']);
        $q = mysqli_query($conn, "SELECT nama FROM anggota_2023 WHERE nim='$nim'");
        if($q && mysqli_num_rows($q) > 0) {
            $r = mysqli_fetch_assoc($q);
            echo json_encode(['found'=>true,'nama'=>$r['nama']]);
        } else {
            echo json_encode(['found'=>false]);
        }
        exit;
    }

    // SIMPAN IURAN ANGGOTA
    if(isset($_POST['simpan_iuran'])) {
        $nim    = mysqli_real_escape_string($conn, $_POST['nim']);
        $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
        $nom    = (int)$_POST['nominal'];
        $tgl    = mysqli_real_escape_string($conn, $_POST['tanggal']);
        $ket    = "Iuran " . $bulan_indo[$bulan_pilihan] . " " . $tahun_pilihan;
        $q = mysqli_query($conn, "INSERT INTO iuran_kelas (nim, nama, nominal, tanggal, bulan, tahun, keterangan, dicatat_oleh) 
                                   VALUES ('$nim','$nama','$nom','$tgl','$bulan_pilihan','$tahun_pilihan','$ket','$user')");
        if($q) {
            echo "<script>alert('Iuran berhasil dicatat untuk " . addslashes($nama) . "!'); window.location.href='iuran.php?bulan=$bulan_pilihan&tahun=$tahun_pilihan';</script>";
        } else {
            echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
        }
    }

    // EDIT IURAN ANGGOTA
    if(isset($_POST['edit_iuran'])) {
        $edit_id  = (int)$_POST['edit_id'];
        $nim      = mysqli_real_escape_string($conn, $_POST['nim']);
        $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
        $nominal  = (int)$_POST['nominal'];
        $tanggal  = mysqli_real_escape_string($conn, $_POST['tanggal']);
        $q_edit   = mysqli_query($conn, "UPDATE iuran_kelas SET nim='$nim', nama='$nama', nominal='$nominal', tanggal='$tanggal' WHERE id='$edit_id' AND dicatat_oleh='$user'");
        if($q_edit) {
            echo "<script>alert('Data iuran berhasil diperbarui!'); window.location.href='iuran.php?bulan=$bulan_pilihan&tahun=$tahun_pilihan';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui: " . mysqli_error($conn) . "');</script>";
        }
    }

    // BATALKAN SETORAN
    if(isset($_POST['batal_setor'])) {
        $q_batal = mysqli_query($conn, "DELETE FROM setoran_kelas 
                    WHERE bulan='$bulan_pilihan' AND tahun='$tahun_pilihan' AND dari_user='$user' AND status='Menunggu'");
        if($q_batal) {
            echo "<script>alert('Setoran dibatalkan! Silakan setor ulang.'); window.location.href='iuran.php?bulan=$bulan_pilihan&tahun=$tahun_pilihan';</script>";
        } else {
            echo "<script>alert('Gagal membatalkan: " . mysqli_error($conn) . "');</script>";
        }
    }

    // SETOR KE HIMSI
    if(isset($_POST['setor_himsi'])) {
        $nominal_input = (int)$_POST['nominal_setor'];
        $q_total = mysqli_query($conn, "SELECT SUM(nominal) as total FROM iuran_kelas 
                    WHERE bulan='$bulan_pilihan' AND tahun='$tahun_pilihan' AND dicatat_oleh='$user'");
        $d_total = mysqli_fetch_assoc($q_total);
        $total_tersedia = $d_total['total'] ?? 0;

        if($nominal_input <= 0) {
            echo "<script>alert('Nominal setoran harus diisi!'); history.back();</script>";
        } elseif($nominal_input > $total_tersedia) {
            echo "<script>alert('Nominal melebihi total iuran terkumpul (Rp " . number_format($total_tersedia,0,',','.') . ")!'); history.back();</script>";
        } else {
            $cek = mysqli_query($conn, "SELECT id FROM setoran_kelas WHERE bulan='$bulan_pilihan' AND tahun='$tahun_pilihan' AND dari_user='$user'");
            if(mysqli_num_rows($cek) > 0) {
                echo "<script>alert('Setoran periode " . $bulan_indo[$bulan_pilihan] . " $tahun_pilihan sudah pernah dikirim! Tunggu konfirmasi Bendahara HIMSI.'); window.location.href='iuran.php?bulan=$bulan_pilihan&tahun=$tahun_pilihan';</script>";
            } else {
                $ket_setor = "Setoran iuran Angkatan 2023 - " . $bulan_indo[$bulan_pilihan] . " " . $tahun_pilihan;
                $q_setor = mysqli_query($conn, "INSERT INTO setoran_kelas (dari_user, angkatan, nominal, bulan, tahun, keterangan, status) 
                                                VALUES ('$user','2023','$nominal_input','$bulan_pilihan','$tahun_pilihan','$ket_setor','Menunggu')");
                if($q_setor) {
                    echo "<script>alert('Setoran sebesar Rp " . number_format($nominal_input,0,',','.') . " berhasil dikirim ke Bendahara HIMSI!'); window.location.href='iuran.php?bulan=$bulan_pilihan&tahun=$tahun_pilihan';</script>";
                } else {
                    echo "<script>alert('Gagal mengirim setoran: " . mysqli_error($conn) . "');</script>";
                }
            }
        }
    }

    // Hitung total iuran bulan ini
    $q_total = mysqli_query($conn, "SELECT SUM(nominal) as total, COUNT(id) as jml FROM iuran_kelas 
                WHERE bulan='$bulan_pilihan' AND tahun='$tahun_pilihan' AND dicatat_oleh='$user'");
    $d_total = mysqli_fetch_assoc($q_total);
    $total_terkumpul = $d_total['total'] ?? 0;
    $jml_bayar = $d_total['jml'] ?? 0;

    // Cek status setoran bulan ini
    $q_setor_status = mysqli_query($conn, "SELECT status FROM setoran_kelas WHERE bulan='$bulan_pilihan' AND tahun='$tahun_pilihan' AND dari_user='$user'");
    $status_setor = null;
    if($q_setor_status && mysqli_num_rows($q_setor_status) > 0) {
        $d_setor = mysqli_fetch_assoc($q_setor_status);
        $status_setor = $d_setor['status'];
    }

    // Ambil NIM yang sudah bayar bulan ini
    $q_sudah = mysqli_query($conn, "SELECT nim FROM iuran_kelas WHERE bulan='$bulan_pilihan' AND tahun='$tahun_pilihan' AND dicatat_oleh='$user'");
    $nim_sudah = [];
    while($r = mysqli_fetch_assoc($q_sudah)) { $nim_sudah[] = $r['nim']; }

    // Total anggota
    $q_total_anggota = mysqli_query($conn, "SELECT COUNT(id) as total FROM anggota_2023");
    $d_anggota = mysqli_fetch_assoc($q_total_anggota);
    $total_anggota = $d_anggota['total'] ?? 0;
    $jml_belum = $total_anggota - $jml_bayar;
    $persen = ($total_anggota > 0) ? round(($jml_bayar / $total_anggota) * 100) : 0;

    // Ambil daftar yang BELUM bayar
    $q_belum = null;
    if(count($nim_sudah) > 0) {
        $nim_in = "'" . implode("','", array_map(fn($n) => mysqli_real_escape_string($conn, $n), $nim_sudah)) . "'";
        $q_belum = mysqli_query($conn, "SELECT * FROM anggota_2023 WHERE nim NOT IN ($nim_in) ORDER BY nama ASC");
    } else {
        $q_belum = mysqli_query($conn, "SELECT * FROM anggota_2023 ORDER BY nama ASC");
    }

    // Ambil daftar yang SUDAH bayar
    $q_sudah_detail = mysqli_query($conn, "SELECT ik.*, a.nim as nim_a FROM iuran_kelas ik 
        LEFT JOIN anggota_2023 a ON ik.nim = a.nim
        WHERE ik.bulan='$bulan_pilihan' AND ik.tahun='$tahun_pilihan' AND ik.dicatat_oleh='$user'
        ORDER BY ik.tanggal ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iuran Anggota - KAS HIMSI</title>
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
        .btn-logout { background: #ef4444; color: #fff; padding: 12px; margin: 0 20px; text-align: center; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.2s; }
        .btn-logout:hover { background: #dc2626; }
        .main { margin-left: 260px; width: calc(100% - 260px); }
        .content-body { padding: 40px; }

        /* HEADER */
        .header-main { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .welcome-text { font-size: 26px; font-weight: 700; color: #0f2e22; }
        .select-tahun { padding: 10px 16px; border-radius: 6px; border: 1px solid #cddcd4; background: #edf5f1; font-weight: 700; color: #0f2e22; outline: none; cursor: pointer; }

        /* KALENDER BULAN */
        .grid-bulan { display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; margin-bottom: 25px; }
        .card-bulan { background: #edf5f1; border-radius: 8px; text-align: center; text-decoration: none; color: #2d3748; box-shadow: 0 2px 5px rgba(0,0,0,0.02); overflow: hidden; border: 2px solid transparent; transition: 0.2s; display: flex; flex-direction: column; }
        .head-angka { background: #8ba997; color: white; padding: 6px; font-size: 11px; font-weight: 700; }
        .txt-bulan { padding: 12px; font-weight: 700; font-size: 13px; background: #fff; }
        .card-bulan.active { border-color: #fbbf24; box-shadow: 0 4px 12px rgba(251, 191, 36, 0.25); }
        .card-bulan.active .head-angka { background: #fbbf24; color: #0a2218; }
        .card-bulan.active .txt-bulan { background: #fefcf2; color: #0a2218; }
        .card-bulan:hover:not(.active) { transform: translateY(-2px); border-color: #b7d5c4; }

        /* STAT CARDS */
        .stat-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card { border-radius: 10px; padding: 16px 20px; border: 1px solid rgba(0,0,0,0.04); box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .stat-card p { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; }
        .stat-card h3 { font-size: 20px; font-weight: 800; margin-top: 4px; }
        .sc-terkumpul { background: linear-gradient(135deg,#e6f4ea,#fff); border-left: 4px solid #16a34a; }
        .sc-bayar { background: linear-gradient(135deg,#e0f2fe,#fff); border-left: 4px solid #0284c7; }
        .sc-belum { background: linear-gradient(135deg,#fef3c7,#fff); border-left: 4px solid #f59e0b; }
        .sc-persen { background: linear-gradient(135deg,#f3e8ff,#fff); border-left: 4px solid #9333ea; }

        /* PROGRESS BAR */
        .progress-wrap { background: #edf5f1; border-radius: 12px; padding: 20px 24px; margin-bottom: 24px; border: 1px solid #cddcd4; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .progress-label { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px; font-weight: 700; color: #0f2e22; }
        .progress-bar-bg { background: #d7e6de; border-radius: 99px; height: 16px; overflow: hidden; }
        .progress-bar-fill { background: linear-gradient(to right,#16a34a,#4ade80); height: 100%; border-radius: 99px; transition: width 0.6s ease; }

        /* SETOR BOX */
        .setor-box { background: #edf5f1; border-radius: 12px; padding: 20px 24px; margin-bottom: 24px; border: 1px solid #cddcd4; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .setor-box-title { font-size: 14px; font-weight: 700; color: #0f2e22; margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }
        .setor-info-row { display: flex; justify-content: space-between; align-items: center; background: #fff; border-radius: 8px; padding: 14px 18px; border: 1px solid #cddcd4; margin-bottom: 12px; }
        .setor-info-row span { font-size: 12px; color: #64748b; font-weight: 600; }
        .setor-info-row strong { font-size: 18px; color: #166534; font-weight: 800; }
        .btn-setor-modal { background: linear-gradient(135deg,#16a34a,#15803d); color: #fff; border: none; padding: 14px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 14px; width: 100%; transition: 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(22,163,74,0.25); }
        .btn-setor-modal:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(22,163,74,0.35); }
        .btn-setor-modal:disabled { background: #9ca3af; cursor: not-allowed; transform: none; box-shadow: none; }
        .btn-batal-setor { background: #f59e0b; color: #fff; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 13px; width: 100%; transition: 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px; }
        .btn-batal-setor:hover { background: #d97706; }
        .badge-menunggu { background: #f59e0b; color: #fff; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; }
        .badge-diterima { background: #16a34a; color: #fff; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; }
        .info-batal { font-size: 12px; color: #92400e; background: #fef3c7; border: 1px solid #fde68a; border-radius: 6px; padding: 8px 12px; margin-bottom: 10px; }

        /* LAYOUT GRID */
        .layout-grid { display: grid; grid-template-columns: 340px 1fr; gap: 24px; }

        /* FORM */
        .content-box { background: #edf5f1; border-radius: 12px; box-shadow: 0 6px 15px rgba(15, 46, 34, 0.06); overflow: hidden; border: 1px solid #cddcd4; }
        .header-box { padding: 18px 25px; font-size: 15px; font-weight: 700; color: #fff; background: linear-gradient(to right, #0f2e22, #164332); display: flex; align-items: center; gap: 10px; }
        .form-padding { padding: 20px; display: flex; flex-direction: column; gap: 14px; }
        label { font-size: 11px; font-weight: 700; color: #4a5d4e; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 6px; }
        input, select { width: 100%; padding: 11px; border-radius: 6px; border: 1px solid #cddcd4; background: #fff; font-size: 14px; font-weight: 600; color: #1e293b; outline: none; transition: 0.2s; }
        input:focus, select:focus { border-color: #16a34a; box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1); }
        input[readonly] { background: #f0fdf4; color: #166534; font-weight: 700; }
        .btn-submit { background: #fbbf24; color: #0a2218; border: none; padding: 12px; border-radius: 6px; font-weight: 700; cursor: pointer; text-transform: uppercase; font-size: 12px; width: 100%; transition: 0.2s; }
        .btn-submit:hover { background: #f59e0b; }
        .nim-wrapper { position: relative; }
        .nim-status { font-size: 12px; margin-top: 5px; font-weight: 600; }
        .nim-ok { color: #16a34a; }
        .nim-err { color: #dc2626; }

        /* TAB */
        .tab-bar { display: flex; border-bottom: 2px solid #cddcd4; background: #edf5f1; }
        .tab-btn { padding: 14px 24px; font-size: 13px; font-weight: 700; color: #64748b; cursor: pointer; border: none; background: none; border-bottom: 3px solid transparent; transition: 0.2s; display: flex; align-items: center; gap: 8px; }
        .tab-btn.active { color: #0f2e22; border-bottom-color: #fbbf24; }
        .tab-content { display: none; }
        .tab-content.show { display: block; }
        .badge-count { padding: 2px 8px; border-radius: 99px; font-size: 11px; font-weight: 700; }
        .bc-green { background: #dcfce7; color: #15803d; }
        .bc-red { background: #fee2e2; color: #b91c1c; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #d7e6de; color: #2d4236; font-size: 12px; font-weight: 700; padding: 14px 20px; border-bottom: 2px solid #b3cbd1; text-transform: uppercase; letter-spacing: 0.5px; }
        tr { border-bottom: 1px solid #dcdfdc; transition: background 0.15s; }
        tr:hover { background: #e0ece6; }
        td { padding: 14px 20px; font-size: 14px; color: #1e293b; font-weight: 500; vertical-align: middle; }
        .belum-row { background: #fff9f0; }
        .belum-row:hover { background: #fef3c7 !important; }
        .search-input { width: 100%; padding: 10px 14px; border: 1px solid #cddcd4; border-radius: 6px; font-size: 13px; outline: none; background: #fff; margin: 0; }
        .search-input:focus { border-color: #16a34a; }
        .search-wrap { padding: 14px 20px; border-bottom: 1px solid #cddcd4; background: #f7fbf9; }
        .svg-icon { width: 16px; height: 16px; fill: currentColor; display: inline-block; vertical-align: middle; }

        /* MODAL */
        .modal-overlay { display:none; position:fixed; top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.55);z-index:999;align-items:center;justify-content:center;backdrop-filter:blur(2px); }
        .modal-overlay.show { display:flex; }
        .modal-box { background:#fff;border-radius:16px;padding:0;width:460px;box-shadow:0 25px 60px rgba(0,0,0,0.25);overflow:hidden; }
        .modal-header { background: linear-gradient(to right,#0f2e22,#164332); padding: 22px 28px; }
        .modal-header h3 { color: #fff; font-size: 17px; font-weight: 700; }
        .modal-header p { color: #94a3b8; font-size: 12px; margin-top: 4px; }
        .modal-body { padding: 24px 28px; }
        .modal-detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        .modal-detail-row:last-child { border: none; }
        .modal-detail-row span { color: #64748b; }
        .modal-detail-row strong { color: #1e293b; font-weight: 700; }
        .modal-nominal { background: linear-gradient(135deg,#e6f4ea,#f0fdf4); border: 1px solid #bbf7d0; border-radius: 10px; padding: 16px 20px; margin: 16px 0; text-align: center; }
        .modal-nominal p { font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; margin-bottom: 4px; }
        .modal-nominal h2 { font-size: 26px; font-weight: 800; color: #166534; }
        .modal-warn { background: #fef3c7; border: 1px solid #fde68a; border-radius: 8px; padding: 10px 14px; font-size: 12px; color: #92400e; margin-bottom: 16px; display: flex; gap: 8px; align-items: flex-start; }
        .modal-actions { display:flex;gap:10px;margin-top:4px; }
        .btn-confirm { flex:1;background:linear-gradient(135deg,#16a34a,#15803d);color:#fff;border:none;padding:13px;border-radius:8px;font-weight:700;cursor:pointer;font-size:14px;box-shadow:0 4px 10px rgba(22,163,74,0.25); }
        .btn-confirm:hover { transform: translateY(-1px); }
        .btn-cancel { flex:1;background:#e2e8f0;color:#374151;border:none;padding:13px;border-radius:8px;font-weight:700;cursor:pointer;font-size:14px; }
        .btn-cancel:hover { background: #cbd5e1; }
    </style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="sidebar-brand">KAS HIMSI</div>
        <div class="profile">
            <div class="avatar"></div>
            <h4>BENDAHARA 2023</h4>
            <div class="status-online">● ONLINE</div>
        </div>
        <div class="nav-group">
            <a href="dashboard.php" class="nav-item">Dashboard</a>
            <a href="iuran.php" class="nav-item active">Iuran Anggota</a>
            <a href="laporan.php" class="nav-item">Laporan</a>
            <a href="pengaturan.php" class="nav-item">Pengaturan</a>
        </div>
    </div>
    <a href="../auth/logout.php" class="btn-logout">Keluar</a>
</div>

<div class="main">
    <div class="content-body">
        <div class="header-main">
            <h2 class="welcome-text">Iuran Anggota 2023</h2>
            <form method="GET">
                <select name="tahun" onchange="this.form.submit()" class="select-tahun">
                    <?php for($y=date('Y'); $y>=date('Y')-3; $y--): ?>
                        <option value="<?=$y?>" <?=($y==$tahun_pilihan)?'selected':''?>><?=$y?></option>
                    <?php endfor; ?>
                </select>
                <input type="hidden" name="bulan" value="<?=$bulan_pilihan?>">
            </form>
        </div>

        <!-- KALENDER BULAN -->
        <div class="grid-bulan">
            <?php foreach($bulan_indo as $no => $nm): ?>
                <a href="?bulan=<?=$no?>&tahun=<?=$tahun_pilihan?>" class="card-bulan <?=($bulan_pilihan==$no)?'active':''?>">
                    <div class="head-angka">Bulan <?=str_pad($no,2,'0',STR_PAD_LEFT)?></div>
                    <div class="txt-bulan"><?=strtoupper($nm)?></div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- STAT CARDS -->
        <div class="stat-row">
            <div class="stat-card sc-terkumpul">
                <p>Terkumpul Bulan Ini</p>
                <h3 style="color:#166534;">Rp <?=number_format($total_terkumpul,0,',','.')?></h3>
            </div>
            <div class="stat-card sc-bayar">
                <p>Sudah Bayar</p>
                <h3 style="color:#0284c7;"><?=$jml_bayar?> <span style="font-size:13px;color:#64748b;">anggota</span></h3>
            </div>
            <div class="stat-card sc-belum">
                <p>Belum Bayar</p>
                <h3 style="color:#d97706;"><?=$jml_belum?> <span style="font-size:13px;color:#64748b;">anggota</span></h3>
            </div>
            <div class="stat-card sc-persen">
                <p>Progress Lunas</p>
                <h3 style="color:#9333ea;"><?=$persen?>%</h3>
            </div>
        </div>

        <!-- PROGRESS BAR -->
        <div class="progress-wrap">
            <div class="progress-label">
                <span>Progress Pembayaran Iuran — <?=$bulan_indo[$bulan_pilihan]?> <?=$tahun_pilihan?></span>
                <span><?=$jml_bayar?> / <?=$total_anggota?> anggota</span>
            </div>
            <div class="progress-bar-bg">
                <div class="progress-bar-fill" style="width:<?=$persen?>%"></div>
            </div>
        </div>

        <!-- SETOR KE HIMSI -->
        <div class="setor-box">
            <div class="setor-box-title">
                <svg style="width:18px;height:18px;fill:#0f2e22;" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                Setoran ke Bendahara HIMSI — <?=$bulan_indo[$bulan_pilihan]?> <?=$tahun_pilihan?>
            </div>
            <div class="setor-info-row">
                <span>Total Iuran Terkumpul</span>
                <strong>Rp <?=number_format($total_terkumpul,0,',','.')?></strong>
            </div>

            <?php if($status_setor === 'Menunggu'): ?>
                <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:8px;padding:12px 16px;margin-bottom:10px;font-size:13px;color:#92400e;font-weight:600;">
                    ⏳ Setoran sudah dikirim — menunggu konfirmasi Bendahara HIMSI
                </div>
                <div class="info-batal">⚠️ Belum dikonfirmasi HIMSI. Bisa dibatalkan jika ada perubahan data iuran.</div>
                <form method="POST" onsubmit="return confirm('Batalkan setoran ini?');">
                    <button type="submit" name="batal_setor" class="btn-batal-setor">🔄 Batalkan & Setor Ulang</button>
                </form>

            <?php elseif($status_setor === 'Diterima'): ?>
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 16px;font-size:13px;color:#166534;font-weight:700;text-align:center;">
                    ✓ Setoran bulan ini sudah diterima oleh Bendahara HIMSI
                </div>

            <?php else: ?>
                <div style="margin-bottom:10px;">
                    <label style="font-size:11px;font-weight:700;color:#4a5d4e;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px;">Nominal yang Disetor (Rp)</label>
                    <input type="number" id="nominal_setor_input" placeholder="Contoh: 230000" min="1" max="<?=$total_terkumpul?>" 
                        value="<?=$total_terkumpul?>"
                        style="width:100%;padding:12px;border-radius:6px;border:1px solid #cddcd4;font-size:15px;font-weight:700;color:#166534;outline:none;transition:0.2s;"
                        oninput="updateNominalPreview(this.value)"
                        onfocus="this.style.borderColor='#16a34a'; this.style.boxShadow='0 0 0 3px rgba(22,163,74,0.1)'"
                        onblur="this.style.borderColor='#cddcd4'; this.style.boxShadow='none'">
                    <div style="font-size:11px;color:#64748b;margin-top:5px;">Bisa diubah sesuai yang ingin disetor (maks. Rp <?=number_format($total_terkumpul,0,',','.')?>) </div>
                </div>
                <button class="btn-setor-modal" <?=($total_terkumpul<=0)?'disabled':''?> onclick="bukaModalSetor()">
                    <svg style="width:18px;height:18px;fill:currentColor;" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                    Kirim Setoran ke HIMSI
                </button>
            <?php endif; ?>
        </div>

        <!-- LAYOUT 2 KOLOM -->
        <div class="layout-grid">

            <!-- FORM INPUT IURAN -->
            <div class="content-box">
                <div class="header-box">
                    <svg class="svg-icon" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    <span>Catat Iuran Anggota</span>
                </div>
                <form method="POST" class="form-padding" id="formIuran">
                    <div>
                        <label>NIM Anggota</label>
                        <div class="nim-wrapper">
                            <input type="text" name="nim" id="nim_input" placeholder="Ketik NIM, contoh: 230416001" maxlength="20" autocomplete="off" required>
                            <div class="nim-status" id="nim_status"></div>
                        </div>
                    </div>
                    <div>
                        <label>Nama Anggota</label>
                        <input type="text" name="nama" id="nama_input" placeholder="Muncul otomatis setelah ketik NIM" readonly required>
                    </div>
                    <div>
                        <label>Nominal Iuran (Rp)</label>
                        <input type="number" name="nominal" value="20000" required>
                    </div>
                    <div>
                        <label>Tanggal Bayar</label>
                        <input type="date" name="tanggal" value="<?=date('Y-m-d')?>" required>
                    </div>
                    <button type="submit" name="simpan_iuran" class="btn-submit" id="btnSimpan" disabled>✔ Simpan Iuran</button>
                </form>
            </div>

            <!-- TAB: SUDAH BAYAR / BELUM BAYAR -->
            <div class="content-box">
                <div class="tab-bar">
                    <button class="tab-btn active" onclick="switchTab('sudah', this)">
                        <svg style="width:14px;height:14px;fill:currentColor;" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                        Sudah Bayar <span class="badge-count bc-green"><?=$jml_bayar?></span>
                    </button>
                    <button class="tab-btn" onclick="switchTab('belum', this)">
                        <svg style="width:14px;height:14px;fill:currentColor;" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        Belum Bayar <span class="badge-count bc-red"><?=$jml_belum?></span>
                    </button>
                </div>

                <!-- TAB SUDAH BAYAR -->
                <div id="tab-sudah" class="tab-content show">
                    <div class="search-wrap">
                        <input class="search-input" type="text" placeholder="🔍 Cari nama atau NIM..." onkeyup="filterTable('sudah-table', this.value)">
                    </div>
                    <table id="sudah-table">
                        <thead>
                            <tr>
                                <th style="width:45px;text-align:center;">No</th>
                                <th>NIM</th>
                                <th>Nama Anggota</th>
                                <th style="width:110px;">Tgl Bayar</th>
                                <th style="text-align:right;width:120px;">Nominal</th>
                                <th style="text-align:center;width:80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if($q_sudah_detail && mysqli_num_rows($q_sudah_detail) > 0) {
                                $no = 1;
                                while($row = mysqli_fetch_assoc($q_sudah_detail)) {
                                    echo "<tr>
                                        <td style='text-align:center;font-weight:600;color:#4a5d4e;'>{$no}</td>
                                        <td style='font-weight:600;color:#64748b;font-size:12px;'>{$row['nim']}</td>
                                        <td style='font-weight:700;color:#0a2218;'>{$row['nama']}</td>
                                        <td style='font-size:12px;'>" . date('d M Y', strtotime($row['tanggal'])) . "</td>
                                        <td style='text-align:right;font-weight:700;color:#166534;'>Rp " . number_format($row['nominal'],0,',','.') . "</td>
                                        <td style='text-align:center;'>
                                            <button onclick=\"bukaModalEdit({$row['id']}, '{$row['nim']}', '{$row['nama']}', {$row['nominal']}, '{$row['tanggal']}')\"
                                                style='background:#2563eb;color:#fff;border:none;padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;'>
                                                ✏️ Edit
                                            </button>
                                        </td>
                                    </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center;color:#556b5c;padding:40px;'>Belum ada iuran dicatat bulan ini.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- TAB BELUM BAYAR -->
                <div id="tab-belum" class="tab-content">
                    <div class="search-wrap">
                        <input class="search-input" type="text" placeholder="🔍 Cari nama atau NIM..." onkeyup="filterTable('belum-table', this.value)">
                    </div>
                    <table id="belum-table">
                        <thead>
                            <tr>
                                <th style="width:45px;text-align:center;">No</th>
                                <th>NIM</th>
                                <th>Nama Anggota</th>
                                <th style="text-align:center;">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if($q_belum && mysqli_num_rows($q_belum) > 0) {
                                $no = 1;
                                while($row = mysqli_fetch_assoc($q_belum)) {
                                    $nim_esc = htmlspecialchars($row['nim']);
                                    $nama_esc = htmlspecialchars($row['nama']);
                                    echo "<tr class='belum-row'>
                                        <td style='text-align:center;font-weight:600;color:#d97706;'>{$no}</td>
                                        <td style='font-weight:600;color:#64748b;font-size:12px;'>{$nim_esc}</td>
                                        <td style='font-weight:700;color:#92400e;'>{$nama_esc}</td>
                                        <td style='text-align:center;'>
                                            <button onclick=\"isiForm('{$nim_esc}','{$nama_esc}')\" 
                                                style='background:#fbbf24;color:#0a2218;border:none;padding:6px 14px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;'>
                                                + Catat
                                            </button>
                                        </td>
                                    </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align:center;color:#16a34a;padding:40px;font-weight:700;'>🎉 Semua anggota sudah bayar bulan ini!</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI SETOR -->
<div class="modal-overlay" id="modalSetor">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Konfirmasi Pengiriman Setoran</h3>
            <p>Periksa detail sebelum mengirim ke Bendahara HIMSI</p>
        </div>
        <div class="modal-body">
            <div class="modal-detail-row">
                <span>Periode</span>
                <strong><?=$bulan_indo[$bulan_pilihan]?> <?=$tahun_pilihan?></strong>
            </div>
            <div class="modal-detail-row">
                <span>Jumlah Anggota Bayar</span>
                <strong><?=$jml_bayar?> orang</strong>
            </div>
            <div class="modal-nominal">
                <p>Nominal yang Disetor</p>
                <h2 id="modalNominalPreview">Rp <?=number_format($total_terkumpul,0,',','.')?></h2>
            </div>
            <div class="modal-warn">
                ⚠️ Setelah dikirim, setoran menunggu konfirmasi dari Bendahara HIMSI. Kamu masih bisa membatalkan jika belum dikonfirmasi.
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="tutupModalSetor()">Batal</button>
                <form method="POST" style="flex:1;" id="formSetor">
                    <input type="hidden" name="nominal_setor" id="nominal_setor_hidden" value="<?=$total_terkumpul?>">
                    <button type="submit" name="setor_himsi" class="btn-confirm" style="width:100%;">
                        🚀 Kirim Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT IURAN -->
<div class="modal-overlay" id="modalEditIuran">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Edit Data Iuran</h3>
            <p>Perbarui data iuran anggota</p>
        </div>
        <div class="modal-body">
            <form method="POST" id="formEditIuran">
                <input type="hidden" name="edit_id" id="edit_id">
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:700;color:#4a5d4e;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px;">NIM</label>
                    <input type="text" name="nim" id="edit_nim" style="width:100%;padding:10px;border-radius:6px;border:1px solid #cddcd4;font-size:14px;font-weight:600;" required>
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:700;color:#4a5d4e;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px;">Nama Anggota</label>
                    <input type="text" name="nama" id="edit_nama" style="width:100%;padding:10px;border-radius:6px;border:1px solid #cddcd4;font-size:14px;font-weight:600;" required>
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;font-weight:700;color:#4a5d4e;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px;">Nominal (Rp)</label>
                    <input type="number" name="nominal" id="edit_nominal" style="width:100%;padding:10px;border-radius:6px;border:1px solid #cddcd4;font-size:14px;font-weight:600;" required min="1">
                </div>
                <div style="margin-bottom:16px;">
                    <label style="font-size:11px;font-weight:700;color:#4a5d4e;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px;">Tanggal Bayar</label>
                    <input type="date" name="tanggal" id="edit_tanggal" style="width:100%;padding:10px;border-radius:6px;border:1px solid #cddcd4;font-size:14px;font-weight:600;" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="tutupModalEdit()">Batal</button>
                    <button type="submit" name="edit_iuran" class="btn-confirm">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Form NIM auto-fill
const nimInput = document.getElementById('nim_input');
const namaInput = document.getElementById('nama_input');
const nimStatus = document.getElementById('nim_status');
const btnSimpan = document.getElementById('btnSimpan');
let timer;

nimInput.addEventListener('input', function() {
    clearTimeout(timer);
    const nim = this.value.trim();
    namaInput.value = '';
    nimStatus.textContent = '';
    btnSimpan.disabled = true;

    if(nim.length >= 9) {
        timer = setTimeout(() => {
            fetch('iuran.php?cari_nim=' + encodeURIComponent(nim))
                .then(r => r.json())
                .then(data => {
                    if(data.found) {
                        namaInput.value = data.nama;
                        nimStatus.textContent = '✓ Ditemukan: ' + data.nama;
                        nimStatus.className = 'nim-status nim-ok';
                        btnSimpan.disabled = false;
                    } else {
                        nimStatus.textContent = '✗ NIM tidak ditemukan dalam database';
                        nimStatus.className = 'nim-status nim-err';
                        btnSimpan.disabled = true;
                    }
                });
        }, 400);
    }
});

function isiForm(nim, nama) {
    document.getElementById('nim_input').value = nim;
    namaInput.value = nama;
    nimStatus.textContent = '✓ Ditemukan: ' + nama;
    nimStatus.className = 'nim-status nim-ok';
    btnSimpan.disabled = false;
    switchTab('sudah', document.querySelector('.tab-btn'));
    document.getElementById('nim_input').scrollIntoView({behavior:'smooth', block:'center'});
}

function switchTab(tab, el) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('show'));
    el.classList.add('active');
    document.getElementById('tab-' + tab).classList.add('show');
}

function filterTable(tableId, val) {
    const rows = document.getElementById(tableId).querySelectorAll('tbody tr');
    const q = val.toLowerCase();
    rows.forEach(r => {
        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

// Modal setor
function updateNominalPreview(val) {
    const num = parseInt(val) || 0;
    document.getElementById('modalNominalPreview').textContent = 'Rp ' + num.toLocaleString('id-ID');
    document.getElementById('nominal_setor_hidden').value = num;
}
function bukaModalSetor() {
    const val = parseInt(document.getElementById('nominal_setor_input').value) || 0;
    const maks = <?=$total_terkumpul?>;
    if(val <= 0) { alert('Nominal setoran harus diisi!'); return; }
    if(val > maks) { alert('Nominal melebihi total terkumpul!'); return; }
    document.getElementById('modalNominalPreview').textContent = 'Rp ' + val.toLocaleString('id-ID');
    document.getElementById('nominal_setor_hidden').value = val;
    document.getElementById('modalSetor').classList.add('show');
}
function tutupModalSetor() {
    document.getElementById('modalSetor').classList.remove('show');
}
document.getElementById('modalSetor').addEventListener('click', function(e) {
    if(e.target === this) tutupModalSetor();
});

// Modal edit iuran
function bukaModalEdit(id, nim, nama, nominal, tanggal) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nim').value = nim;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_nominal').value = nominal;
    document.getElementById('edit_tanggal').value = tanggal;
    document.getElementById('modalEditIuran').classList.add('show');
}
function tutupModalEdit() {
    document.getElementById('modalEditIuran').classList.remove('show');
}
document.getElementById('modalEditIuran').addEventListener('click', function(e) {
    if(e.target === this) tutupModalEdit();
});
</script>

</body>
</html>
<?php } // end role bendahara_2023
// =====================================================
// ROLE: bendahara_himsi
// =====================================================
else {

    // TERIMA SETORAN
    if(isset($_POST['terima_setoran'])) {
        $setoran_id = (int)$_POST['setoran_id'];
        $nominal = (int)$_POST['nominal'];
        $ket_setor = mysqli_real_escape_string($conn, $_POST['keterangan_setor']);
        $tgl_today = date('Y-m-d');

        mysqli_query($conn, "UPDATE setoran_kelas SET status='Diterima', tanggal_terima=NOW(), diterima_oleh='$user' WHERE id='$setoran_id'");

        $q_ins = mysqli_query($conn, "INSERT INTO transaksi (tanggal, tgl_transaksi, tipe, kategori, angkatan, nominal, keterangan) 
                                       VALUES ('$tgl_today','$tgl_today','Masuk','Setoran Kelas','2023','$nominal','$ket_setor')");
        if($q_ins) {
            echo "<script>alert('Setoran berhasil diterima! Saldo dashboard bertambah.'); window.location.href='iuran.php?bulan=$bulan_pilihan&tahun=$tahun_pilihan';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }

    $q_setoran = mysqli_query($conn, "SELECT * FROM setoran_kelas ORDER BY id DESC");
    $q_menunggu = mysqli_query($conn, "SELECT COUNT(id) as c FROM setoran_kelas WHERE status='Menunggu'");
    $d_menunggu = mysqli_fetch_assoc($q_menunggu);
    $jml_menunggu = $d_menunggu['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setoran Kelas - KAS HIMSI</title>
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
        .btn-logout { background: #ef4444; color: #fff; padding: 12px; margin: 0 20px; text-align: center; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.2s; }
        .btn-logout:hover { background: #dc2626; }
        .notif-badge { background: #ef4444; color: #fff; border-radius: 50%; width: 20px; height: 20px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; margin-left: auto; }
        .main { margin-left: 260px; width: calc(100% - 260px); }
        .content-body { padding: 40px; }
        .welcome-text { font-size: 26px; font-weight: 700; color: #0f2e22; margin-bottom: 25px; }
        .content-box { background: #edf5f1; border-radius: 12px; box-shadow: 0 6px 15px rgba(15, 46, 34, 0.06); overflow: hidden; border: 1px solid #cddcd4; margin-bottom: 24px; }
        .header-box { padding: 18px 25px; font-size: 15px; font-weight: 700; color: #fff; background: linear-gradient(to right, #0f2e22, #164332); display: flex; align-items: center; gap: 10px; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #d7e6de; color: #2d4236; font-size: 12px; font-weight: 700; padding: 16px 24px; border-bottom: 2px solid #b3cbd1; text-transform: uppercase; }
        tr { border-bottom: 1px solid #dcdfdc; transition: background 0.15s; }
        tr:hover { background: #e0ece6; }
        td { padding: 16px 24px; font-size: 14px; color: #1e293b; font-weight: 500; vertical-align: middle; }
        .badge-menunggu { background: #f59e0b; color: #fff; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; }
        .badge-diterima { background: #16a34a; color: #fff; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; }
        .btn-terima { background: #16a34a; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 13px; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .btn-terima:hover { background: #15803d; }
        .alert-notif { background: linear-gradient(to right, #fef3c7, #fffbeb); border-left: 5px solid #f59e0b; border-radius: 10px; padding: 16px 20px; margin-bottom: 24px; border: 1px solid #fde68a; display: flex; align-items: center; gap: 12px; }
        .svg-icon { width: 16px; height: 16px; fill: currentColor; display: inline-block; vertical-align: middle; }
        .modal-overlay { display:none; position:fixed; top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.55);z-index:999;align-items:center;justify-content:center;backdrop-filter:blur(2px); }
        .modal-overlay.show { display:flex; }
        .modal-box { background:#fff;border-radius:16px;padding:0;width:440px;box-shadow:0 25px 60px rgba(0,0,0,0.25);overflow:hidden; }
        .modal-header { background: linear-gradient(to right,#0f2e22,#164332); padding: 22px 28px; }
        .modal-header h3 { color: #fff; font-size: 17px; font-weight: 700; }
        .modal-body { padding: 24px 28px; }
        .modal-info { background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:14px;margin-bottom:16px;font-size:14px;line-height:1.8; }
        .modal-actions { display:flex;gap:10px;margin-top:16px; }
        .btn-confirm { flex:1;background:linear-gradient(135deg,#16a34a,#15803d);color:#fff;border:none;padding:13px;border-radius:8px;font-weight:700;cursor:pointer;font-size:14px; }
        .btn-cancel { flex:1;background:#e2e8f0;color:#374151;border:none;padding:13px;border-radius:8px;font-weight:700;cursor:pointer;font-size:14px; }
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
            <a href="transaksi.php" class="nav-item">Transaksi</a>
            <a href="laporan.php" class="nav-item">Laporan</a>
            <a href="iuran.php" class="nav-item active">
                Setoran Kelas
                <?php if($jml_menunggu > 0): ?>
                    <span class="notif-badge"><?=$jml_menunggu?></span>
                <?php endif; ?>
            </a>
            <a href="pengaturan.php" class="nav-item">Pengaturan</a>
        </div>
    </div>
    <a href="../auth/logout.php" class="btn-logout">Keluar</a>
</div>

<div class="main">
    <div class="content-body">
        <h2 class="welcome-text">Setoran dari Bendahara Kelas</h2>

        <?php if($jml_menunggu > 0): ?>
        <div class="alert-notif">
            <svg style="width:24px;height:24px;fill:#f59e0b;" viewBox="0 0 24 24"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
            <div>
                <strong style="color:#92400e;">Ada <?=$jml_menunggu?> setoran menunggu konfirmasi!</strong>
                <p style="font-size:13px;color:#78350f;margin-top:2px;">Klik tombol "Terima" untuk mengkonfirmasi dan menambah saldo dashboard.</p>
            </div>
        </div>
        <?php endif; ?>

        <div class="content-box">
            <div class="header-box">
                <svg class="svg-icon" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                <span>Daftar Setoran Masuk dari Bendahara Kelas</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width:50px;text-align:center;">NO</th>
                        <th>DARI</th>
                        <th>ANGKATAN</th>
                        <th>PERIODE</th>
                        <th style="text-align:right;">NOMINAL</th>
                        <th style="text-align:center;">STATUS</th>
                        <th style="text-align:center;">TGL SETOR</th>
                        <th style="text-align:center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bulan_full = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                                   7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                    if($q_setoran && mysqli_num_rows($q_setoran) > 0) {
                        $no = 1;
                        while($row = mysqli_fetch_assoc($q_setoran)) {
                            $periode = ($bulan_full[(int)$row['bulan']] ?? '') . ' ' . $row['tahun'];
                            $tgl_setor = date('d M Y H:i', strtotime($row['tanggal_setor']));
                            $badge = ($row['status'] === 'Menunggu') ? 'badge-menunggu' : 'badge-diterima';
                            echo "<tr>
                                <td style='text-align:center;font-weight:600;'>{$no}</td>
                                <td style='font-weight:600;color:#0a2218;'>{$row['dari_user']}</td>
                                <td><span style='background:#e0f2fe;color:#0369a1;padding:4px 10px;border-radius:5px;font-size:12px;font-weight:700;'>Angkatan {$row['angkatan']}</span></td>
                                <td style='font-weight:600;'>{$periode}</td>
                                <td style='text-align:right;font-weight:700;color:#166534;'>Rp " . number_format($row['nominal'],0,',','.') . "</td>
                                <td style='text-align:center;'><span class='{$badge}'>{$row['status']}</span></td>
                                <td style='text-align:center;font-size:12px;color:#64748b;'>{$tgl_setor}</td>
                                <td style='text-align:center;'>";
                            if($row['status'] === 'Menunggu') {
                                echo "<button class='btn-terima' onclick='bukaModal({$row['id']}, {$row['nominal']}, `{$row['dari_user']}`, `{$periode}`, `{$row['keterangan']}`)'>
                                        <svg style='width:14px;height:14px;fill:currentColor;' viewBox='0 0 24 24'><path d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z'/></svg>
                                        Terima
                                      </button>";
                            } else {
                                echo "<span style='color:#16a34a;font-weight:700;font-size:12px;'>✓ Diterima</span>";
                            }
                            echo "</td></tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center;padding:40px;color:#556b5c;'>Belum ada setoran masuk dari bendahara kelas.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI TERIMA -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Konfirmasi Terima Setoran</h3>
        </div>
        <div class="modal-body">
            <div class="modal-info" id="modalInfo"></div>
            <form method="POST" id="formTerima">
                <input type="hidden" name="setoran_id" id="setoran_id_input">
                <input type="hidden" name="nominal" id="nominal_input">
                <input type="hidden" name="keterangan_setor" id="ket_setor_input">
                <p style="font-size:13px;color:#4a5d4e;">Setelah dikonfirmasi, nominal ini otomatis menambah saldo pada dashboard Bendahara HIMSI.</p>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="tutupModal()">Batal</button>
                    <button type="submit" name="terima_setoran" class="btn-confirm">✓ Konfirmasi Terima</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function bukaModal(id, nominal, dari, periode, ket) {
    document.getElementById('setoran_id_input').value = id;
    document.getElementById('nominal_input').value = nominal;
    document.getElementById('ket_setor_input').value = ket;
    document.getElementById('modalInfo').innerHTML = `
        <strong>Dari:</strong> ${dari}<br>
        <strong>Periode:</strong> ${periode}<br>
        <strong>Nominal:</strong> <span style="color:#166534;font-weight:800;font-size:16px;">Rp ${nominal.toLocaleString('id-ID')}</span>
    `;
    document.getElementById('modalOverlay').classList.add('show');
}
function tutupModal() {
    document.getElementById('modalOverlay').classList.remove('show');
}
document.getElementById('modalOverlay').addEventListener('click', function(e) {
    if(e.target === this) tutupModal();
});
</script>

</body>
</html>
<?php } ?>