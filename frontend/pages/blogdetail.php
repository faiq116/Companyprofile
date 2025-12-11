<?php
require_once(__DIR__ . '/../../config/connection.php');

if (!isset($_GET['id'])) {
    die("ID artikel tidak ditemukan");
}

$id = intval($_GET['id']);

$qBlogs = "SELECT * FROM blogs WHERE id=$id LIMIT 1";
$blogs = mysqli_query($connect, $qBlogs); // Diperbaiki: $qBlogss menjadi $qBlogs

if (!$blogs || mysqli_num_rows($blogs) === 0) {
    die("Data artikel tidak ditemukan");
}

$artikel = mysqli_fetch_object($blogs);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Detail Artikel - SMK Negeri 1 Sanden</title>
    <meta name="description" content="Detail informasi artikel <?= ($artikel->title) ?> di SMK Negeri 1 Sanden">
    <meta name="keywords" content="smk, smk negeri 1 sanden, artikel, <?= ($artikel->title) ?>">

    <!-- Favicons -->
    <link href="../user.tamplate/assets/img/erasebg-transformed.png" rel="icon">
    <link href="../user.tamplate/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="../user.tamplate/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../user.tamplate/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../user.tamplate/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="../user.tamplate/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="../user.tamplate/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="../user.tamplate/assets/css/main.css" rel="stylesheet">

    <style>
        .side-by-side-layout {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            align-items: flex-start;
        }

        .image-container {
            flex: 1;
            min-width: 300px;
        }

        .content-container {
            flex: 2;
            min-width: 300px;
        }

        .artikel-image {
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .side-by-side-layout {
                flex-direction: column;
            }
        }
    </style>
</head>

