<!-- Hero Section -->
<section id="hero" class="hero section">
    <div class="container-fluid px-4 px-lg-5 py-5">
        <div class="row align-items-center g-5">
            <!-- Kolom Teks -->
            <div class="col-lg-6 order-2 order-lg-1">
                <div class="hero-content text-start text-lg-start" data-aos="fade-up" data-aos-delay="200">
                    <h1 class="display-4 mb-4">
                        Selamat Datang di<br>
                        <span class="text-primary fw-bold">SMK Negeri 1 Sanden</span>
                    </h1>

                    <p class="lead mb-5 text-muted">
                        SMK Negeri 1 Sanden merupakan sekolah kejuruan unggulan di Bantul yang berkomitmen mencetak lulusan kompeten, berkarakter, dan siap bersaing di dunia kerja maupun melanjutkan pendidikan tinggi. Dengan fasilitas modern, guru profesional, dan kurikulum berbasis industri, kami siap membentuk generasi muda yang terampil dan berakhlak mulia.
                    </p>

                    <a href="https://youtu.be/_aCUKF_0wDg?feature=shared"
                        class="btn btn-primary btn-lg px-4 py-3 rounded-pill shadow d-inline-flex align-items-center justify-content-center gap-2 hero-btn">
                        <i class="bi bi-play-circle-fill fs-5"></i>
                        <span>Tonton Profil SMK N 1 Sanden</span>
                    </a>
                </div>
            </div>

            <!-- Kolom Gambar -->
            <div class="col-lg-6 order-1 order-lg-2">
                <div class="hero-image" data-aos="zoom-in" data-aos-delay="300">
                    <img src="./user.tamplate/assets/img/1.jpeg"
                        alt="Gedung SMK Negeri 1 Sanden"
                        class="img-fluid rounded-4 shadow-lg w-100"
                        style="max-height: 500px; object-fit: cover;">
                </div>
            </div>
        </div>

        <!-- Optional: Overlay Background Shape -->
        <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 800" preserveAspectRatio="none" class="shape-overlay">
                <path fill="#e3f2fd" d="M0,400L120,416C240,432,480,448,720,432C960,416,1200,368,1320,352L1440,336L1440,800L1320,800C1200,800,960,800,720,800C480,800,240,800,120,800L0,800Z"></path>
            </svg>
        </div>
    </div>
</section>
<style>
    .hero-btn {
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .hero-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    }

    #hero {
        padding-top: 10px;
        /* bisa 40px atau sesuai tinggi navbar */
    }
</style>