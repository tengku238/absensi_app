<?php
session_start();
require_once '../../config/database.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Manager') {
    header("Location: ../../index.php");
    exit;
}

$pesan = '';

// 2. Proses Approval / Rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_cuti']) && isset($_POST['aksi'])) {
    $id_cuti = $_POST['id_cuti'];
    $status_baru = ($_POST['aksi'] == 'approve') ? 'Approved' : 'Rejected';
    
    try {
        $stmt = $pdo->prepare("UPDATE cuti SET status_approval = ? WHERE id_cuti = ?");
        $stmt->execute([$status_baru, $id_cuti]);
        
        $warna_alert = ($status_baru == 'Approved') ? 'success' : 'danger';
        $icon = ($status_baru == 'Approved') ? 'check-circle' : 'times-circle';
        
        $pesan = "
        <div class='alert alert-$warna_alert alert-dismissible fade show border-0 shadow-sm' role='alert'>
            <i class='fa fa-$icon me-2'></i> Pengajuan cuti berhasil di-<strong>$status_baru</strong>!
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    } catch (PDOException $e) {
        $pesan = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// 3. Ambil Data Pengajuan Cuti (Hanya yang Pending)
$data_cuti = [];
try {
    $stmt = $pdo->query("SELECT c.*, k.nama_lengkap, k.nik 
                         FROM cuti c 
                         JOIN karyawan k ON c.id_karyawan = k.id_karyawan 
                         WHERE c.status_approval = 'Pending' 
                         ORDER BY c.tgl_pengajuan DESC");
    $data_cuti = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_db = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Cuti - Manager Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --manager-dark: #2c3e50; --manager-blue: #3498db; }
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        
        /* CSS Sidebar & Content sync */
        #sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: #fff; border-right: 1px solid #e0e0e0; z-index: 100; }
        .sidebar-brand { padding: 25px; background: var(--manager-dark); color: #fff; text-align: center; font-weight: 700; letter-spacing: 1px; }
        .nav-link { color: #5a6a85; padding: 15px 25px; border-left: 4px solid transparent; transition: 0.3s; font-size: 0.95rem; }
        .nav-link:hover, .nav-link.active { background: #f0f7ff; color: var(--manager-blue); border-left-color: var(--manager-blue); }
        
        #content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .header-nav { background: #fff; padding: 20px 30px; border-bottom: 1px solid #e0e0e0; }
        
        .table thead th { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
        .btn-action { transition: all 0.2s; }
        .btn-action:hover { transform: translateY(-2px); }
    </style>
</head>
<body>

<?php 
include '../../includes/sidebar_manager.php'; 
   
?>

<div id="content">
    <div class="header-nav d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-bold text-dark">Persetujuan Cuti</h4>
            <p class="text-muted small mb-0">Manajemen permohonan istirahat karyawan</p>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge bg-light text-primary border py-2 px-3">
                <i class="fa fa-hourglass-half me-2"></i><?= count($data_cuti) ?> Menunggu Review
            </span>
        </div>
    </div>

    <div class="container-fluid p-4">
        
        <?= $pesan ?>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-0">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="mb-0 fw-bold"><i class="fa fa-clipboard-list text-primary me-2"></i>Antrian Pengajuan</h6>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="ps-4">Tgl. Pengajuan</th>
                                <th>Karyawan</th>
                                <th>Rentang Tanggal</th>
                                <th>Durasi</th>
                                <th>Alasan</th>
                                <th class="text-center pe-4">Konfirmasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($data_cuti) > 0): ?>
                                <?php foreach($data_cuti as $row): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($row['tgl_pengajuan'])) ?></div>
                                        <small class="text-muted"><?= date('H:i', strtotime($row['tgl_pengajuan'])) ?> WIB</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= $row['nama_lengkap'] ?></div>
                                        <code class="text-muted small"><?= $row['nik'] ?></code>
                                    </td>
                                    <td>
                                        <span class="text-dark fw-medium"><?= date('d/m/y', strtotime($row['tgl_mulai'])) ?></span> 
                                        <i class="fa fa-arrow-right mx-1 text-muted" style="font-size: 10px;"></i> 
                                        <span class="text-dark fw-medium"><?= date('d/m/y', strtotime($row['tgl_selesai'])) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-light text-dark border px-3">
                                            <?= $row['lama_cuti'] ?? '-' ?> Hari
                                        </span>
                                    </td>
                                    <td class="text-wrap" style="max-width: 200px;">
                                        <small class="text-secondary italic">"<?= htmlspecialchars($row['alasan']) ?>"</small>
                                    </td>
                                    <td class="text-center pe-4">
                                        <form method="POST" class="d-flex justify-content-center gap-2">
                                            <input type="hidden" name="id_cuti" value="<?= $row['id_cuti'] ?>">
                                            
                                            <button type="submit" name="aksi" value="approve" 
                                                    class="btn btn-sm btn-success btn-action rounded-pill px-3 shadow-sm" 
                                                    onclick="return confirm('Apakah Anda yakin menyetujui cuti ini?')">
                                                <i class="fa fa-check me-1"></i> Approve
                                            </button>
                                            
                                            <button type="submit" name="aksi" value="reject" 
                                                    class="btn btn-sm btn-outline-danger btn-action rounded-pill px-3 shadow-sm" 
                                                    onclick="return confirm('Tolak pengajuan cuti ini?')">
                                                <i class="fa fa-times me-1"></i> Reject
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/5058/5058436.png" width="80" class="opacity-25 mb-3">
                                        <p class="text-muted">Luar biasa! Tidak ada antrian pengajuan cuti saat ini.</p>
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