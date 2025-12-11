<?php
require_once(__DIR__ . '/../../config/connection.php');

$qAbout = "SELECT * FROM abouts LIMIT 1";
$about = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
$dataAbout = mysqli_fetch_assoc($about);
?>

<!-- Bagian Tentang Kami -->
<section id="about" class="about section py-5 position-relative overflow-hidden">
    <!-- Background Shape (Sama seperti hero section) -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden z-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 800" preserveAspectRatio="none" class="shape-overlay">
            <path fill="#e3f2fd" d="M0,400L120,416C240,432,480,448,720,432C960,416,1200,368,1320,352L1440,336L1440,800L1320,800C1200,800,960,800,720,800C480,800,240,800,120,800L0,800Z"></path>
        </svg>
    </div>

    <div class="container position-relative z-1" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-5 align-items-start justify-content-between">
            <!-- Kolom Informasi -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="section-header mb-4">
                    <span class="text-primary fw-semibold small text-uppercase">Tentang Kami</span>
                    <h2 class="fw-bold mt-2">Profil SMK Negeri 1 Sanden</h2>
                    <div class="divider bg-primary my-3" style="width: 60px; height: 3px;"></div>
                </div>

                z

                <div class="about-description-card bg-white p-4 rounded-4 shadow-sm">
                    <h5 class="fw-semibold mb-3 text-primary">Deskripsi Sekolah</h5>
                    <p class="text-secondary lh-lg" style="text-align: justify;">
                        <?= nl2br(htmlspecialchars($dataAbout['school_description'])) ?>
                    </p>
                </div>
            </div>

            <!-- Kolom Gambar -->
            <div class="col-lg-5" data-aos="fade-up" data-aos-delay="300">
                <div class="image-wrapper position-relative">
                    <div class="main-image-container rounded-4 overflow-hidden shadow-lg">
                        <img src="../storages/about/<?= $dataAbout['school_banner'] ?>"
                            alt="Banner SMK Negeri 1 Sanden"
                            class="img-fluid w-100" style="height: 350px; object-fit: cover;">
                    </div>

                    <div class="logo-badge bg-white rounded-circle shadow-lg p-2"
                        style="width: 100px; height: 100px; position: absolute; top: -40px; right: -40px; border: 4px solid white;">
                        <img src="../storages/about/<?= $dataAbout['school_logo'] ?>"
                            alt="Logo SMK Negeri 1 Sanden"
                            class="img-fluid rounded-circle w-100 h-100" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .about {
        background: transparent;
        position: relative;
    }

    .shape-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
    }

    .position-relative.z-1 {
        position: relative;
        z-index: 1;
    }

    .position-absolute.z-0 {
        position: absolute;
        z-index: 0;
    }

    .icon-wrapper {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .school-info-card {
        border-left: 4px solid #0d6efd;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .school-info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .about-description-card {
        border-top: 3px solid #0d6efd;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .about-description-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .main-image-container {
        position: relative;
        transition: transform 0.3s ease;
    }

    .main-image-container:hover {
        transform: translateY(-5px);
    }

    .info-item {
        transition: transform 0.2s ease;
        padding: 0.75rem;
        border-radius: 8px;
    }

    .info-item:hover {
        transform: translateX(5px);
        background-color: #f8f9fa;
    }

    /* Logo badge animation */
    .logo-badge {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .logo-badge:hover {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2) !important;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .image-wrapper {
            margin-top: 40px !important;
        }

        .logo-badge {
            width: 80px !important;
            height: 80px !important;
            top: -30px !important;
            right: 15px !important;
        }
    }

    @media (max-width: 768px) {
        .image-wrapper {
            margin-top: 30px !important;
        }

        .logo-badge {
            width: 70px !important;
            height: 70px !important;
            top: -25px !important;
            right: 10px !important;
        }

        .about {
            padding: 2rem 0 !important;
        }
    }
</style>