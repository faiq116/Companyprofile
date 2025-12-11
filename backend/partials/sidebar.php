<!-- Sidebar Start -->
<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <a href="index.html" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary"><i class="fa fa-school me-2"></i>Admin Panel</h3>
            <small>SMK Negeri 1 Sanden</small>
        </a>
        <div class="navbar-nav w-100">
            <a href="../../pages/dashboard/index.php" class="nav-item nav-link" id="dashboard-link"><i class="fa fa-home me-2"></i>Beranda</a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" id="info-sekolah-toggle"><i class="fa fa-info-circle me-2"></i>Info Sekolah</a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="../../pages/about/index.php" class="dropdown-item" id="about-link"><i class="fa fa-building me-2"></i>Tentang Sekolah</a>
                    <a href="../../pages/visi_missions/index.php" class="dropdown-item" id="visi-link"><i class="fa fa-bullseye me-2"></i>Visi & Misi</a>
                    <a href="../../pages/headmasters/index.php" class="dropdown-item" id="headmaster-link"><i class="fa fa-user-tie me-2"></i>Kepala Sekolah</a>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" id="profil-sekolah-toggle"><i class="fa fa-users me-2"></i>Profil Sekolah</a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="../../pages/teachers/index.php" class="dropdown-item" id="teachers-link"><i class="fa fa-chalkboard-teacher me-2"></i>Guru</a>
                    <a href="../../pages/majors/index.php" class="dropdown-item" id="majors-link"><i class="fa fa-graduation-cap me-2"></i>Jurusan</a>
                </div>
            </div>

            <a href="../../pages/achievements/index.php" class="nav-item nav-link" id="achievements-link"><i class="fa fa-trophy me-2"></i>Prestasi</a>
            <a href="../../pages/galleries/index.php" class="nav-item nav-link" id="galleries-link"><i class="fa fa-images me-2"></i>Galeri</a>
            <a href="../../pages/blog/index.php" class="nav-item nav-link" id="blog-link"><i class="fa fa-newspaper me-2"></i>Berita</a>
            <a href="../../pages/announcements/index.php" class="nav-item nav-link" id="announcements-link"><i class="fa fa-bullhorn me-2"></i>Pengumuman</a>
            <a href="../../pages/testimonials/index.php" class="nav-item nav-link" id="testimonials-link"><i class="fa fa-comment me-2"></i>Testimoni</a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" id="kontak-toggle"><i class="fa fa-address-book me-2"></i>Kontak</a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="../../pages/contacts/index.php" class="dropdown-item" id="contacts-link"><i class="fa fa-map-marker-alt me-2"></i>Info Kontak</a>
                    <a href="../../pages/social_media/index.php" class="dropdown-item" id="social-link"><i class="fa fa-share-alt me-2"></i>Media Sosial</a>
                    <a href="../../pages/message/index.php" class="dropdown-item" id="message-link"><i class="fa fa-envelope me-2"></i>Pesan Masuk</a>
                </div>
            </div>
        </div>
    </nav>
</div>
<!-- Sidebar End -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi untuk mengatur item aktif
        function setActiveItem() {
            // Hapus semua class active terlebih dahulu
            document.querySelectorAll('.nav-link, .dropdown-item').forEach(item => {
                item.classList.remove('active');
            });

            // Dapatkan path URL saat ini
            const currentPath = window.location.pathname;

            // Cari link yang sesuai dengan path saat ini
            const links = document.querySelectorAll('.nav-link, .dropdown-item');
            let foundActive = false;

            links.forEach(link => {
                if (link.href && currentPath.includes(link.getAttribute('href'))) {
                    link.classList.add('active');
                    foundActive = true;

                    // Jika ini adalah dropdown item, aktifkan juga dropdown toggle-nya
                    if (link.classList.contains('dropdown-item')) {
                        const dropdownId = link.id.replace('-link', '-toggle');
                        const dropdownToggle = document.getElementById(dropdownId);
                        if (dropdownToggle) {
                            dropdownToggle.classList.add('active');
                        }
                    }
                }
            });

            // Jika tidak ditemukan yang cocok, aktifkan dashboard sebagai default
            if (!foundActive && currentPath.includes('/dashboard/')) {
                document.getElementById('dashboard-link').classList.add('active');
            }
        }

        // Panggil fungsi saat halaman dimuat
        setActiveItem();

        // Tambahkan event listener untuk semua link di sidebar
        document.querySelectorAll('.nav-link, .dropdown-item').forEach(link => {
            link.addEventListener('click', function() {
                // Simpan item yang aktif di localStorage
                localStorage.setItem('activeSidebarItem', this.id);
            });
        });

        // Cek localStorage untuk item yang aktif
        const activeItemId = localStorage.getItem('activeSidebarItem');
        if (activeItemId) {
            const activeItem = document.getElementById(activeItemId);
            if (activeItem) {
                // Hapus semua active class terlebih dahulu
                document.querySelectorAll('.nav-link, .dropdown-item').forEach(item => {
                    item.classList.remove('active');
                });

                // Tambahkan active class ke item yang disimpan
                activeItem.classList.add('active');

                // Jika ini adalah dropdown item, aktifkan juga dropdown toggle-nya
                if (activeItem.classList.contains('dropdown-item')) {
                    const dropdownId = activeItem.id.replace('-link', '-toggle');
                    const dropdownToggle = document.getElementById(dropdownId);
                    if (dropdownToggle) {
                        dropdownToggle.classList.add('active');
                    }
                }
            }
        }
    });
</script>

<style>
    .nav-link.active,
    .dropdown-item.active {
        color: #0d6efd !important;
        background-color: rgba(13, 110, 253, 0.1);
        border-radius: 4px;
    }

    .nav-link.active i,
    .dropdown-item.active i {
        color: #0d6efd !important;
    }
</style>