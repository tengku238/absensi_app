<?php
session_start();
require_once '../../config/database.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Karyawan') {
    header("Location: ../../index.php");
    exit;
}

$id_karyawan = $_SESSION['id_karyawan'];
$pesan = '';

// 2. Proses Simpan Pengajuan Lembur
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajukan_lembur'])) {
    $tgl_lembur = $_POST['tgl_lembur'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $keterangan = $_POST['keterangan'];

    try {
        $stmt = $pdo->prepare("INSERT INTO lembur (id_karyawan, tgl_lembur, jam_mulai, jam_selesai, keterangan, status_approval) VALUES (?, ?, ?, ?, ?, 'Pending')");
        $stmt->execute([$id_karyawan, $tgl_lembur, $jam_mulai, $jam_selesai, $keterangan]);
        $pesan = "
        <div class='alert alert-success alert-dismissible fade show border-0 shadow-sm' role='alert'>
            <i class='fa fa-check-circle me-2'></i> Pengajuan lembur berhasil dikirim!
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
    } catch (PDOException $e) {
        $pesan = "<div class='alert alert-danger shadow-sm'>Gagal mengirim pengajuan. Pastikan database sudah siap.</div>";
    }
}

// 3. Ambil Riwayat Lembur
$riwayat_lembur = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM lembur WHERE id_karyawan = ? ORDER BY tgl_lembur DESC, id_lembur DESC");
    $stmt->execute([$id_karyawan]);
    $riwayat_lembur = $stmt->fetchAll();
} catch (PDOException $e) {}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Lembur - Portal Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Inter', sans-serif; }
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .form-label { font-size: 0.9rem; color: #555; font-weight: 600; }
        .status-badge { font-size: 0.75rem; padding: 5px 10px; border-radius: 20px; font-weight: 600; }
        .table thead th { background-color: #f8f9fa; border: none; color: #666; font-size: 0.8rem; text-transform: uppercase; }
    </style>
</head>
<body>

    <?php include '../../includes/sidebar_karyawan.php'; ?>

    <div class="main-content">
        <div class="mb-4">
            <h4 class="fw-bold">Pengajuan Lembur</h4>
            <p class="text-muted">Catat jam kerja tambahan Anda untuk mendapatkan kompensasi.</p>
        </div>
        
        <?= $pesan ?>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card card-custom border-top border-danger border-4 h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fa fa-clock text-danger me-2"></i>Form Kerja Lembur</h6>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lembur</label>
                                <input type="date" name="tgl_lembur" class="form-control rounded-3" required value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label">Jam Mulai</label>
                                    <input type="time" name="jam_mulai" class="form-control rounded-3" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Jam Selesai</label>
                                    <input type="time" name="jam_selesai" class="form-control rounded-3" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Deskripsi Pekerjaan</label>
                                <textarea name="keterangan" class="form-control rounded-3" rows="3" placeholder="Apa yang Anda kerjakan?" required></textarea>
                            </div>
                            <button type="submit" name="ajukan_lembur" class="btn btn-danger w-100 rounded-pill py-2 shadow-sm fw-bold">
                                <i class="fa fa-paper-plane me-2"></i>Kirim Pengajuan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card card-custom h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fa fa-history text-secondary me-2"></i>Riwayat Lembur Saya</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Keterangan</th>
                                        <th class="text-center pe-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($riwayat_lembur)): ?>
                                        <?php foreach ($riwayat_lembur as $row): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold" style="font-size: 0.9rem;">
                                                    <?= date('d M Y', strtotime($row['tgl_lembur'])) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <small class="badge bg-light text-dark border fw-normal">
                                                    <?= date('H:i', strtotime($row['jam_mulai'])) ?> - <?= date('H:i', strtotime($row['jam_selesai'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <small class="text-muted text-truncate d-inline-block" style="max-width: 150px;">
                                                    <?= $row['keterangan'] ?>
                                                </small>
                                            </td>
                                            <td class="text-center pe-4">
                                                <?php if($row['status_approval'] == 'Pending'): ?>
                                                    <span class="status-badge bg-warning text-dark">Pending</span>
                                                <?php elseif($row['status_approval'] == 'Approved'): ?>
                                                    <span class="status-badge bg-success text-white">Approved</span>
                                                <?php else: ?>
                                                    <span class="status-badge bg-danger text-white">Rejected</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fa fa-clock fa-3x mb-3 opacity-25"></i>
                                                <p>Belum ada riwayat lembur.</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>