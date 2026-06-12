<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('dashboard') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-paw fa-2x"></i>
        </div>
        <div class="sidebar-brand-text mx-3">PetCare System</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?= (url_is('dashboard')) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading - Master Data -->
    <div class="sidebar-heading">
        Master Data
    </div>

    <!-- Nav Item - Customers -->
    <li class="nav-item <?= (url_is('customer*')) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('customer') ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Data Pelanggan</span>
        </a>
    </li>

    <!-- Nav Item - Pets -->
    <li class="nav-item <?= (url_is('pet*')) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('pet') ?>">
            <i class="fas fa-fw fa-paw"></i>
            <span>Data Hewan</span>
        </a>
    </li>

    <!-- Nav Item - Services -->
    <li class="nav-item <?= (url_is('service*')) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('service') ?>">
            <i class="fas fa-fw fa-cut"></i>
            <span>Data Layanan</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading - Transaksi -->
    <div class="sidebar-heading">
        Operasional
    </div>

    <!-- Nav Item - Transactions -->
    <li class="nav-item <?= (url_is('transaction*')) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('transaction') ?>">
            <i class="fas fa-fw fa-shopping-cart"></i>
            <span>Transaksi Baru</span>
        </a>
    </li>

    <li class="nav-item <?= (url_is('transaction/list*')) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('transaction/list') ?>">
            <i class="fas fa-fw fa-list"></i>
            <span>Daftar Transaksi</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading - Laporan -->
    <div class="sidebar-heading">
        Laporan
    </div>

    <!-- Nav Item - Reports Collapse -->
    <li class="nav-item <?= (url_is('report*')) ? 'active' : '' ?>">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReports" aria-expanded="true" aria-controls="collapseReports">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Laporan</span>
        </a>
        <div id="collapseReports" class="collapse <?= (url_is('report*')) ? 'show' : '' ?>" aria-labelledby="headingReports" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Pilih Laporan:</h6>
                <a class="collapse-item <?= (url_is('report/transactions')) ? 'active' : '' ?>" href="<?= site_url('report/transactions') ?>">
                    <i class="fas fa-receipt"></i> Laporan Transaksi
                </a>
                <a class="collapse-item <?= (url_is('report/customers')) ? 'active' : '' ?>" href="<?= site_url('report/customers') ?>">
                    <i class="fas fa-users"></i> Laporan Pelanggan
                </a>
                <a class="collapse-item <?= (url_is('report/revenue')) ? 'active' : '' ?>" href="<?= site_url('report/revenue') ?>">
                    <i class="fas fa-chart-bar"></i> Laporan Pendapatan
                </a>
                <div class="collapse-divider"></div>
                <a class="collapse-item <?= (url_is('report/print*')) ? 'active' : '' ?>" href="<?= site_url('report/print') ?>">
                    <i class="fas fa-print"></i> Cetak Laporan
                </a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Nav Item - Logout -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('logout') ?>" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->