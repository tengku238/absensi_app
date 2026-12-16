
<div class="main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Dashboard Manager</h3>
            <div class="d-flex align-items-center gap-3">
        <span class="badge bg-white text-dark border py-2 px-3 shadow-sm">
            <i class="fa fa-calendar-day me-2 text-primary"></i><?= date('l, d F Y') ?>
        </span>
    </div>
    
</div>


        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center">
            <i class="fa fa-info-circle me-3 fa-lg"></i>
            <div>
                Selamat datang, <strong><?= $_SESSION['nama'] ?></strong>. Anda memiliki total <strong><?= $pending_cuti + $pending_lembur ?></strong> tugas menunggu.
            </div>
        </div>

<div class="header-nav d-flex justify-content-between align-items-center">

    
</div>