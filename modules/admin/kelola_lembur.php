<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php"); exit;
}

// Proses Approve/Reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_lembur = $_GET['id'];
    $status = ($_GET['action'] == 'approve') ? 'Approved' : 'Rejected';
    $update = $pdo->prepare("UPDATE lembur SET status_approval = ? WHERE id_lembur = ?");
    $update->execute([$status, $id_lembur]);
    header("Location: kelola_lembur.php"); exit;
}

$title = "Persetujuan Lembur";
include '../../includes/header_admin.php';
include '../../includes/sidebar_admin.php';
include '../../includes/topbar_admin.php';

$query = "SELECT l.*, k.nama_lengkap FROM lembur l JOIN karyawan k ON l.id_karyawan = k.id_karyawan ORDER BY l.tgl_lembur DESC";
$lembur = $pdo->query($query)->fetchAll();
?>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-clock me-2 text-danger"></i>Daftar Pengajuan Lembur</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tgl Pengajuan</th>
                        <th>Karyawan</th>
                        <th>Tgl Lembur</th>
                        <th>Waktu</th>
                        <th>Durasi Aktual</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lembur as $l): 
                        // Perbaikan Error Tanggal
                        $tgl_aju = !empty($l['tgl_pengajuan']) ? date('d/m/Y', strtotime($l['tgl_pengajuan'])) : date('d/m/Y', strtotime($l['tgl_lembur']));
                        
                        // Perbaikan Durasi Real Time
                        $jam_mulai = strtotime($l['jam_mulai']);
                        $jam_selesai = strtotime($l['jam_selesai']);
                        if ($jam_selesai < $jam_mulai) $jam_selesai += 86400;
                        $selisih = $jam_selesai - $jam_mulai;
                        $jam = floor($selisih / 3600);
                        $menit = floor(($selisih % 3600) / 60);
                    ?>
                    <tr>
                        <td><small class="text-muted"><?= $tgl_aju ?></small></td>
                        <td><strong><?= htmlspecialchars($l['nama_lengkap']) ?></strong><br><small><?= htmlspecialchars($l['keterangan']) ?></small></td>
                        <td><?= date('d M Y', strtotime($l['tgl_lembur'])) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= date('H:i', $jam_mulai) ?> - <?= date('H:i', strtotime($l['jam_selesai'])) ?></span></td>
                        <td><span class="text-primary fw-bold"><?= $jam ?> Jam <?= $menit > 0 ? $menit.'m' : '' ?></span></td>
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
                                <a href="?action=approve&id=<?= $l['id_lembur'] ?>" class="btn btn-success btn-sm"><i class="fas fa-check"></i></a>
                                <a href="?action=reject&id=<?= $l['id_lembur'] ?>" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></a>
                            <?php else: ?>
                                <i class="fas fa-check-double text-muted"></i>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../includes/footer_admin.php'; ?>