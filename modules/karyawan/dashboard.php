<?php
session_start();
require_once '../../config/database.php';
date_default_timezone_set('Asia/Jakarta');

// 1. Proteksi Halaman
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Karyawan') {
    header("Location: ../../index.php");
    exit;
}

$id_karyawan = $_SESSION['id_karyawan'];
$hari_ini = date('Y-m-d');
$waktu = date('H:i:s');
$pesan = '';
$notif_pengajuan = '';

// --- 2. LOGIKA NOTIFIKASI PERSETUJUAN (CUTI & LEMBUR) ---
// Notif Cuti
$q_cuti = $pdo->prepare("SELECT status_approval, tgl_mulai FROM cuti WHERE id_karyawan = ? AND status_approval != 'Pending' ORDER BY id_cuti DESC LIMIT 1");
$q_cuti->execute([$id_karyawan]);
$data_cuti = $q_cuti->fetch();
if ($data_cuti) {
    $status = $data_cuti['status_approval'];
    $bg = ($status == 'Disetujui' || $status == 'Approved') ? 'success' : 'danger';
    $notif_pengajuan .= "<div class='alert alert-$bg border-0 shadow-sm alert-dismissible fade show' role='alert'>
        <i class='fa fa-info-circle me-2'></i> Pengajuan <strong>Cuti</strong> ({$data_cuti['tgl_mulai']}) Anda <strong>$status</strong>.
        <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// Notif Lembur
$q_lembur = $pdo->prepare("SELECT status_approval, tgl_lembur FROM lembur WHERE id_karyawan = ? AND status_approval != 'Pending' ORDER BY id_lembur DESC LIMIT 1");
$q_lembur->execute([$id_karyawan]);
$data_lembur = $q_lembur->fetch();
if ($data_lembur) {
    $status_l = $data_lembur['status_approval'];
    $bg_l = ($status_l == 'Disetujui' || $status_l == 'Approved') ? 'success' : 'danger';
    $notif_pengajuan .= "<div class='alert alert-$bg_l border-0 shadow-sm alert-dismissible fade show' role='alert'>
        <i class='fa fa-clock me-2'></i> Pengajuan <strong>Lembur</strong> ({$data_lembur['tgl_lembur']}) Anda <strong>$status_l</strong>.
        <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// --- 3. LOGIKA PROSES ABSENSI ---
// Tangkap pesan sukses dari proses_izin.php
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success_izin') $pesan = "<div class='alert alert-success border-0 shadow-sm'>Pengajuan Izin/Sakit berhasil dikirim!</div>";
    if ($_GET['status'] == 'error') $pesan = "<div class='alert alert-danger border-0 shadow-sm'>Gagal memproses pengajuan.</div>";
}

// Absen Masuk (Webcam + Geo)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['absen_masuk'])) {
    $lokasi = $_POST['lokasi'] ?? 'Lokasi tidak terdeteksi';
    $foto_base64 = $_POST['foto_webcam'] ?? '';
    
    if (!empty($foto_base64)) {
        $folderPath = "../../assets/img/absen/";
        if (!is_dir($folderPath)) mkdir($folderPath, 0777, true);
        
        $image_parts = explode(";base64,", $foto_base64);
        $image_base64 = base64_decode($image_parts[1]);
        $nama_file_foto = "MASUK_" . $id_karyawan . "_" . time() . ".jpg";
        file_put_contents($folderPath . $nama_file_foto, $image_base64);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO absensi (id_karyawan, tanggal, jam_masuk, status, lokasi_masuk, foto_masuk) VALUES (?, ?, ?, 'Hadir', ?, ?)");
            $stmt->execute([$id_karyawan, $hari_ini, $waktu, $lokasi, $nama_file_foto]);
            $pesan = "<div class='alert alert-success border-0 shadow-sm'>Berhasil Absen Masuk pukul $waktu!</div>";
        } catch (PDOException $e) {
            $pesan = "<div class='alert alert-danger border-0 shadow-sm'>Gagal: " . $e->getMessage() . "</div>";
        }
    }
}

// Absen Keluar
if (isset($_POST['absen_keluar'])) {
    $stmt = $pdo->prepare("UPDATE absensi SET jam_keluar = ? WHERE id_karyawan = ? AND tanggal = ?");
    $stmt->execute([$waktu, $id_karyawan, $hari_ini]);
    $pesan = "<div class='alert alert-info border-0 shadow-sm'>Berhasil Absen Keluar pukul $waktu.</div>";
}

// Ambil data absen hari ini untuk tampilan UI
$q = $pdo->prepare("SELECT * FROM absensi WHERE id_karyawan = ? AND tanggal = ?");
$q->execute([$id_karyawan, $hari_ini]);
$absen = $q->fetch();

// --- 4. INCLUDE HEADER & SIDEBAR ---
$title = "Dashboard Karyawan";
include '../../includes/header_karyawan.php'; 
include '../../includes/sidebar_karyawan.php'; 
?>

