<?php
// Mendapatkan nama file saat ini untuk menentukan menu yang aktif secara dinamis
$current_page = basename($_SERVER['PHP_SELF']);

// Fallback jika session nama_lengkap tidak sengaja kosong agar tidak error
$display_name = $_SESSION['nama_lengkap'] ?? 'Karyawan';
$display_id = $_SESSION['id_karyawan'] ?? '-';
?>

<style>
    /* Sidebar Styling */
    .sidebar { 
        width: 260px; 
        height: 100vh; 
        position: fixed; 
        background: #fff; 
        border-right: 1px solid #eee; 
        z-index: 1000; 
        transition: all 0.3s;
    }
    
    .sidebar-brand { 
        background: #20c997; 
        color: white; 
        padding: 25px 20px; 
        text-align: center; 
        font-weight: 700; 
        font-size: 1.1rem; 
        letter-spacing: 1px; 
    }
    
    .nav-link { 
        border-radius: 12px; 
        transition: all 0.3s; 
        font-weight: 500; 
        font-size: 0.95rem; 
        border-left: 4px solid transparent;
        display: flex;
        align-items: center;
        color: #444; /* Warna teks default */
    }
    
    .nav-link i { 
        width: 25px; 
        font-size: 1.1rem; 
    }
    
    .nav-link:hover { 
        background: #f8f9fa; 
        color: #20c997 !important; 
        transform: translateX(5px); 
    }
    
    .nav-link.active { 
        background: #e9fbf6 !important; 
        color: #20c997 !important; 
        border-left-color: #20c997; 
        font-weight: 600; 
    }

    /* Responsivitas: Sidebar sembunyi di layar kecil (opsional, tergantung main layout Anda) */
    @media (max-width: 768px) {
        .sidebar { margin-left: -260px; }
        /* Tambahkan logic toggle class jika Anda menggunakan JS nantinya */
    }
</style>

<div class="sidebar shadow-sm">
    <div class="sidebar-brand text-uppercase text-white">
        <i class="fa fa-user-tie me-2"></i>Portal Karyawan
    </div> 
    
    <div class="text-center my-4 px-3">
        <div class="position-relative d-inline-block">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($display_name) ?>&background=20c997&color=fff" 
                 class="rounded-circle mb-2 border border-3 border-light shadow-sm" width="85" alt="Avatar">
            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-2 border-white rounded-circle" title="Status: Online"></span>
        </div>
        <h6 class="fw-bold mb-0 mt-2 text-dark"><?= htmlspecialchars($display_name) ?></h6>
        <small class="text-muted text-uppercase" style="font-size: 10px; letter-spacing: 1px;">ID: <?= htmlspecialchars($display_id) ?></small>
    </div>

    <div class="nav flex-column px-3 mt-4">
        <a href="dashboard.php" class="nav-link py-3 mb-1 <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <i class="fa fa-home me-3"></i>Dashboard
        </a>
        
        <a href="pengajuan_cuti.php" class="nav-link py-3 mb-1 <?= ($current_page == 'pengajuan_cuti.php') ? 'active' : '' ?>">
            <i class="fa fa-calendar-alt me-3"></i>Pengajuan Cuti
        </a>
        
        <a href="pengajuan_lembur.php" class="nav-link py-3 mb-1 <?= ($current_page == 'pengajuan_lembur.php') ? 'active' : '' ?>">
            <i class="fa fa-clock me-3"></i>Pengajuan Lembur
        </a>
        
        <a href="edit_akun.php" class="nav-link py-3 mb-1 <?= ($current_page == 'edit_akun.php') ? 'active' : '' ?>">
            <i class="fa fa-user-cog me-3"></i>Pengaturan Akun
        </a>

        <div class="border-top my-4 opacity-25"></div>

        <a href="../../logout.php" class="nav-link py-3 text-danger border-0" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="fa fa-sign-out-alt me-3"></i>Keluar
        </a>
    </div>
</div>