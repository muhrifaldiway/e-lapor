    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-book-reader"></i>
            </div>
            <div class="sidebar-brand-text mx-8">Ditlantas</div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            Admin
        </div>

        <!-- Nav Item - Charts -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin2/berita'); ?>">
                <i class="fas fa-fw fa-user"></i>
                <span class="m-0 font-weight-bold">Berita</span></a>
        </li>

        <!-- Nav Item - Charts -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin2/Laporan'); ?>">
                <i class="fas fa-fw fa-user"></i>
                <span class="m-0 font-weight-bold">Laporan Kendaraan</span></a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin2/Pejabat'); ?>">
                <i class="fas fa-fw fa-user"></i>
                <span class="m-0 font-weight-bold">Pejabat</span></a>
        </li>


        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">


        <!-- Nav Item - Charts -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('auth/logout'); ?>">
                <i class="fas fa-fw fa-user"></i>
                <span class="m-0 font-weight-bold">Logout</span></a>
        </li>


        <!-- Sidebar Toggler (Sidebar) -->
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

    </ul>
    <!-- End of Sidebar -->