<body class="artikel-details-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
    </header>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container">
                <h1><?= ($artikel->title) ?></h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="../index.php">Beranda</a></li>
                        <li><a href="../pages/blogdata.php">Artikel</a></li>
                        <li class="current"><?= ($artikel->title) ?></li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- artikel Details Section -->
        <section id="artikel-details" class="artikel-details section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12" data-aos="fade-up" data-aos-delay="200">
                        <div class="side-by-side-layout">
                            <div class="image-container">
                                <img src="../../storages/blog/<?= ($artikel->image) ?>"
                                    alt="<?= ($artikel->title) ?>"
                                    class="artikel-image">
                            </div>

                            <div class="content-container">
                                <div class="artikel-content">
                                    <h2 class="mb-4">Judul Artikel <?= ($artikel->title) ?></h2>
                                    <div class="description">
                                        <?= nl2br(($artikel->content)) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /artikel Details Section -->


        <footer id="footer" class="footer">
            <div class="container footer-top">
                <div class="row gy-4">
                    <!-- Informasi Sekolah -->
                    <div class="col-lg-5 col-md-12 footer-about">
                        <a href="index.php" class="logo d-flex align-items-center mb-3">
                            <img src="../../frontend/user.tamplate/assets/img/erasebg-transformed.png" alt="Logo SMK Negeri 1 Sanden" class="footer-logo me-2">
                            <span class="sitename">SMK Negeri 1 Sanden</span>
                        </a>
                        <div class="footer-contact pt-3">
                            <?php
                            require_once(__DIR__ . '/../../config/connection.php');

                            $qAbout = "SELECT * FROM abouts LIMIT 1";
                            $about = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
                            $dataAbout = mysqli_fetch_assoc($about);
                            ?>
                            <p><i class="bi bi-geo-alt me-2"></i><?= $dataAbout['alamat'] ?></p>
                            <p><i class="bi bi-telephone me-2"></i> (0274) 1234567</p>
                            <p><i class="bi bi-envelope me-2"></i> info@smkn1sanden.sch.id</p>
                            <p><i class="bi bi-clock me-2"></i> Senin-Jumat: 07:00 - 15:00 WIB</p>
                        </div>
                        <div class="social-links d-flex mt-4">
                            <?php
                            $qSocial_media = "SELECT * FROM social_media";
                            $social_media = mysqli_query($connect, $qSocial_media) or die(mysqli_error($connect));
                            while ($dataSocial_media = mysqli_fetch_assoc($social_media)) :
                            ?>
                                <a href="<?= ($dataSocial_media['link_url']) ?>" target="_blank" class="social-icon">
                                    <img src="../../storages/social_media/<?= ($dataSocial_media['icon']) ?>"
                                        alt="<?= ($dataSocial_media['name'] ?? 'Social Media') ?>"
                                        width="40" height="40">
                                </a>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <!-- Menu Cepat -->
                </div>
            </div>

            <div class="container copyright text-center mt-4 py-4">
                <p>© <span>Hak Cipta</span> <strong class="px-1">SMK Negeri 1 Sanden</strong> <span>2025q. Semua Hak Dilindungi.</span></p>
                <div class="credits">
                    Dikembangkan oleh <a href="https://www.instagram.com/adiwinata208/" target="_blank">Faiq nadhif adiwinata</a>
                </div>
            </div>
        </footer>

        <style>
            /* Warna Utama */
            :root {
                --primary-blue: #1a56a7;
                --secondary-blue: #2c7be5;
                --light-blue: #e6f0fd;
                --dark-blue: #0d3b7a;
                --text-light: #ffffff;
                --text-muted: rgba(255, 255, 255, 0.8);
            }

            /* Footer Base Styles */
            .footer {
                font-size: 0.95rem;
                padding-top: 3rem;
                background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
                color: var(--text-light);
                position: relative;
                overflow: hidden;
            }

            .footer::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path fill="rgba(255,255,255,0.03)" d="M0,0 L100,0 L100,100 L0,100 Z"></path></svg>');
                opacity: 0.1;
                pointer-events: none;
            }

            .sitename {
                font-weight: 700;
                font-size: 1.3rem;
                color: var(--text-light);
                text-shadow: 0 2px 4px rgba(255, 255, 255, 0.1);
            }

            /* Contact Info Styles */
            .footer-contact p {
                margin-bottom: 0.8rem;
                display: flex;
                align-items: center;
                color: var(--text-muted);
            }

            .footer-contact i {
                color: var(--text-light);
                font-size: 1.1rem;
                min-width: 25px;
            }

            /* Social Links Styles */
            .social-links {
                gap: 12px;
                margin-top: 1.5rem !important;
            }

            .social-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                transition: all 0.3s ease;
            }

            .social-icon:hover {
                background: var(--text-light);
                transform: translateY(-3px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            .social-icon img {
                width: 24px;
                height: 24px;
                object-fit: contain;
            }

            /* Menu Links Styles */
            .footer-links {
                padding: 0 15px;
            }

            .footer-links h4 {
                font-size: 1.2rem;
                margin-bottom: 1.2rem;
                padding-bottom: 0.6rem;
                position: relative;
                color: var(--text-light);
            }

            .footer-links h4::after {
                content: '';
                position: absolute;
                left: 0;
                bottom: 0;
                width: 50px;
                height: 3px;
                background: var(--text-light);
                border-radius: 3px;
            }

            .footer-links ul {
                list-style: none;
                padding: 0;
            }

            .footer-links li {
                margin-bottom: 0.8rem;
            }

            .footer-links a {
                color: var(--text-muted);
                text-decoration: none;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
            }

            .footer-links a:hover {
                color: var(--text-light);
                padding-left: 5px;
            }

            .footer-links .bi-chevron-right {
                font-size: 0.8rem;
                margin-right: 8px;
                color: var(--text-light);
            }

            /* Newsletter Styles */
            .footer-newsletter h4 {
                font-size: 1.2rem;
                margin-bottom: 1rem;
                color: var(--text-light);
            }

            .footer-newsletter p {
                color: var(--text-muted);
                margin-bottom: 1rem;
            }

            .footer-newsletter input {
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: var(--text-light);
            }

            .footer-newsletter input::placeholder {
                color: rgba(255, 255, 255, 0.6);
            }

            .footer-newsletter .btn {
                background: var(--secondary-blue);
                border: none;
                white-space: nowrap;
            }

            .footer-newsletter .btn:hover {
                background: var(--primary-blue);
            }

            /* Copyright Styles */
            .copyright {
                color: var(--text-muted);
                font-size: 0.9rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .copyright a {
                color: var(--text-light);
                font-weight: 500;
                text-decoration: none;
            }

            .copyright a:hover {
                text-decoration: underline;
            }

            /* Responsive Adjustments */
            @media (max-width: 992px) {
                .footer-about {
                    margin-bottom: 2rem;
                }
            }

            @media (max-width: 768px) {

                .footer-links,
                .footer-newsletter {
                    margin-top: 2rem;
                }

                .footer-links h4,
                .footer-newsletter h4 {
                    margin-top: 0;
                }
            }
        </style>


    </main>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="../user.tamplate/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../user.tamplate/assets/vendor/php-email-form/validate.js"></script>
    <script src="../user.tamplate/assets/vendor/aos/aos.js"></script>
    <script src="../user.tamplate/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="../user.tamplate/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="../user.tamplate/assets/vendor/purecounter/purecounter_vanilla.js"></script>

    <!-- Main JS File -->
    <script src="../user.tamplate/assets/js/main.js"></script>

</body>

</html>