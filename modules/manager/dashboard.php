<?php
session_start();
require_once '../../config/database.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Manager') {
    header("Location: ../../index.php"); 
    exit;
}

// 2. Hitung Statistik
$total_karyawan  = $pdo->query("SELECT COUNT(*) FROM karyawan WHERE id_role = 3")->fetchColumn();
$hadir_hari_ini  = $pdo->query("SELECT COUNT(*) FROM absensi WHERE tanggal = CURDATE() AND status = 'Hadir'")->fetchColumn();
$ijin_hari_ini   = $pdo->query("SELECT COUNT(*) FROM absensi WHERE tanggal = CURDATE() AND (status = 'Izin' OR status = 'Sakit')")->fetchColumn();
$pending_cuti    = $pdo->query("SELECT COUNT(*) FROM cuti WHERE status_approval = 'Pending'")->fetchColumn();
$pending_lembur  = $pdo->query("SELECT COUNT(*) FROM lembur WHERE status_approval = 'Pending'")->fetchColumn();

$title = "Dashboard Manager";
$page_title = "Dashboard Ringkasan";
$sub_title = "Selamat datang kembali, " . $_SESSION['nama'];            

    include '../../includes/sidebar_manager.php'; 
    include '../../includes/header_manager.php';
    include '../../includes/topbar_manager.php';  // Membuka <div class="main-content">
            
?>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="monitoring.php" class="stat-link">
                    <div class="card card-stat p-4 border-start border-4 border-primary">
                        <small class="text-muted fw-bold">TOTAL KARYAWAN</small>
                        <h2 class="fw-bold mb-0"><?= $total_karyawan ?></h2>
                        <i class="fa fa-users icon-bg text-primary"></i>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="monitoring.php" class="stat-link">
                    <div class="card card-stat p-4 border-start border-4 border-success">
                        <small class="text-muted fw-bold">HADIR HARI INI</small>
                        <h2 class="fw-bold text-success mb-0"><?= $hadir_hari_ini ?></h2>
                        <i class="fa fa-user-check icon-bg text-success"></i>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="monitoring.php" class="stat-link">
                    <div class="card card-stat p-4 border-start border-4 border-info">
                        <small class="text-muted fw-bold">IZIN / SAKIT</small>
                        <h2 class="fw-bold text-info mb-0"><?= $ijin_hari_ini ?></h2>
                        <i class="fa fa-hospital-user icon-bg text-info"></i>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                <a href="approval_cuti.php" class="stat-link">
                    <div class="card card-stat p-4 border-start border-4 border-warning">
                        <small class="text-muted fw-bold">PENDING CUTI</small>
                        <h2 class="fw-bold text-warning mb-0"><?= $pending_cuti ?></h2>
                        <i class="fa fa-hourglass-half icon-bg text-warning"></i>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                <a href="approval_lembur.php" class="stat-link">
                    <div class="card card-stat p-4 border-start border-4 border-danger">
                        <small class="text-muted fw-bold">PENDING LEMBUR</small>
                        <h2 class="fw-bold text-danger mb-0"><?= $pending_lembur ?></h2>
                        <i class="fa fa-clock icon-bg text-danger"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer_manager.php'; ?>