<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// Proses Approve/Reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_lembur = $_GET['id'];
    $status = ($_GET['action'] == 'approve') ? 'Approved' : 'Rejected';
    
    $update = $pdo->prepare("UPDATE lembur SET status_approval = ? WHERE id_lembur = ?");
    $update->execute([$status, $id_lembur]);
    header("Location: kelola_lembur.php");
    exit;
}

$title = "Persetujuan Lembur";
$page_title = "Manajemen Pengajuan Lembur";
$page = "kelola_lembur";

$query = "SELECT l.*, k.nama_lengkap FROM lembur l JOIN karyawan k ON l.id_karyawan = k.id_karyawan ORDER BY l.tgl_lembur DESC";
$lembur = $pdo->query($query)->fetchAll();

include '../../includes/header_admin.php';
include '../../includes/sidebar_admin.php';
include '../../includes/topbar_admin.php';
?>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-clock me-2 text-danger"></i>Daftar Pengajuan Lembur</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tgl Pengajuan</th>
                        <th>Nama Karyawan</th>
                        <th>Tgl Lembur</th>
                        <th>Durasi (Jam)</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lembur as $l): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($l['tgl_pengajuan'] ?? date('Y-m-d'))) ?></td>
                        <td class="fw-medium"><?= htmlspecialchars($l['nama_lengkap'] ?? 'Tanpa Nama') ?></td>
                        <td><?= date('d M Y', strtotime($l['tgl_lembur'] ?? date('Y-m-d'))) ?></td>
                        <td><?= htmlspecialchars($l['durasi'] ?? '0') ?> Jam</td>
                        <td><small><?= htmlspecialchars($l['keterangan'] ?? '-') ?></small></td>
                        <td>
                            <?php 
                            $status = $l['status_approval'] ?? 'Pending';
                            if($status == 'Approved') echo '<span class="badge bg-success">Disetujui</span>';
                            elseif($status == 'Rejected') echo '<span class="badge bg-danger">Ditolak</span>';
                            else echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if($status == 'Pending'): ?>
                            <a href="?action=approve&id=<?= $l['id_lembur'] ?>" class="btn btn-success btn-sm text-white mb-1" title="Setujui"><i class="fas fa-check"></i></a>
                            <a href="?action=reject&id=<?= $l['id_lembur'] ?>" class="btn btn-danger btn-sm mb-1" title="Tolak"><i class="fas fa-times"></i></a>
                            <?php else: ?>
                            <span class="text-muted"><small>Selesai</small></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($lembur)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan lembur.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer_admin.php'; ?>