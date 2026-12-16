<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// Proses Approve/Reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_cuti = $_GET['id'];
    $status = ($_GET['action'] == 'approve') ? 'Approved' : 'Rejected';
    
    $update = $pdo->prepare("UPDATE cuti SET status_approval = ? WHERE id_cuti = ?");
    $update->execute([$status, $id_cuti]);
    header("Location: kelola_cuti.php");
    exit;
}

$title = "Persetujuan Cuti";
$page_title = "Manajemen Pengajuan Cuti";
$page = "kelola_cuti";

$query = "SELECT c.*, k.nama_lengkap FROM cuti c JOIN karyawan k ON c.id_karyawan = k.id_karyawan ORDER BY c.tgl_pengajuan DESC";
$cuti = $pdo->query($query)->fetchAll();

include '../../includes/header_admin.php';
include '../../includes/sidebar_admin.php';
include '../../includes/topbar_admin.php';
?>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-hourglass-half me-2 text-warning"></i>Daftar Pengajuan Cuti</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tgl Pengajuan</th>
                        <th>Nama Karyawan</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cuti as $c): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($c['tgl_pengajuan'] ?? date('Y-m-d'))) ?></td>
                        <td class="fw-medium"><?= htmlspecialchars($c['nama_lengkap'] ?? 'Tanpa Nama') ?></td>
                        <td><?= date('d M Y', strtotime($c['tgl_mulai'] ?? date('Y-m-d'))) ?></td>
                        <td><?= date('d M Y', strtotime($c['tgl_selesai'] ?? date('Y-m-d'))) ?></td>
                        <td><small><?= htmlspecialchars($c['alasan'] ?? '-') ?></small></td>
                        <td>
                            <?php 
                            $status = $c['status_approval'] ?? 'Pending';
                            if($status == 'Approved') echo '<span class="badge bg-success">Disetujui</span>';
                            elseif($status == 'Rejected') echo '<span class="badge bg-danger">Ditolak</span>';
                            else echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if($status == 'Pending'): ?>
                            <a href="?action=approve&id=<?= $c['id_cuti'] ?>" class="btn btn-success btn-sm text-white mb-1" title="Setujui"><i class="fas fa-check"></i></a>
                            <a href="?action=reject&id=<?= $c['id_cuti'] ?>" class="btn btn-danger btn-sm mb-1" title="Tolak"><i class="fas fa-times"></i></a>
                            <?php else: ?>
                            <span class="text-muted"><small>Selesai</small></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($cuti)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan cuti.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer_admin.php'; ?>