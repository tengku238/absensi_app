<?php
session_start();
require_once '../../config/database.php';

// Proteksi Halaman
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// Data Pendukung UI
$title = "Data Karyawan";
$page_title = "Manajemen Data Karyawan";
$page = "karyawan";

try {
    // 1. Ambil data statistik untuk kartu atas
    $total_all = $pdo->query("SELECT COUNT(*) FROM karyawan")->fetchColumn();
    $total_admin = $pdo->query("SELECT COUNT(*) FROM karyawan k JOIN roles r ON k.id_role = r.id_role WHERE r.nama_role = 'Admin'")->fetchColumn();
    $total_manager = $pdo->query("SELECT COUNT(*) FROM karyawan k JOIN roles r ON k.id_role = r.id_role WHERE r.nama_role = 'Manager'")->fetchColumn();
    $total_staff = $pdo->query("SELECT COUNT(*) FROM karyawan k JOIN roles r ON k.id_role = r.id_role WHERE r.nama_role = 'Karyawan'")->fetchColumn();

    // 2. Query Data Karyawan (Sesuai perbaikan JOIN Anda)
    $query = "SELECT k.*, r.nama_role 
              FROM karyawan k 
              JOIN roles r ON k.id_role = r.id_role 
              ORDER BY k.id_karyawan DESC";
    $stmt = $pdo->query($query);
    $karyawan_list = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Sertakan Header & Sidebar
include '../../includes/header_admin.php';
include '../../includes/sidebar_admin.php';
?>

<style>
    .stat-card { border: none; border-radius: 4px; color: white; position: relative; min-height: 100px; }
    .stat-card .icon-bg { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); font-size: 3.5rem; opacity: 0.2; }
    
    .bg-total { background-color: #007bff; }
    .bg-admin { background-color: #28a745; }
    .bg-manager { background-color: #17a2b8; }
    .bg-karyawan { background-color: #ffc107; }

    .card-table-header { background-color: #4a90e2; color: white; border-radius: 4px 4px 0 0 !important; }
    .table thead th { background-color: #f8f9fa; text-transform: uppercase; font-size: 0.85rem; border-bottom: 2px solid #dee2e6; }
    .badge-role { font-size: 0.75rem; padding: 5px 10px; border-radius: 4px; }
</style>

<div id="content" class="p-4">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card bg-total p-3 shadow-sm">
                <div class="small fw-bold mb-1">Total Karyawan</div>
                <h2 class="mb-0 fw-bold"><?= $total_all ?></h2>
                <i class="fa fa-users icon-bg"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-admin p-3 shadow-sm">
                <div class="small fw-bold mb-1">Admin System</div>
                <h2 class="mb-0 fw-bold"><?= $total_admin ?></h2>
                <i class="fa fa-user-shield icon-bg"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-manager p-3 shadow-sm text-white">
                <div class="small fw-bold mb-1 text-white">Total Manager</div>
                <h2 class="mb-0 fw-bold"><?= $total_manager ?></h2>
                <i class="fa fa-user-tie icon-bg"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-karyawan p-3 shadow-sm text-white">
                <div class="small fw-bold mb-1 text-white">Karyawan</div>
                <h2 class="mb-0 fw-bold"><?= $total_staff ?></h2>
                <i class="fa fa-user icon-bg"></i>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header card-table-header p-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="fa fa-table me-2"></i>Daftar Seluruh Karyawan</h6>
            <a href="form_input_karyawan.php" class="btn btn-sm btn-light text-primary fw-bold shadow-sm">
                <i class="fa fa-plus-circle me-1"></i> Tambah Karyawan
            </a>
        </div>
        <div class="card-body p-0">
            <div class="p-3 bg-light border-bottom">
                <div class="input-group input-group-sm w-25">
                    <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" id="searchKaryawan" placeholder="Cari NIK atau Nama...">
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th class="py-3">NO</th>
                            <th>NIK</th>
                            <th class="text-start">NAMA LENGKAP</th>
                            <th>USERNAME</th>
                            <th>JABATAN</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="karyawanTable">
                        <?php if(empty($karyawan_list)): ?>
                            <tr><td colspan="6" class="py-4 text-muted">Data tidak ditemukan.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($karyawan_list as $k): ?>
                            <tr>
                                <td class="fw-bold text-muted"><?= $no++ ?></td>
                                <td class="text-primary fw-bold"><?= htmlspecialchars($k['nik']) ?></td>
                                <td class="text-start"><?= htmlspecialchars($k['nama_lengkap']) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($k['username']) ?></td>
                                <td>
                                    <?php 
                                        $badge = 'bg-secondary';
                                        if($k['nama_role'] == 'Admin') $badge = 'bg-danger';
                                        if($k['nama_role'] == 'Manager') $badge = 'bg-info';
                                    ?>
                                    <span class="badge badge-role <?= $badge ?>"><?= $k['nama_role'] ?></span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="edit_karyawan.php?id=<?= $k['id_karyawan'] ?>" class="btn btn-sm btn-outline-warning shadow-sm me-1">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="hapus_karyawan.php?id=<?= $k['id_karyawan'] ?>" 
                                           class="btn btn-sm btn-outline-danger shadow-sm"
                                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Pencarian Client-side sederhana
    document.getElementById('searchKaryawan').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#karyawanTable tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
        });
    });
</script>

<?php include '../../includes/footer_admin.php'; ?>