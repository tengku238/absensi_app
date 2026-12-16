<nav id="sidebar">
    <div class="sidebar-header">
        <h4 class="fw-bold mb-0 text-white">HRIS Admin</h4>
    </div>
    
    <div class="p-3 text-center border-bottom border-secondary">
        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold mb-2" style="width: 60px; height: 60px; font-size: 24px;">
            <?= strtoupper(substr($_SESSION['nama'], 0, 2)) ?>
        </div>
        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($_SESSION['nama']) ?></h6>
        <small class="text-light opacity-75">Administrator</small>
    </div>

    <ul class="list-unstyled components">
        <li class="<?= ($page == 'dashboard') ? 'active' : '' ?>">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        </li>
        
        <li>
            <a href="#karyawanSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-users"></i> Data Karyawan
            </a>
            <ul class="collapse list-unstyled" id="karyawanSubmenu">
                <li><a href="data_karyawan.php" class="ps-5">Daftar Karyawan</a></li>
                <li><a href="form_input_karyawan.php" class="ps-5">Tambah Karyawan</a></li>
            </ul>
        </li>

        <li>
            <a href="#absensiSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-clipboard-check"></i> Kelola Presensi
            </a>
            <ul class="collapse list-unstyled" id="absensiSubmenu">
                <li><a href="rekap_absensi.php" class="ps-5">Rekap Kehadiran</a></li>
                <li><a href="kelola_cuti.php" class="ps-5">Persetujuan Cuti</a></li>
                <li><a href="kelola_lembur.php" class="ps-5">Persetujuan Lembur</a></li>
            </ul>
        </li>

        <li>
            <a href="#laporanSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-file-alt"></i> Laporan Rekap
            </a>
            <ul class="collapse list-unstyled" id="laporanSubmenu">
                <li><a href="rekap_cuti.php" class="ps-5">Laporan Cuti</a></li>
                <li><a href="rekap_lembur.php" class="ps-5">Laporan Lembur</a></li>
            </ul>
        </li>
        
        <li class="mt-4 border-top border-secondary pt-3">
            <a href="../../logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Keluar Sistem</a>
        </li>
    </ul>
</nav>