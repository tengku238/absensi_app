<?php
// 1. Pastikan session_start() sudah dipanggil di file utama (misal dashboard.php)
// Jika belum, uncomment baris di bawah ini:
// if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Menentukan sapaan berdasarkan waktu
$jam = date('H');
if ($jam >= 5 && $jam < 11) {
    $sapaan_waktu = "Selamat Pagi";
} elseif ($jam >= 11 && $jam < 15) {
    $sapaan_waktu = "Selamat Siang";
} elseif ($jam >= 15 && $jam < 18) {
    $sapaan_waktu = "Selamat Sore";
} else {
    $sapaan_waktu = "Selamat Malam";
}

/** * SOLUSI NAMA: 
 * Cek apakah session menggunakan 'nama_lengkap' atau 'nama'.
 * Berdasarkan error log Anda, sering terjadi 'Undefined array key'.
 */
$nama_display = "Karyawan";

if (isset($_SESSION['nama_lengkap']) && !empty($_SESSION['nama_lengkap'])) {
    $nama_display = $_SESSION['nama_lengkap'];

} elseif (isset($_SESSION['nama_lengkap']) && !empty($_SESSION['nama_lengkap'])) {
    $nama_display = $_SESSION['nama_lengkap'];
}

// Ambil kata pertama
$nama_depan = explode(' ', trim($nama_display))[0];
?>

<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-0">
            <?= $sapaan_waktu ?>, <?= htmlspecialchars($nama_depan) ?>! 👋
        </h3>
        <p class="text-muted mb-0">Selamat datang di portal presensi karyawan.</p>
    </div>
    
    <div class="text-end d-none d-sm-block">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-dark border p-2 px-3 shadow-sm rounded-pill">
                <i class="fa fa-calendar-alt text-primary me-2"></i>
                <?= date('d M Y') ?>
            </span>
            
            <span class="badge bg-white text-dark border p-2 px-3 shadow-sm rounded-pill">
                <i class="fa fa-clock text-success me-2"></i>
                <span id="realtime-clock"><?= date('H:i') ?></span>
            </span>
        </div>
    </div>
</div>

<script>
    setInterval(() => {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
        document.getElementById('realtime-clock').textContent = timeString.replace('.', ':');
    }, 1000);
</script>