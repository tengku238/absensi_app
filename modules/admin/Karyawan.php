<?php
session_start();
require_once '../../config/database.php';

// Proteksi Halaman
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// --- QUERY STATISTIK KARYAWAN ---
// Total Semua Karyawan
$total_karyawan = $pdo->query("SELECT COUNT(*) FROM karyawan")->fetchColumn();
// Total Admin
$total_admin = $pdo->query("SELECT COUNT(*) FROM karyawan WHERE id_role = 1")->fetchColumn();
// Total Manager
$total_manager = $pdo->query("SELECT COUNT(*) FROM karyawan WHERE id_role = 2")->fetchColumn();
// Total Staff/Karyawan Biasa
$total_staff = $pdo->query("SELECT COUNT(*) FROM karyawan WHERE id_role = 3")->fetchColumn();

// --- QUERY DAFTAR KARYAWAN ---
$stmt = $pdo->query("SELECT k.*, r.nama_role FROM karyawan k JOIN roles r ON k.id_role = r.id_role ORDER BY k.nik ASC");
$data_karyawan = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan - Halaman Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 250px; --primary-blue: #3c8dbc; }
        body { background-color: #f4f6f9; font-family: 'Source Sans Pro', sans-serif; }
        
        /* Sidebar Styling */
        #sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: #fff; border-right: 1px solid #dee2e6; }
        .sidebar-header { padding: 15px; background: #343a40; color: #fff; font-weight: bold; text-align: center; }
        .sidebar-icons { display: flex; padding: 10px; gap: 5px; }
        .icon-box { flex: 1; height: 35px; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: white; }
        .nav-link { color: #555; padding: 12px 20px; border-bottom: 1px solid #f1f1f1; }
        .nav-link.active { background: #f8f9fa; color: var(--primary-blue); border-left: 4px solid var(--primary-blue); font-weight: bold; }

        /* Main Content */
        #content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); }
        .navbar { background: #343a40 !important; color: white; }

        /* Dashboard Cards */
        .card-stat { border: none; border-radius: 10px; color: white; transition: 0.3s; position: relative; overflow: hidden; }
        .card-stat:hover { transform: translateY(-5px); }
        .icon-bg { position: absolute; right: 10px; bottom: 10px; opacity: 0.2; font-size: 3rem; }
        
        /* Table Style */
        .card-header-blue { background-color: #3c8dbc; color: white; font-weight: bold; }
    </style>
</head>
<body>

<div id="sidebar">
    <div class="sidebar-header">Halaman Admin</div>
    <div class="sidebar-icons">
        <div class="icon-box bg-success"><i class="fa fa-user"></i></div>
        <div class="icon-box bg-info"><i class="fa fa-cloud"></i></div>
        <div class="icon-box bg-warning"><i class="fa fa-tshirt"></i></div>
        <div class="icon-box bg-danger"><i class="fa fa-sync"></i></div>
    </div>
    <nav class="nav flex-column mt-2">
        <a href="dashboard.php" class="nav-link"><i class="fa fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="data_karyawan.php" class="nav-link active"><i class="fa fa-users me-2"></i> Data Karyawan</a>
        <a href="form_input_karyawan.php" class="nav-link"><i class="fa fa-file-alt me-2"></i> Form Input Karyawan</a>
        <a href="rekap_absensi.php" class="nav-link"><i class="fa fa-file-alt me-2"></i> Rekap Absensi</a>  
        <a href="../../logout.php" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Keluar</a>
    </nav>
</div>

<div id="content">
    <nav class="navbar navbar-expand-lg navbar-dark px-4 py-3 shadow-sm">
        <div class="container-fluid">
            <span class="navbar-text"><i class="fa fa-users me-2"></i> Manajemen Data Karyawan</span>
            <span class="small">Administrator: <strong><?= $_SESSION['nama'] ?></strong></span>
        </div>
    </nav>

    <div class="container-fluid p-4">
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card card-stat bg-primary p-3">
                    <small>Total Karyawan</small>
                    <h3 class="fw-bold"><?= $total_karyawan ?></h3>
                    <i class="fa fa-users icon-bg"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-success p-3">
                    <small>Admin System</small>
                    <h3 class="fw-bold"><?= $total_admin ?></h3>
                    <i class="fa fa-user-shield icon-bg"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-info p-3">
                    <small>Total Manager</small>
                    <h3 class="fw-bold"><?= $total_manager ?></h3>
                    <i class="fa fa-user-tie icon-bg"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-warning p-3">
                    <small>Karyawan</small>
                    <h3 class="fw-bold"><?= $total_staff ?></h3>
                    <i class="fa fa-user icon-bg"></i>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header card-header-blue d-flex justify-content-between align-items-center">
                <span><i class="fa fa-table me-2"></i> Daftar Seluruh Karyawan</span>
                <a href="form_input_karyawan.php" class="btn btn-sm btn-light text-primary fw-bold">
                    <i class="fa fa-plus me-1"></i> Tambah Karyawan
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="input-group input-group-sm w-50">
                            <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                            <input type="text" class="form-control" placeholder="Cari NIK atau Nama Karyawan...">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr class="text-center small text-uppercase bg-light">
                                <th width="50">No</th>
                                <th>NIK</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($data_karyawan as $row): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="fw-bold text-primary"><?= $row['nik'] ?></td>
                                <td><?= $row['nama_lengkap'] ?></td>
                                <td><code class="text-muted"><?= $row['username'] ?></code></td>
                                <td class="text-center">
                                    <?php 
                                        $badge = ($row['id_role'] == 1) ? 'bg-danger' : (($row['id_role'] == 2) ? 'bg-info' : 'bg-secondary');
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= $row['nama_role'] ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-warning" title="Edit Data"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-outline-danger" title="Hapus Karyawan"><i class="fa fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<a href="dashboard.php" class="btn btn-secondary">Kembali</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>