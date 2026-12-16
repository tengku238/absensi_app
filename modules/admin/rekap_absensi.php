<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

$title = "Rekap Absensi";
$page_title = "Laporan Kehadiran Karyawan";
$page = "rekap_absensi";

$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

// Query mengambil data absensi dan nama karyawan
$query = "SELECT a.*, k.nama_lengkap 
          FROM absensi a 
          JOIN karyawan k ON a.id_karyawan = k.id_karyawan 
          WHERE DATE_FORMAT(a.tanggal, '%Y-%m') = ? 
          ORDER BY a.tanggal DESC, k.nama_lengkap ASC";
          
$stmt = $pdo->prepare($query);
$stmt->execute([$bulan_filter]);
$absensi = $stmt->fetchAll();

include '../../includes/header_admin.php';
include '../../includes/sidebar_admin.php';
include '../../includes/topbar_admin.php';
?>

<style>
    .badge-role { font-size: 0.75rem; }
    .btn-detail { font-size: 0.8rem; padding: 0.25rem 0.75rem; }
    .italic { font-style: italic; }

    /* --- CSS KHUSUS UNTUK PRINT --- */
    @media print {
        /* Sembunyikan elemen navigasi dari template (sesuaikan class/id dengan template Anda) */
        .sidebar, .navbar, .topbar, footer, #sidebar, #topbar {
            display: none !important;
        }
        /* Reset layout agar tabel memenuhi kertas */
        body {
            background-color: #fff !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        #content-wrapper, .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }
        /* Hilangkan shadow dan border pada card */
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .card-header {
            background-color: transparent !important;
            border-bottom: 2px solid #000 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        /* Styling tabel untuk kertas */
        .table {
            width: 100% !important;
            border-collapse: collapse !important;
        }
        .table th, .table td {
            border: 1px solid #000 !important;
            padding: 8px !important;
            color: #000 !important;
        }
        /* Ubah warna badge menjadi outline hitam agar terlihat jelas di kertas HVS */
        .badge {
            border: 1px solid #000;
            color: #000 !important;
            background-color: transparent !important;
        }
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
                <button type="submit" class="btn btn-primary w-100 shadow-sm"><i class="fas fa-filter me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-clipboard-list me-2 text-info d-print-none"></i>Data Absensi Karyawan: <?= date('F Y', strtotime($bulan_filter . '-01')) ?></h6>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm d-print-none shadow-sm">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Karyawan</th>
                        <th class="text-center">Jam Masuk</th>
                        <th class="text-center">Jam Keluar</th>
                        <th class="text-center">Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($absensi)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data kehadiran pada bulan ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($absensi as $a): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
                            <td class="fw-medium"><?= htmlspecialchars($a['nama_lengkap']) ?></td>
                            <td class="text-center"><?= !empty($a['jam_masuk']) ? date('H:i', strtotime($a['jam_masuk'])) : '--:--' ?></td>
                            <td class="text-center"><?= !empty($a['jam_keluar']) ? date('H:i', strtotime($a['jam_keluar'])) : '--:--' ?></td>
                            <td class="text-center">
                                <?php 
                                $status = $a['status'] ?? 'Hadir';
                                if($status == 'Hadir') echo '<span class="badge bg-success">Hadir</span>';
                                elseif(in_array($status, ['Sakit', 'Izin'])) echo '<span class="badge bg-warning text-dark">'.$status.'</span>';
                                else echo '<span class="badge bg-danger">'.$status.'</span>';
                                ?>
                            </td>
                            <td>
                                <?php if($status == 'Hadir' && !empty($a['foto_masuk'])): ?>
                                    <button class="btn btn-sm btn-outline-primary rounded-pill btn-detail d-print-none" 
                                            data-bs-toggle="modal" data-bs-target="#modalDetail"
                                            data-nama="<?= $a['nama_lengkap'] ?>"
                                            data-status="Hadir"
                                            data-ket="Presensi masuk dilakukan pada jam <?= date('H:i', strtotime($a['jam_masuk'])) ?>"
                                            data-foto="<?= $a['foto_masuk'] ?>"
                                            data-folder="absen">
                                        <i class="fa fa-camera me-1"></i> Foto Masuk
                                    </button>
                                <?php elseif(in_array($status, ['Izin', 'Sakit'])): ?>
                                    <?php $file_bukti = !empty($a['bukti_foto']) ? $a['bukti_foto'] : $a['foto_masuk']; ?>
                                    <button class="btn btn-sm btn-info text-white rounded-pill btn-detail shadow-sm d-print-none" 
                                            data-bs-toggle="modal" data-bs-target="#modalDetail"
                                            data-nama="<?= $a['nama_lengkap'] ?>"
                                            data-status="<?= $status ?>"
                                            data-ket="<?= $a['keterangan'] ?: 'Tidak ada keterangan tambahan' ?>"
                                            data-foto="<?= $file_bukti ?>"
                                            data-folder="bukti">
                                        <i class="fa fa-eye me-1"></i> Lihat Bukti
                                    </button>
                                <?php endif; ?>

                                <?php if(!empty($a['keterangan'])): ?>
                                    <small class="text-muted d-block italic mt-1"><?= htmlspecialchars($a['keterangan']) ?></small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    </div>

<script>
// ... (Script JS Anda sebelumnya) ...
</script>

<?php include '../../includes/footer_admin.php'; ?>