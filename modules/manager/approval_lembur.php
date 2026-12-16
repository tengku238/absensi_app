<?php
session_start();
require_once '../../config/database.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Manager') {
    header("Location: ../../index.php");
    exit;
}

$pesan = '';

// 2. Proses Approval / Rejection Lembur
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_lembur']) && isset($_POST['aksi'])) {
    $id_lembur = $_POST['id_lembur'];
    $status_baru = ($_POST['aksi'] == 'approve') ? 'Approved' : 'Rejected';
    
    try {
        $stmt = $pdo->prepare("UPDATE lembur SET status_approval = ? WHERE id_lembur = ?");
        $stmt->execute([$status_baru, $id_lembur]);
        
        $alert_type = ($status_baru == 'Approved') ? 'success' : 'danger';
        $pesan = "
        <div class='alert alert-$alert_type alert-dismissible fade show border-0 shadow-sm' role='alert'>
            <i class='fa fa-check-circle me-2'></i> Pengajuan lembur berhasil di-<strong>$status_baru</strong>!
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    } catch (PDOException $e) {
        $pesan = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// 3. Ambil Data Pengajuan Lembur (Hanya yang Pending)
$data_lembur = [];
try {
    $stmt = $pdo->query("SELECT l.*, k.nama_lengkap, k.nik 
                         FROM lembur l 
                         JOIN karyawan k ON l.id_karyawan = k.id_karyawan 
                         WHERE l.status_approval = 'Pending' 
                         ORDER BY l.tgl_lembur ASC");
    $data_lembur = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_msg = "Terjadi kesalahan saat mengambil data.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Lembur - Manager Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --manager-dark: #2c3e50; --manager-blue: #3498db; }
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        
        /* Layout */
        #content { margin-left: var(--sidebar-width); min-height: 100vh; transition: 0.3s; }
        .header-nav { background: #fff; padding: 20px 30px; border-bottom: 1px solid #e0e0e0; position: sticky; top: 0; z-index: 99; }
        
        /* Card & Table */
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .table thead th { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; padding: 15px; }
        .badge-time { font-weight: 500; font-size: 0.85rem; padding: 6px 12px; }
        .btn-approve { background: #27ae60; color: white; border: none; }
        .btn-approve:hover { background: #219150; color: white; transform: translateY(-2px); }
        .btn-reject { background: #e74c3c; color: white; border: none; }
        .btn-reject:hover { background: #c0392b; color: white; transform: translateY(-2px); }
        .btn-action { transition: 0.2s; border-radius: 8px; }
    </style>
</head>
<body>

<?php include '../../includes/sidebar_manager.php'; ?>

<div id="content">
    <div class="header-nav d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-bold text-dark">Persetujuan Lembur</h4>
            <p class="text-muted small mb-0">Verifikasi lembur tim untuk menjaga produktivitas</p>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge bg-light text-danger border border-danger py-2 px-3 rounded-pill shadow-sm">
                <i class="fa fa-fire me-2"></i><?= count($data_lembur) ?> Perlu Tindakan
            </span>
        </div>
    </div>

    <div class="container-fluid p-4">
        
        <?= $pesan ?>

        <div class="card card-custom overflow-hidden">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="mb-0 fw-bold"><i class="fa fa-list text-primary me-2"></i>Antrian Pengajuan Lembur</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Tgl Lembur</th>
                                <th>Karyawan</th>
                                <th class="text-center">Jam Kerja</th>
                                <th>Keterangan Tugas</th>
                                <th class="text-center pe-4">Keputusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($data_lembur) > 0): ?>
                                <?php foreach($data_lembur as $row): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($row['tgl_lembur'])) ?></div>
                                        <small class="text-muted"><?= date('l', strtotime($row['tgl_lembur'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($row['nama_lengkap']) ?></div>
                                        <code class="text-muted small"><?= $row['nik'] ?></code>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-success border badge-time">
                                            <?= date('H:i', strtotime($row['jam_mulai'])) ?>
                                        </span>
                                        <i class="fa fa-arrow-right mx-1 text-muted small"></i>
                                        <span class="badge bg-light text-danger border badge-time">
                                            <?= date('H:i', strtotime($row['jam_selesai'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-wrap" style="max-width: 250px;">
                                        <p class="mb-0 small text-secondary italic">"<?= htmlspecialchars($row['keterangan']) ?>"</p>
                                    </td>
                                    <td class="text-center pe-4">
                                        <form method="POST" class="d-flex justify-content-center gap-2">
                                            <input type="hidden" name="id_lembur" value="<?= $row['id_lembur'] ?>">
                                            
                                            <button type="submit" name="aksi" value="approve" 
                                                    class="btn btn-sm btn-approve btn-action px-3 shadow-sm"
                                                    onclick="return confirm('Setujui pengajuan lembur ini?')">
                                                <i class="fa fa-check me-1"></i> Terima
                                            </button>
                                            
                                            <button type="submit" name="aksi" value="reject" 
                                                    class="btn btn-sm btn-reject btn-action px-3 shadow-sm"
                                                    onclick="return confirm('Tolak pengajuan lembur ini?')">
                                                <i class="fa fa-times me-1"></i> Tolak
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/5058/5058436.png" width="80" class="opacity-25 mb-3">
                                        <p class="text-muted mb-0">Hebat! Semua pengajuan lembur sudah diproses.</p>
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

   <?php include '../../includes/footer_manager.php'; ?>