<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Karyawan') {
    header("Location: ../../index.php"); exit;
}

$id_karyawan = $_SESSION['id_karyawan'];
$pesan = '';

if (isset($_POST['update_profil'])) {
    $nama = htmlspecialchars($_POST['nama_lengkap']);
    $email = htmlspecialchars($_POST['email']);
    $username = htmlspecialchars($_POST['username']);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    $password = $_POST['password'];

    try {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE karyawan SET nama_lengkap = ?, email = ?, username = ?, no_hp = ?, password = ? WHERE id_karyawan = ?";
            $params = [$nama, $email, $username, $no_hp, $hash, $id_karyawan];
        } else {
            $sql = "UPDATE karyawan SET nama_lengkap = ?, email = ?, username = ?, no_hp = ? WHERE id_karyawan = ?";
            $params = [$nama, $email, $username, $no_hp, $id_karyawan];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        // Update session agar nama di topbar langsung berubah
        $_SESSION['nama_lengkap'] = $nama;
        
        $pesan = "<div class='alert alert-success border-0 shadow-sm'>Profil berhasil diperbarui!</div>";
    } catch (PDOException $e) {
        $pesan = "<div class='alert alert-danger'>Gagal: Username/Email mungkin sudah terdaftar.</div>";
    }
}

$stmt = $pdo->prepare("SELECT * FROM karyawan WHERE id_karyawan = ?");
$stmt->execute([$id_karyawan]);
$user = $stmt->fetch();

$title = "Pengaturan Akun";
include '../../includes/header_karyawan.php';
include '../../includes/sidebar_karyawan.php';
?>

<div class="main-content">
    <?php include '../../includes/topbar_karyawan.php'; ?>
    
    <div class="row">
        <div class="col-lg-8">
            <?= $pesan ?>
            <div class="card card-custom p-4 p-md-5">
                <div class="d-flex align-items-center mb-4">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama_lengkap']) ?>&background=20c997&color=fff" class="rounded-circle shadow-sm" width="80">
                    <div class="ms-3">
                        <h5 class="fw-bold mb-0"><?= htmlspecialchars($user['nama_lengkap']) ?></h5>
                        <small class="text-muted"><?= $user['nik'] ?> • Karyawan</small>
                    </div>
                </div>
                
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($user['no_hp']) ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Ganti Password (Kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                        </div>
                    </div>
                    <button type="submit" name="update_profil" class="btn btn-success rounded-pill px-5 fw-bold mt-4">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer_karyawan.php'; ?>