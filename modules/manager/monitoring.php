<?php
session_start();
require_once '../../config/database.php';
date_default_timezone_set('Asia/Jakarta');

// 1. Proteksi Halaman
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Manager') {
    header("Location: ../../index.php");
    exit;
}

$hari_ini = date('Y-m-d');
$data_monitoring = [];

try {
    // Menambahkan filter agar k.id_role hanya mengambil role 'Karyawan'
    // Asumsi: id_role 1 = Admin, id_role 2 = Manager, id_role 3 = Karyawan
    // Atau lebih aman filter berdasarkan nama_role jika id tidak pasti
    $sql = "SELECT k.nik, k.nama_lengkap, r.nama_role, 
                   a.jam_masuk, a.jam_keluar, a.status, a.keterangan, 
                   a.bukti_foto, a.foto_masuk, a.lokasi_masuk
            FROM karyawan k 
            JOIN roles r ON k.id_role = r.id_role
            LEFT JOIN absensi a ON k.id_karyawan = a.id_karyawan AND a.tanggal = ?
            WHERE r.nama_role = 'Karyawan' 
            ORDER BY k.nama_lengkap ASC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hari_ini]);
    $data_monitoring = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_msg = "Terjadi kesalahan sistem: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Kehadiran - Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --manager-dark: #2c3e50; --manager-blue: #3498db; }
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        #content { margin-left: var(--sidebar-width); min-height: 100vh; padding: 0; }
        .header-nav { background: #fff; padding: 20px 30px; border-bottom: 1px solid #e0e0e0; position: sticky; top: 0; z-index: 99; }
        .card-monitoring { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .badge-role { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; }
    </style>
</head>
<body>

<?php include '../../includes/sidebar_manager.php'; ?>

<div id="content">
    <div class="header-nav d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-bold">Monitoring Kehadiran</h4>
            <p class="text-muted small mb-0">Pantau aktivitas tim secara real-time</p>
        </div>
        <span class="badge bg-white text-dark border py-2 px-3 shadow-sm">
            <i class="fa fa-calendar-day me-2 text-primary"></i><?= date('l, d F Y') ?>
        </span>
    </div>

    <div class="container-fluid p-4">
        <div class="card card-monitoring">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="fa fa-table me-2 text-success"></i>Daftar Kehadiran Hari Ini</h6>
                <button onclick="window.location.reload()" class="btn btn-sm btn-outline-secondary rounded-pill">
                    <i class="fa fa-sync-alt me-1"></i> Refresh
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3">No</th>
                                <th class="text-start">Karyawan</th>
                                <th>Jabatan</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
    <?php $no=1; foreach($data_monitoring as $row): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td class="text-start">
            <div class="fw-bold"><?= $row['nama_lengkap'] ?></div>
            <div class="small text-muted"><?= $row['nik'] ?></div>
        </td>
        <td>
            <?php 
            $role_class = 'bg-secondary';
            if ($row['nama_role'] == 'Manager') $role_class = 'bg-primary';
            if ($row['nama_role'] == 'Admin') $role_class = 'bg-dark';
            ?>
            <span class="badge <?= $role_class ?> badge-role rounded-pill">
                <?= $row['nama_role'] ?>
            </span>
        </td>
        <td>
            <span class="badge bg-light text-dark border fw-normal">
                <?= ($row['status'] == 'Hadir' && $row['jam_masuk']) ? date('H:i', strtotime($row['jam_masuk'])) : '--:--' ?>
            </span>
        </td>
        <td>
            <span class="badge bg-light text-danger border fw-normal">
                <?= ($row['status'] == 'Hadir' && $row['jam_keluar']) ? date('H:i', strtotime($row['jam_keluar'])) : '--:--' ?>
            </span>
        </td>
        <td>
            <?php 
            if(empty($row['status'])) {
                echo '<span class="badge bg-secondary opacity-50">Belum Absen</span>';
            } else {
                $status = $row['status'];
                $class = 'bg-success'; // Default Hadir
                if($status == 'Izin') $class = 'bg-info';
                if($status == 'Sakit') $class = 'bg-warning text-dark';
                if($status == 'Alpa') $class = 'bg-danger';
                
                echo '<span class="badge '.$class.'">'.$status.'</span>';
            }
            ?>
        </td>
        <td>
            <?php if($row['status'] == 'Hadir'): ?>
                <button class="btn btn-sm btn-outline-primary rounded-pill btn-detail" 
                        data-bs-toggle="modal" data-bs-target="#modalDetail"
                        data-nama="<?= $row['nama_lengkap'] ?>"
                        data-status="Hadir"
                        data-ket="Lokasi: <?= $row['lokasi_masuk'] ?: 'Tidak ada data lokasi' ?>"
                        data-foto="<?= $row['foto_masuk'] ?>"
                        data-folder="absen">
                    <i class="fa fa-camera me-1"></i> Foto
                </button>
            <?php elseif(in_array($row['status'], ['Izin', 'Sakit'])): ?>
                <button class="btn btn-sm btn-primary rounded-pill btn-detail" 
                        data-bs-toggle="modal" data-bs-target="#modalDetail"
                        data-nama="<?= $row['nama_lengkap'] ?>"
                        data-status="<?= $row['status'] ?>"
                        data-ket="<?= $row['keterangan'] ?: 'Tidak ada keterangan tambahan' ?>"
                        data-foto="<?= $row['bukti_foto'] ?>"
                        data-folder="bukti">
                    <i class="fa fa-eye me-1"></i> Bukti
                </button>
            <?php else: ?>
                <span class="text-muted small">-</span>
            <?php endif; ?>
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

<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold"><i class="fa fa-image me-2 text-primary"></i>Detail Lampiran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <h5 id="md-nama" class="fw-bold mb-1"></h5>
                <div id="md-status-badge" class="mb-3"></div>
                <div class="bg-light p-3 rounded mb-3 text-start border-start border-4 border-primary">
                    <label class="fw-bold small text-muted text-uppercase mb-1">Info / Keterangan:</label>
                    <p id="md-keterangan" class="mb-0 text-dark"></p>
                </div>
                <div id="container-foto" class="bg-dark rounded p-2 d-flex align-items-center justify-content-center" style="min-height: 250px;">
                    <img src="" id="md-foto" class="img-fluid rounded shadow" style="max-height: 400px; display:none;" alt="Lampiran">
                    <div id="no-foto" class="text-white py-5">
                        <i class="fa fa-image-slash fa-3x mb-2 opacity-50"></i>
                        <p class="small mb-0">Gambar tidak ditemukan.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary w-100 rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const detailButtons = document.querySelectorAll('.btn-detail');
    detailButtons.forEach(button => {
        button.addEventListener('click', function() {
            const nama = this.getAttribute('data-nama');
            const status = this.getAttribute('data-status');
            const keterangan = this.getAttribute('data-ket');
            const foto = this.getAttribute('data-foto');
            const folder = this.getAttribute('data-folder');

            document.getElementById('md-nama').innerText = nama;
            document.getElementById('md-keterangan').innerText = keterangan;
            
            const imgElement = document.getElementById('md-foto');
            const noFotoText = document.getElementById('no-foto');

            if (foto && foto.trim() !== '') {
                // Perhatikan path ini, pastikan sesuai dengan struktur folder Anda
                const path = (folder === 'absen') ? '../../assets/img/absen/' : '../../assets/img/bukti_sakit/';
                imgElement.src = path + foto;
                imgElement.style.display = 'block';
                noFotoText.style.display = 'none';
            } else {
                imgElement.src = '';
                imgElement.style.display = 'none';
                noFotoText.style.display = 'block';
            }

            // Warna badge di modal
            const badgeContainer = document.getElementById('md-status-badge');
            let color = 'bg-success';
            if(status === 'Izin') color = 'bg-info';
            if(status === 'Sakit') color = 'bg-warning text-dark';
            badgeContainer.innerHTML = `<span class="badge ${color} px-4 py-2 rounded-pill shadow-sm">${status}</span>`;
        });
    });
});
</script>
   <?php include '../../includes/footer_manager.php'; ?>