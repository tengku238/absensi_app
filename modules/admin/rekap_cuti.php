<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

$title = "Rekap Cuti";
$page_title = "Laporan Cuti Disetujui";
$page = "rekap_cuti";

$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

$query = "SELECT c.*, k.nama_lengkap FROM cuti c 
          JOIN karyawan k ON c.id_karyawan = k.id_karyawan 
          WHERE DATE_FORMAT(c.tgl_mulai, '%Y-%m') = ? AND c.status_approval = 'Approved'
          ORDER BY c.tgl_mulai DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$bulan_filter]);
$cuti = $stmt->fetchAll();

include '../../includes/header_admin.php';
include '../../includes/sidebar_admin.php';
include '../../includes/topbar_admin.php';
?>

<style>
    /* --- CSS KHUSUS UNTUK PRINT --- */
    @media print {
        .sidebar, .navbar, .topbar, footer, #sidebar, #topbar { display: none !important; }
        body { background-color: #fff !important; padding: 0 !important; margin: 0 !important; }
        #content-wrapper, .container-fluid { padding: 0 !important; margin: 0 !important; width: 100% !important; }
        .card { border: none !important; box-shadow: none !important; }
        .card-header { background-color: transparent !important; border-bottom: 2px solid #000 !important; padding-left: 0 !important; padding-right: 0 !important; margin-bottom: 15px !important; }
        .table { width: 100% !important; border-collapse: collapse !important; }
        .table th, .table td { border: 1px solid #000 !important; padding: 8px !important; color: #000 !important; }
        .badge { border: 1px solid #000; color: #000 !important; background-color: transparent !important; }
    }
</style>

<div class="card shadow-sm border-0 mb-4 d-print-none">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label text-muted fw-bold small">Filter Bulan</label>
                <input type="month" name="bulan" class="form-control" value="<?= $bulan_filter ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-calendar-check me-2 text-success d-print-none"></i>Rekap Cuti Karyawan: <?= date('F Y', strtotime($bulan_filter . '-01')) ?></h6>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm d-print-none shadow-sm">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Karyawan</th>
                        <th>Tgl Mulai</th>
                        <th>Tgl Selesai</th>
                        <th>Total Hari</th>
                        <th>Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cuti as $c): ?>
                    <?php 
                        $mulai = new DateTime($c['tgl_mulai'] ?? date('Y-m-d'));
                        $selesai = new DateTime($c['tgl_selesai'] ?? date('Y-m-d'));
                        $hari = $mulai->diff($selesai)->days + 1;
                    ?>
                    <tr>
                        <td class="fw-medium"><?= htmlspecialchars($c['nama_lengkap'] ?? 'Tanpa Nama') ?></td>
                        <td><?= $mulai->format('d M Y') ?></td>
                        <td><?= $selesai->format('d M Y') ?></td>
                        <td><span class="badge bg-secondary"><?= $hari ?> Hari</span></td>
                        <td><small><?= htmlspecialchars($c['alasan'] ?? '-') ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($cuti)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data cuti yang disetujui bulan ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../includes/footer_admin.php'; ?>