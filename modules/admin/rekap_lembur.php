<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

$title = "Rekap Lembur";
$page_title = "Laporan Lembur Disetujui";
$page = "rekap_lembur";

$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

$query = "SELECT l.*, k.nama_lengkap FROM lembur l 
          JOIN karyawan k ON l.id_karyawan = k.id_karyawan 
          WHERE DATE_FORMAT(l.tgl_lembur, '%Y-%m') = ? AND l.status_approval = 'Approved'
          ORDER BY l.tgl_lembur DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$bulan_filter]);
$lembur = $stmt->fetchAll();

// LOGIKA PERHITUNGAN DURASI REAL-TIME
$total_menit_akumulasi = 0;

foreach ($lembur as $key => $l) {
    $durasi_jam = 0;
    $durasi_menit = 0;

    if (!empty($l['jam_mulai']) && !empty($l['jam_selesai']) && $l['jam_selesai'] != '00:00:00') {
        $waktu_awal = strtotime($l['jam_mulai']);
        $waktu_akhir = strtotime($l['jam_selesai']);

        if ($waktu_akhir < $waktu_awal) {
            $waktu_akhir += 86400;
        }

        $selisih_detik = $waktu_akhir - $waktu_awal;
        $durasi_jam = floor($selisih_detik / 3600);
        $durasi_menit = floor(($selisih_detik % 3600) / 60);
    } else {
        $durasi_jam = (int)($l['durasi'] ?? 0);
    }

    $lembur[$key]['calc_jam'] = $durasi_jam;
    $lembur[$key]['calc_menit'] = $durasi_menit;
    $total_menit_akumulasi += ($durasi_jam * 60) + $durasi_menit;
}

$total_jam_keseluruhan = floor($total_menit_akumulasi / 60);
$total_menit_keseluruhan = $total_menit_akumulasi % 60;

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
                <input type="month" name="bulan" class="form-control" value="<?= htmlspecialchars($bulan_filter) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-business-time me-2 text-primary d-print-none"></i>Rekap Lembur Karyawan: <?= date('F Y', strtotime($bulan_filter . '-01')) ?></h6>
        
        <div>
            <span class="badge bg-primary px-3 py-2 me-2">
                Total: <?= $total_jam_keseluruhan ?> Jam <?= $total_menit_keseluruhan > 0 ? $total_menit_keseluruhan . ' Menit' : '' ?>
            </span>
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm d-print-none shadow-sm">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Karyawan</th>
                        <th>Tgl Lembur</th>
                        <th>Jam Mulai - Selesai</th>
                        <th>Durasi Aktual</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lembur as $l): ?>
                    <tr>
                        <td class="fw-medium"><?= htmlspecialchars($l['nama_lengkap'] ?? 'Tanpa Nama') ?></td>
                        <td><?= date('d M Y', strtotime($l['tgl_lembur'] ?? date('Y-m-d'))) ?></td>
                        <td>
                            <small class="text-muted">
                                <?= !empty($l['jam_mulai']) ? date('H:i', strtotime($l['jam_mulai'])) : '--:--' ?> 
                                s/d 
                                <?= !empty($l['jam_selesai']) ? date('H:i', strtotime($l['jam_selesai'])) : '--:--' ?>
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark">
                                <?= $l['calc_jam'] ?> Jam <?= $l['calc_menit'] > 0 ? $l['calc_menit'] . ' Menit' : '' ?>
                            </span>
                        </td>
                        <td><small><?= htmlspecialchars($l['keterangan'] ?? '-') ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($lembur)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data lembur yang disetujui bulan ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../includes/footer_admin.php'; ?>