<?php
include './partials/header.php';
include './partials/navbar.php';
?>
<main class="main">

    <?php
    include './pages/home.php';          // Halaman utama dengan hero section
    include './pages/about.php';         // Tentang sekolah
    include './pages/headmaster.php';    // Sambutan kepala sekolah
    include './pages/teacher.php';       // Guru dan staf
    include './pages/visi_missions.php';  // Visi dan Misi sekolah
    include './pages/majors.php';        // Jurusan yang tersedia
    include './pages/achievements.php';  // Prestasi sekolah
    include './pages/galleries.php';     // Galeri kegiatan
    include './pages/blog.php';          // Artikel sekolah
    ?>

    <!-- Features Cards Section - Komponen Unggulan Sekolah -->
    <section id="features-cards" class="features-cards section bg-light">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <span class="section-subtitle">Keunggulan Kami</span>
                <h2 class="fw-bold mt-2 mb-4 headmaster-name">Alasan memilih SMK Negeri 1 Sanden</h2>
            </div>

            <style>
                .headmaster-name {
                    color: #0d6efd;
                    /* biru Bootstrap */
                    font-weight: 700;
                    text-transform: uppercase;
                    /* opsional kalau mau huruf besar semua */
                    letter-spacing: 1px;
                    /* opsional untuk jarak antar huruf */
                }
            </style>

            <div class="row gy-4">
                <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="feature-box orange">
                        <i class="bi bi-award"></i>
                        <h4>Akreditasi A</h4>
                        <p>Sekolah dengan akreditasi A membuktikan kualitas pendidikan yang unggul</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="feature-box blue">
                        <i class="bi bi-patch-check"></i>
                        <h4>Fasilitas Lengkap</h4>
                        <p>Laboratorium praktik lengkap untuk mendukung pembelajaran berbasis kompetensi</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="feature-box green">
                        <i class="bi bi-sunrise"></i>
                        <h4>Link and Match</h4>
                        <p>Kerjasama dengan industri untuk memastikan lulusan siap kerja</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                    <div class="feature-box red">
                        <i class="bi bi-shield-check"></i>
                        <h4>Lulusan Berkualitas</h4>
                        <p>90% lulusan terserap di dunia kerja atau melanjutkan pendidikan</p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /Features Cards Section -->

    <?php
    include './pages/announcements.php';  // Pengumuman penting
    include './pages/testimonials.php';   // Testimoni alumni
    include './pages/contact.php';        // Kontak sekolah
    ?>

</main>

<?php
include './partials/footer.php';
include './partials/script.php';
?>