<div class="main-content">
    <?php include '../../includes/topbar_karyawan.php'; ?>

    <div class="container-fluid mt-4">
        <?= $notif_pengajuan ?>
        <?= $pesan ?>

        <div class="card card-absen p-5 text-center bg-white shadow-sm border-0" style="border-radius: 20px;">
            <h6 class="text-uppercase text-muted small fw-bold mb-4">Presensi Hari Ini</h6> 
            
            <div class="row mb-5 justify-content-center">
                <div class="col-md-4 border-end">
                    <small class="text-muted d-block mb-1">JAM MASUK</small>
                    <h2 class="text-success fw-bold"><?= $absen['jam_masuk'] ?? '--:--' ?></h2>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">JAM KELUAR</small>
                    <h2 class="text-danger fw-bold"><?= $absen['jam_keluar'] ?? '--:--' ?></h2>
                </div>
            </div>
            </div>

            <div class="d-flex justify-content-center gap-3">
                <?php if (!$absen): ?>
                    <button type="button" class="btn btn-success btn-lg rounded-pill px-5 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAbsenCam" onclick="setupKamera()">
                        <i class="fa fa-camera me-2"></i>Absen Masuk
                    </button>
                    <button type="button" class="btn btn-outline-warning btn-lg rounded-pill px-5 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalIzin">
                        <i class="fa fa-envelope-open-text me-2"></i>Izin / Sakit
                    </button>

                <?php elseif ($absen['status'] != 'Hadir'): ?>
                    <div class="alert alert-warning rounded-pill px-5 fw-bold mb-0">Status: <?= $absen['status'] ?></div>

                <?php elseif (!$absen['jam_keluar']): ?>
                    <form method="POST">
                        <button type="submit" name="absen_keluar" class="btn btn-danger btn-lg rounded-pill px-5 fw-bold shadow-sm">
                            <i class="fa fa-sign-out-alt me-2"></i>Absen Keluar
                        </button>
                    </form>

                <?php else: ?>
                    <div class="badge bg-light text-success p-3 px-5 rounded-pill border fw-bold">Tugas Hari Ini Selesai <i class="fa fa-check-circle ms-1"></i></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAbsenCam" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ambil Foto Presensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="stopKamera()"></button>
            </div>
            <div class="modal-body text-center">
                <div id="webcam-container" style="border-radius: 15px; overflow: hidden; background: #000; border: 4px solid #f8f9fa;" class="mb-3">
                    <video id="webcam" width="100%" height="auto" autoplay playsinline style="transform: scaleX(-1);"></video>
                    <canvas id="canvas" style="display:none;"></canvas>
                </div>
                <div id="lokasi-teks" class="small text-primary fw-bold mb-3"><i class="fa fa-spinner fa-spin"></i> Mencari sinyal GPS...</div>
                
                <form method="POST" id="formAbsen">
                    <input type="hidden" name="absen_masuk" value="1">
                    <input type="hidden" name="foto_webcam" id="foto_webcam">
                    <input type="hidden" name="lokasi" id="lokasi_koordinat">
                    <button type="button" class="btn btn-success w-100 rounded-pill py-3 fw-bold" id="btnCapture" disabled onclick="ambilFoto()">ABSEN SEKARANG</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalIzin" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Form Izin/Sakit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_izin.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ALASAN</label>
                        <select name="status" class="form-select" required>
                            <option value="Sakit">Sakit (Melampirkan Surat Dokter)</option>
                            <option value="Izin">Izin (Keperluan Mendesak)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">KETERANGAN</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Jelaskan alasan Anda..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">UNGGAH BUKTI FOTO</label>
                        <input type="file" name="bukti_foto" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="submit_izin" class="btn btn-warning w-100 rounded-pill fw-bold py-2">KIRIM PENGAJUAN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let localStream;
function setupKamera() {
    const video = document.getElementById('webcam');
    const btn = document.getElementById('btnCapture');
    const teksLoc = document.getElementById('lokasi-teks');

    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => { localStream = stream; video.srcObject = stream; })
        .catch(err => alert("Gagal mengakses kamera."));

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            document.getElementById('lokasi_koordinat').value = pos.coords.latitude + "," + pos.coords.longitude;
            teksLoc.innerHTML = "<i class='fa fa-check-circle text-success'></i> Lokasi Terdeteksi";
            btn.disabled = false;
        }, err => {
            teksLoc.innerHTML = "<i class='fa fa-exclamation-triangle text-danger'></i> Aktifkan GPS Anda!";
        });
    }
}

function stopKamera() {
    if(localStream) {
        localStream.getTracks().forEach(track => track.stop());
    }
}

function ambilFoto() {
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    canvas.width = video.videoWidth; 
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    
    // Mirroring fix
    ctx.translate(canvas.width, 0); ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0);
    
    document.getElementById('foto_webcam').value = canvas.toDataURL('image/jpeg');
    stopKamera();
    document.getElementById('formAbsen').submit();
}
</script>

<?php include '../../includes/footer_karyawan.php'; // Opsional jika ada ?>