<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sesuai screenshot error, pastikan nama variabel dan kolom database sinkron
    $nama_lengkap = $_POST['nama_lengkap']; 
    $username = $_POST['username'];
    $email = $_POST['email'];
    $nik = $_POST['nik'];
    $no_hp = $_POST['no_hp'];
    $id_role = $_POST['id_role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    try {
        // 1. Cek duplikasi email atau NIK
        $cek = $pdo->prepare("SELECT id_karyawan FROM karyawan WHERE email = ? OR nik = ?");
        $cek->execute([$email, $nik]);
        
        if ($cek->rowCount() > 0) {
            $error_msg = "Email atau NIK sudah terdaftar!";
        } else {
            // 2. PERBAIKAN DI SINI: Ubah angka 3 menjadi '?' agar jumlah parameter pas (7 parameter)
            $sql = "INSERT INTO karyawan (nik, nama_lengkap, username, email, password, no_hp, id_role) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // Eksekusi dengan 7 variabel yang sesuai dengan 7 tanda '?' di atas
            if ($stmt->execute([$nik, $nama_lengkap, $username, $email, $password, $no_hp, $id_role])) {
                $success_msg = "Karyawan berhasil ditambahkan!";
            } else {
                $error_msg = "Gagal menambahkan karyawan.";
            }
        }
    } catch (PDOException $e) {
        $error_msg = "Kesalahan Database: " . $e->getMessage();
    }
}

$title = "Tambah Karyawan";
$page_title = "Input Data Karyawan";
$page = "karyawan";

include '../../includes/header_admin.php';
include '../../includes/sidebar_admin.php';
include '../../includes/topbar_admin.php';
?>

<div class="container-fluid">
    <?php if($success_msg): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= $success_msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if($error_msg): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= $error_msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mb-4" style="max-width: 800px;">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="m-0 fw-bold text-dark">Form Pendaftaran Karyawan Baru</h6>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Nomor Induk Karyawan (NIK)</label>
                        <input type="text" name="nik" class="form-control" required placeholder="Contoh: 351515080...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>                
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="contoh@gmail.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">No. Handphone</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="0812...">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-muted small">Daftar Sebagai</label>
                        <select name="id_role" class="form-select form-control" required>
                            <option value="3">Karyawan</option>
                            <option value="2">Manager</option>
                            <option value="1">Admin</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-medium">Password </label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="mt-4 border-top pt-3 text-end">
                    <a href="data_karyawan.php" class="btn btn-light border shadow-sm me-2">Kembali</a>
                    <button type="submit" class="btn btn-primary shadow-sm"><i class="fas fa-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer_admin.php'; ?>