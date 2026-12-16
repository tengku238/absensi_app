

<div id="sidebar">
    <div class="sidebar-brand text-uppercase">Manager Panel</div>
    <div class="p-4 text-center">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']) ?>&background=3498db&color=fff" 
             class="rounded-circle shadow-sm mb-3 border border-2 border-white" width="80">
        <h6 class="mb-0 fw-bold"><?= $_SESSION['nama'] ?></h6>
        <small class="text-muted text-uppercase" style="font-size: 11px; letter-spacing: 1px;">Department Head</small>
    </div>
    
    <nav class="nav flex-column mt-2">
        <?php 
        $current_page = basename($_SERVER['PHP_SELF']); 
        ?>
        <a href="dashboard.php" class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <i class="fa fa-th-large me-3"></i>Dashboard
        </a>
        <a href="approval_cuti.php" class="nav-link <?= ($current_page == 'approval_cuti.php') ? 'active' : '' ?>">
            <i class="fa fa-calendar-check me-3"></i>Approval Cuti
        </a>
        <a href="approval_lembur.php" class="nav-link <?= ($current_page == 'approval_lembur.php') ? 'active' : '' ?>">
            <i class="fa fa-business-time me-3"></i>Approval Lembur
        </a>
        <a href="monitoring.php" class="nav-link <?= ($current_page == 'monitoring.php') ? 'active' : '' ?>">
            <i class="fa fa-users-cog me-3"></i>Monitoring
        </a>
        
        <div class="px-4 mt-4">
            <hr class="text-muted opacity-25">
        </div>

        <a href="../../logout.php" class="nav-link text-danger mt-2">
            <i class="fa fa-sign-out-alt me-3"></i>Keluar Sistem
        </a>
    </nav>
</div>

<style>
    #sidebar { 
        width: 260px; 
        height: 100vh; 
        position: fixed; 
        background: #fff; 
        border-right: 1px solid #e0e0e0; 
        z-index: 100; 
    }
    .sidebar-brand { 
        padding: 25px; 
        background: #2c3e50; 
        color: #fff; 
        text-align: center; 
        font-weight: 700; 
        letter-spacing: 1px;
    }
    .nav-link { 
        color: #5a6a85; 
        padding: 15px 25px; 
        border-left: 4px solid transparent; 
        transition: 0.3s; 
        font-size: 0.95rem; 
        display: flex;
        align-items: center;
    }
    .nav-link i { width: 25px; }
    .nav-link:hover, .nav-link.active { 
        background: #f0f7ff; 
        color: #3498db; 
        border-left-color: #3498db; 
        font-weight: 600;
    }
</style>