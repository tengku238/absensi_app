<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Karyawan') {
    header("Location: ../../index.php"); exit;
}

$id_karyawan = $_SESSION['id_karyawan'];
$pesan = '';

if (isset($_POST['ajukan_cuti'])) {
    $mulai = $_POST['tgl_mulai'];
    $selesai = $_POST['tgl_selesai'];
    $alasan = htmlspecialchars($_POST['alasan']);
    
    $tgl1 = new DateTime($mulai);
    $tgl2 = new DateTime($selesai);
    $lama_cuti = $tgl1->diff($tgl2)->days + 1;

    try {
        $stmt = $pdo->prepare("INSERT INTO cuti (id_karyawan, tgl_mulai, tgl_selesai, lama_cuti, alasan, status_approval) VALUES (?, ?, ?, ?, ?, 'Pending')");
        $stmt->execute([$id_karyawan, $mulai, $selesai, $lama_cuti, $alasan]);
        $pesan = "<div class='alert alert-success border-0 shadow-sm'><i class='fa fa-check me-2'></i>Pengajuan berhasil dikirim!</div>";
    } catch (PDOException $e) {
        $pesan = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

$query = $pdo->prepare("SELECT * FROM cuti WHERE id_karyawan = ? ORDER BY id_cuti DESC");
$query->execute([$id_karyawan]);
$riwayat = $query->fetchAll();

$title = "Pengajuan Cuti";
include '../../includes/header_karyawan.php';
include '../../includes/sidebar_karyawan.php';
?>

<div class="main-content">
    <?php include '../../includes/topbar_karyawan.php'; ?>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card card-custom p-4">
                <h6 class="fw-bold mb-3"><i class="fa fa-edit text-success me-2"></i>Form Pengajuan Cuti</h6>
                <?= $pesan ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Alasan</label>
                        <textarea name="alasan" class="form-control" rows="3" placeholder="Contoh: Acara keluarga" required></textarea>
                    </div>
                    <button type="submit" name="ajukan_cuti" class="btn btn-success w-100 rounded-pill fw-bold">Kirim Pengajuan</button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-custom">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Periode</th>
                                    <th class="text-center">Durasi</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $r): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold small"><?= date('d/m/Y', strtotime($r['tgl_mulai'])) ?></div>
                                        <small class="text-muted">s/d <?= date('d/m/Y', strtotime($r['tgl_selesai'])) ?></small>
                                    </td>
                                    <td class="text-center"><span class="badge bg-light text-dark border"><?= $r['lama_cuti'] ?> Hari</span></td>
                                    <td class="text-center">
                                        <?php 
                                            $cls = ['Pending' => 'bg-warning text-dark', 'Approved' => 'bg-success text-white', 'Rejected' => 'bg-danger text-white'];
                                            echo "<span class='status-badge {$cls[$r['status_approval']]}'>{$r['status_approval']}</span>";
                                        ?>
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
</div>

<?php include '../../includes/footer_karyawan.php'; ?>