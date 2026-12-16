<?php
session_start();
require_once '../../config/database.php';
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// 1. LOGIKA OTOMATIS ALPA 
$kemarin = date('Y-m-d', strtotime("-1 days"));
$hari_angka = date('N', strtotime($kemarin));

if ($hari_angka <= 5) {
    $sql_cek = "SELECT id_karyawan FROM karyawan WHERE id_role = 3 AND id_karyawan NOT IN (SELECT id_karyawan FROM absensi WHERE tanggal = ?)";
    $stmt = $pdo->prepare($sql_cek);
    $stmt->execute([$kemarin]);
    $karyawan_bolos = $stmt->fetchAll();

    if ($karyawan_bolos) {
        $ins_alpa = $pdo->prepare("INSERT INTO absensi (id_karyawan, tanggal, status, keterangan) VALUES (?, ?, 'Alpa', 'Sistem: Tanpa Keterangan')");
        foreach ($karyawan_bolos as $kb) {
            try { $ins_alpa->execute([$kb['id_karyawan'], $kemarin]); } catch (PDOException $e) {}
        }
    }
}

// 2. MENGAMBIL DATA STATISTIK DASHBOARD
$total_karyawan = $pdo->query("SELECT COUNT(*) FROM karyawan WHERE id_role = 3")->fetchColumn();
$hadir_hari_ini = $pdo->query("SELECT COUNT(*) FROM absensi WHERE tanggal = CURDATE() AND status = 'Hadir'")->fetchColumn();
$pending_cuti   = $pdo->query("SELECT COUNT(*) FROM cuti WHERE status_approval = 'Pending'")->fetchColumn();
$pending_lembur = $pdo->query("SELECT COUNT(*) FROM lembur WHERE status_approval = 'Pending'")->fetchColumn();

// 3. SETTING VARIABEL LAYOUT
$title = "Dashboard Admin";
$page_title = "Dashboard Overview";
$page = "dashboard";

include '../../includes/header_admin.php';  // Membuka <html>, <head>, dan <body>
include '../../includes/sidebar_admin.php'; // Membuka <div class="d-flex"> dan Sidebar
include '../../includes/topbar_admin.php';  // Membuka <div class="main-content">
?>

<div class="alert alert-primary border-0 shadow-sm d-flex align-items-center mb-4">
    <i class="fa fa-info-circle me-3 fa-lg"></i>
    <div>
        Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>. Saat ini terdapat <strong><?= $pending_cuti + $pending_lembur ?></strong> pengajuan yang menunggu konfirmasi Anda.
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <a href="data_karyawan.php" class="text-decoration-none">
            <div class="card stat-card border-start border-4 border-primary p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted fw-bold text-uppercase">Total Karyawan</small>
                        <h2 class="mb-0 fw-bold text-dark"><?= $total_karyawan ?></h2>
                    </div>
                    <i class="fa fa-users fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="rekap_absensi.php" class="text-decoration-none">
            <div class="card stat-card border-start border-4 border-success p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted fw-bold text-uppercase">Hadir Hari Ini</small>
                        <h2 class="mb-0 fw-bold text-success"><?= $hadir_hari_ini ?></h2>
                    </div>
                    <i class="fa fa-user-check fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="kelola_cuti.php" class="text-decoration-none">
            <div class="card stat-card border-start border-4 border-warning p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted fw-bold text-uppercase">Pending Cuti</small>
                        <h2 class="mb-0 fw-bold text-warning"><?= $pending_cuti ?></h2>
                    </div>
                    <i class="fa fa-hourglass-half fa-2x text-warning opacity-25"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="kelola_lembur.php" class="text-decoration-none">
            <div class="card stat-card border-start border-4 border-danger p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted fw-bold text-uppercase">Pending Lembur</small>
                        <h2 class="mb-0 fw-bold text-danger"><?= $pending_lembur ?></h2>
                    </div>
                    <i class="fa fa-clock fa-2x text-danger opacity-25"></i>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <a href="rekap_absensi.php" class="text-decoration-none">
            <div class="card stat-card shadow-sm border-start border-4 border-info p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 fw-bold text-dark"><i class="fas fa-clipboard-list me-2 text-info"></i> Laporan Rekap Absensi </h6>
                        <small class="text-muted">Klik untuk melihat akumulasi kehadiran karyawan</small>
                    </div>
                    <i class="fa fa-chevron-right text-muted opacity-50"></i>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <a href="rekap_cuti.php" class="text-decoration-none">
            <div class="card stat-card shadow-sm border-start border-4 border-info p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 fw-bold text-dark"><i class="fa fa-file-alt me-2 text-info"></i> Laporan Rekap Cuti</h6>
                        <small class="text-muted">Klik untuk melihat akumulasi cuti karyawan</small>
                    </div>
                    <i class="fa fa-chevron-right text-muted opacity-50"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="rekap_lembur.php" class="text-decoration-none">
            <div class="card stat-card shadow-sm border-start border-4 border-secondary p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 fw-bold text-dark"><i class="fa fa-file-invoice me-2 text-secondary"></i> Laporan Rekap Lembur</h6>
                        <small class="text-muted">Klik untuk melihat akumulasi jam lembur</small>
                    </div>
                    <i class="fa fa-chevron-right text-muted opacity-50"></i>
                </div>
            </div>
        </a>
    </div>
</div>

<?php include '../../includes/footer_admin.php'; ?>