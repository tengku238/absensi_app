<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php"); exit;
}

// Ambil data karyawan berdasarkan ID
if (!isset($_GET['id'])) { header("Location: data_karyawan.php"); exit; }
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM karyawan WHERE id_karyawan = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) { header("Location: data_karyawan.php"); exit; }

// Proses Form Update
$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = $_POST['nik'];
    $nama_lengkap = $_POST['nama_lengkap']; // Perbaikan: Sesuaikan dengan nama kolom di DB
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['id_role'];
    $no_hp = $_POST['no_hp'] ?? ''; // Tambahan: Agar data no_hp tidak hilang saat edit

    try {
        if (!empty($_POST['password'])) {
            // Jika ganti password
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE karyawan SET nik=?, nama_lengkap=?, username=?, email=?, password=?, id_role=?, no_hp=? WHERE id_karyawan=?";
            $params = [$nik, $nama_lengkap, $username, $email, $pass, $role, $no_hp, $id];
        } else {
            // Jika password tidak diubah
            $sql = "UPDATE karyawan SET nik=?, nama_lengkap=?, username=?, email=?, id_role=?, no_hp=? WHERE id_karyawan=?";
            $params = [$nik, $nama_lengkap, $username, $email, $role, $no_hp, $id];
        }

        $update = $pdo->prepare($sql);
        $update->execute($params);
        header("Location: data_karyawan.php?status=sukses_edit");
        exit;
    } catch (PDOException $e) {
        $pesan = "<div class='alert alert-danger'>Gagal update: " . $e->getMessage() . "</div>";
    }
}

$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="fa fa-user-edit me-2"></i> Edit Data Karyawan</h5>
                    </div>
                    <div class="card-body p-4">
                        <?= $pesan ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">NIK</label>
                                <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars($data['nik'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($data['nama_lengkap'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">No. HP</label>
                                <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($data['no_hp'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required placeholder="contoh@gmail.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($data['username'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Password Baru</label>
                                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">
                                <small class="text-muted italic">*Hanya isi jika ingin mengganti password</small>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Jabatan / Role</label>
                                <select name="id_role" class="form-select" required>
                                    <?php foreach($roles as $r): ?>
                                        <option value="<?= $r['id_role'] ?>" <?= ($r['id_role'] == ($data['id_role'] ?? '')) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($r['nama_role'] ?? 'Role Tidak Diketahui') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="data_karyawan.php" class="btn btn-secondary px-4">Batal</a>
                                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>