<div class="content">
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
        <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
            <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
        </a>
        <a href="#" class="sidebar-toggler flex-shrink-0">
            <i class="fa fa-bars"></i>
        </a>

        <div class="navbar-nav align-items-center ms-auto">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img class="me-lg-2" src="../../admin.tamplate/img/SMK logo.png" alt="Profil" style="width: 40px; height: 40px;">
                    <span class="d-none d-lg-inline-flex"><?php echo $_SESSION['name'] ?? 'Administrator'; ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0 p-2">
                    <div class="dropdown-divider"></div>
                    <a href="../../actions/auth/logout.php" class="btn btn-outline-danger w-100">
                        <i class="fa fa-sign-out-alt me-2"></i>Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->