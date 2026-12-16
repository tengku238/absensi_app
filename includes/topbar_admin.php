<div id="content">
    <div class="topbar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <button type="button" id="sidebarCollapse" class="btn btn-light shadow-sm me-3 d-md-none">
                <i class="fas fa-bars"></i>
            </button>
            <h4 class="mb-0 fw-bold text-dark"><?= $page_title ?? 'Dashboard Overview' ?></h4>
        </div>
        <div>
            <span class="badge bg-light text-dark border p-2 px-3 shadow-sm rounded-pill">
                <i class="fa fa-calendar-alt text-primary me-2"></i><?= date('l, d F Y') ?>
            </span>
        
            <span class="badge bg-white text-dark border p-2 px-3 shadow-sm rounded-pill">
                <i class="fa fa-clock text-success me-2"></i>
                <span id="realtime-clock"><?= date('H:i') ?></span>
            </span>

        </div>
    </div>
    
    <div class="container-fluid px-4 pb-4">