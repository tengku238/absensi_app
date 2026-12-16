<?php
session_start();
require_once 'config/database.php';

// Jika sudah login, langsung arahkan ke dashboard yang sesuai
if (isset($_SESSION['id_karyawan'])) {
    if ($_SESSION['role'] == 'Admin') header("Location: modules/admin/dashboard.php");
    else if ($_SESSION['role'] == 'Manager') header("Location: modules/manager/dashboard.php");
    else header("Location: modules/karyawan/dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ---- PROSES REGISTER ----
    if (isset($_POST['register'])) {
        $nik = htmlspecialchars($_POST['nik']);
        $nama = htmlspecialchars($_POST['nama_lengkap']);
        $username = htmlspecialchars($_POST['username']);
        $email = htmlspecialchars($_POST['email']); // Tambahan field email
        $no_hp = htmlspecialchars($_POST['no_hp']); // Tambahan field no_hp
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $id_role = $_POST['id_role'];

        try {
            // Cek apakah email, username, atau NIK sudah ada (Menyamakan dengan form_input)
            $cek = $pdo->prepare("SELECT * FROM karyawan WHERE username = ? OR nik = ? OR email = ?");
            $cek->execute([$username, $nik, $email]);
            
            if ($cek->rowCount() > 0) {
                $error = "Gagal: Username, NIK, atau Email sudah terdaftar!";
            } else {
                // Query Insert disamakan dengan form_input_karyawan.php
                $sql = "INSERT INTO karyawan (nik, nama_lengkap, username, email, password, no_hp, id_role) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nik, $nama, $username, $email, $password, $no_hp, $id_role]);
                
                $success = "Registrasi berhasil! Silakan login.";
            }
        } catch(PDOException $e) {
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }

    // ---- PROSES LOGIN ----
    if (isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        try {
            $stmt = $pdo->prepare("SELECT k.*, r.nama_role FROM karyawan k JOIN roles r ON k.id_role = r.id_role WHERE k.username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                
                $_SESSION['id_karyawan'] = $user['id_karyawan'];
                $_SESSION['nama'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['nama_role'];

                $log_stmt = $pdo->prepare("INSERT INTO system_logs (id_karyawan, aktivitas, ip_address) VALUES (?, ?, ?)");
                $log_stmt->execute([$user['id_karyawan'], "Berhasil Login", $_SERVER['REMOTE_ADDR']]);

                if ($user['nama_role'] == 'Admin') header("Location: modules/admin/dashboard.php");
                else if ($user['nama_role'] == 'Manager') header("Location: modules/manager/dashboard.php");
                else header("Location: modules/karyawan/dashboard.php");
                exit;
            } else {
                $error = "Username atau password salah!";
            }
        } catch(PDOException $e) {
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Absensi - Login & Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0052D4 0%, #4364F7 50%, #6FB1FC 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
            padding: 2rem;
            backdrop-filter: blur(10px);
        }
        .nav-pills .nav-link {
            border-radius: 10px;
            color: #4364F7;
            font-weight: 600;
        }
        .nav-pills .nav-link.active {
            background-color: #4364F7;
            color: white;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px;
        }
        .btn-primary {
            background-color: #4364F7;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .brand-logo {
            width: 60px; height: 60px;
            background: #4364F7; color: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; font-weight: bold;
            margin: 0 auto 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="auth-card mx-auto">
        <div class="text-center mb-4">
            <div class="brand-logo">HR</div>
            <h4 class="fw-bold text-dark">Sistem Absensi</h4>
            <p class="text-muted">Masuk atau daftarkan akun Anda</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <ul class="nav nav-pills nav-justified mb-4" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-login-tab" data-bs-toggle="pill" data-bs-target="#pills-login" type="button" role="tab">Login</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-register-tab" data-bs-toggle="pill" data-bs-target="#pills-register" type="button" role="tab">Register</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-login" role="tabpanel">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>

            <div class="tab-pane fade" id="pills-register" role="tabpanel">
                <form action="" method="POST">
                    <div class="row g-2">
                        <div class="col-md-6 mb-2">
                            <label class="form-label text-muted small">NIK</label>
                            <input type="text" name="nik" class="form-control" placeholder="Contoh: 3515..." required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label text-muted small">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-muted small">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Buat username" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-muted small">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="contoh@gmail.com" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-muted small">No. Handphone</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="0812...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Buat password" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small">Daftar Sebagai</label>
                        <select name="id_role" class="form-select form-control" required>
                            <option value="3">Karyawan</option>
                            <!-- <option value="2">Manager</option>
                            <option value="1">Admin</option> -->
                        </select>
                    </div>
                    <button type="submit" name="register" class="btn btn-primary w-100">Daftar Akun</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>