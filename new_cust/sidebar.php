<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- Sidebar -->
<nav id="sidebar" class="col-md-3 sidebar bg-dark text-light p-3 rounded-end shadow position-relative" style="min-height: 100vh;">
    <!-- Toggle Button -->
    <button id="toggleSidebar" class="btn btn-sm btn-primary position-absolute top-0 end-0 m-2 z-3">
        <i class="bi bi-chevron-left" id="toggleIcon"></i>
    </button>

    <!-- Back Link -->
    <h5 class="sidebar-title"><a href="../" class="text-decoration-none text-warning">&larr; BACK</a></h5>
    <h4 class="text-center my-4 fw-bold text-info sidebar-title">TIE RMA MONITORING</h4>

    <!-- Navigation -->
    <div class="nav flex-column">
        <!-- HOME -->
        <button class="btn btn-toggle text-start text-light w-100 px-3 mt-3" data-bs-toggle="collapse" data-bs-target="#rmaMenu" aria-expanded="false">
            <i class="bi bi-house me-2"></i> <span class="toggle-label">Home</span>
        </button>
        <div class="collapse ps-4" id="rmaMenu">
            <a href="index.php" class="nav-link text-light <?= ($current_page == 'index.php') ? 'active bg-primary text-white' : '' ?>">RMA INGENICO</a>
            <a href="pcba_card.php" class="nav-link text-light <?= ($current_page == 'pcba_card.php') ? 'active bg-primary text-white' : '' ?>">FRU PCBA CARD</a>
            <a href="common.php" class="nav-link text-light <?= ($current_page == 'common.php') ? 'active bg-primary text-white' : '' ?>">COMMON RMA</a>
            <div class="ms-3">
                <a href="dieb.php" class="nav-link text-light <?= ($current_page == 'dieb.php') ? 'active bg-primary text-white' : '' ?>">DIEBOLD</a>
                <a href="hone.php" class="nav-link text-light <?= ($current_page == 'hone.php') ? 'active bg-primary text-white' : '' ?>">HONEYWELL</a>
                <a href="fsg.php" class="nav-link text-light <?= ($current_page == 'fsg.php') ? 'active bg-primary text-white' : '' ?>">NCR FSG</a>
                <a href="rsg.php" class="nav-link text-light <?= ($current_page == 'rsg.php') ? 'active bg-primary text-white' : '' ?>">NCR RSG</a>
                <a href="tpt.php" class="nav-link text-light <?= ($current_page == 'tpt.php') ? 'active bg-primary text-white' : '' ?>">TGCS TERMINAL</a>
                <a href="tprint.php" class="nav-link text-light <?= ($current_page == 'tprint.php') ? 'active bg-primary text-white' : '' ?>">TGCS PRINTER</a>
                <a href="ttec.php" class="nav-link text-light <?= ($current_page == 'ttec.php') ? 'active bg-primary text-white' : '' ?>">TTEC POS</a>
            </div>
        </div>

        <!-- TRACEABILITY -->
        <button class="btn btn-toggle text-start text-light w-100 px-3 mt-3" data-bs-toggle="collapse" data-bs-target="#traceMenu" aria-expanded="false">
            <i class="bi bi-search me-2"></i> <span class="toggle-label">Traceability</span>
        </button>
        <div class="collapse ps-4" id="traceMenu">
            <a href="byrma.php" class="nav-link text-light <?= ($current_page == 'byrma.php') ? 'active bg-primary text-white' : '' ?>">BY RMA NO</a>
            <a href="byperiod.php" class="nav-link text-light <?= ($current_page == 'byperiod.php') ? 'active bg-primary text-white' : '' ?>">BASED ON PERIOD</a>
        </div>

        <!-- UPLOAD CUSTOMER -->
        <button class="btn btn-toggle text-start text-light w-100 px-3 mt-3" data-bs-toggle="collapse" data-bs-target="#uploadMenu" aria-expanded="false">
            <i class="bi bi-upload me-2"></i> <span class="toggle-label">Upload Customer</span>
        </button>
        <div class="collapse ps-4" id="uploadMenu">
            <a href="yomani1.php" class="nav-link text-light <?= ($current_page == 'yomani1.php') ? 'active bg-primary text-white' : '' ?>">RMA INGENICO</a>
            <a href="uploadccr.php" class="nav-link text-light <?= ($current_page == 'uploadccr.php') ? 'active bg-primary text-white' : '' ?>">FRU PCBA</a>
            <a href="rma_common.php" class="nav-link text-light <?= ($current_page == 'rma_common.php') ? 'active bg-primary text-white' : '' ?>">COMMON RMA</a>
        </div>

        <!-- REPORT -->
        <button class="btn btn-toggle text-start text-light w-100 px-3 mt-3" data-bs-toggle="collapse" data-bs-target="#reportMenu" aria-expanded="false">
            <i class="bi bi-bar-chart-line me-2"></i> <span class="toggle-label">Report</span>
        </button>
        <div class="collapse ps-4" id="reportMenu">
            <a href="yom_rpt1.php" class="nav-link text-light <?= ($current_page == 'yom_rpt1.php') ? 'active bg-primary text-white' : '' ?>">RMA INGENICO</a>
            <a href="rma_rpt2.php" class="nav-link text-light <?= ($current_page == 'rma_rpt2.php') ? 'active bg-primary text-white' : '' ?>">FRU PCBA</a>
            <a href="rma_rpt1.php" class="nav-link text-light <?= ($current_page == 'rma_rpt1.php') ? 'active bg-primary text-white' : '' ?>">COMMON RMA</a>
        </div>
    </div>

    <!-- Sidebar Collapse CSS -->
    <style>
        #sidebar {
            transition: all 0.3s ease;
            width: 250px;
        }

        #sidebar.collapsed {
            width: 60px;
        }

        #sidebar.collapsed .sidebar-title,
        #sidebar.collapsed .toggle-label,
        #sidebar.collapsed .nav-link {
            display: none !important;
        }

        #toggleSidebar {
            z-index: 1000;
        }
    </style>
</nav>

<!-- Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const toggleIcon = document.getElementById('toggleIcon');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            toggleIcon.classList.toggle('bi-chevron-left');
            toggleIcon.classList.toggle('bi-chevron-right');
        });
    });
</script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Optional Enhancements -->
<style>
    .btn-toggle {
        background: none;
        border: none;
        font-weight: 500;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .btn-toggle:hover {
        background-color: #0d6efd;
        color: #fff;
    }

    .nav-link:hover {
        background-color: #0d6efd;
        color: white !important;
        border-radius: 0.25rem;
    }

    .collapse .nav-link {
        padding-left: 1.5rem;
    }
</style>
