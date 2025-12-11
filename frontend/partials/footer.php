<footer id="footer" class="footer">
    <div class="container footer-top">
        <div class="row gy-4">
            <!-- Informasi Sekolah -->
            <div class="col-lg-4 col-md-12 footer-about">
                <a href="index.php" class="logo d-flex align-items-center mb-3">
                    <img src="../frontend/user.tamplate/assets/img/erasebg-transformed.png" alt="Logo SMK Negeri 1 Sanden" class="footer-logo me-2">
                    <span class="sitename text-light">SMK Negeri 1 Sanden</span>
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
                            <img src="../storages/social_media/<?= ($dataSocial_media['icon']) ?>"
                                alt="<?= ($dataSocial_media['name'] ?? 'Social Media') ?>"
                                width="40" height="40">
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Menu Cepat -->
            <div class="col-lg-2 col-md-4 footer-links">
                <h4>Menu Cepat</h4>
                <ul>
                    <li><a class="text-light" href="#hero"><i class="bi bi-chevron-right me-2"></i> Beranda</a></li>
                    <li><a class="text-light" href="#about"><i class="bi bi-chevron-right me-2"></i> Profil Sekolah</a></li>
                    <li><a class="text-light" href="#majors"><i class="bi bi-chevron-right me-2"></i> Jurusan</a></li>
                    <li><a class="text-light" href="#achievements"><i class="bi bi-chevron-right me-2"></i> Prestasi</a></li>
                    <li><a class="text-light" href="#galleries"><i class="bi bi-chevron-right me-2"></i> Galeri</a></li>
                </ul>
            </div>

            <!-- Peta Lokasi -->
            <div class="col-lg-6 col-md-8 footer-map">
                <h4>Lokasi Kami</h4>
                <div class="map-container mt-3">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.20733599907!2d110.2948592749966!3d-7.893831177846556!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5782b7c8b36f%3A0x7f3cee3b38f5b8d2!2sSMK%20Negeri%201%20Sanden!5e0!3m2!1sid!2sid!4v1712345678901!5m2!1sid!2sid"
                        width="100%"
                        height="250"
                        style="border:0; border-radius: 8px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="map-actions mt-3">
                    <a href="https://maps.google.com/?q=SMK+Negeri+1+Sanden" target="_blank" class="btn btn-outline-light btn-sm me-2">
                        <i class="bi bi-geo-alt-fill me-1"></i> Buka di Google Maps
                    </a>
                    <a href="https://www.google.com/maps/dir//SMK+Negeri+1+Sanden" target="_blank" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-signpost-split me-1"></i> Petunjuk Arah
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container copyright text-center mt-4 py-4">
        <p>© <span>Hak Cipta</span> <strong class="px-1 sitename-copyright">SMK Negeri 1 Sanden</strong> <span>2025. Semua Hak Dilindungi.</span></p>
        <div class="credits">
            Dikembangkan oleh <a href="https://www.instagram.com/adiwinata208/" target="_blank">Faiq nadhif adiwinata</a>
        </div>
    </div>
</footer>

<style>
    /* Warna Utama - Biru Primary */
    :root {
        --primary-blue: #0d6efd;
        --secondary-blue: #0b5ed7;
        --light-blue: #e6f0fd;
        --dark-blue: #0a58ca;
        --text-light: #ffffff;
        --text-muted: rgba(255, 255, 255, 0.8);
    }

    /* Footer Base Styles */
    .footer {
        font-size: 0.95rem;
        padding-top: 3rem;
        background-color: var(--primary-blue);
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
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .sitename-copyright {
        color: var(--text-light) !important;
        font-weight: 600;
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

    /* Social Links Styles - Border dihilangkan */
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
        background: transparent;
        border-radius: 0;
        transition: all 0.3s ease;
        border: none;
    }

    .social-icon:hover {
        background: transparent;
        transform: translateY(-3px);
        box-shadow: none;
    }

    .social-icon img {
        width: 32px;
        height: 32px;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .social-icon:hover img {
        transform: scale(1.1);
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

    /* Map Styles */
    .footer-map h4 {
        font-size: 1.2rem;
        margin-bottom: 1.2rem;
        padding-bottom: 0.6rem;
        position: relative;
        color: var(--text-light);
    }

    .footer-map h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 3px;
        background: var(--text-light);
        border-radius: 3px;
    }

    .map-container {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .map-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-outline-light {
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: var(--text-light);
        transition: all 0.3s ease;
    }

    .btn-outline-light:hover {
        background-color: var(--text-light);
        color: var(--primary-blue);
        border-color: var(--text-light);
    }

    /* Copyright Styles */
    .copyright {
        color: var(--text-muted);
        font-size: 0.9rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 1.5rem;
        margin-top: 2rem;
    }

    .copyright a {
        color: var(--text-light);
        font-weight: 500;
        text-decoration: none;
    }

    .copyright a:hover {
        text-decoration: underline;
    }

    .copyright p {
        margin-bottom: 0.5rem;
    }

    .credits {
        font-size: 0.85rem;
        opacity: 0.9;
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .footer-about {
            margin-bottom: 2rem;
        }

        .footer-links {
            margin-top: 1.5rem;
        }

        .footer-map {
            margin-top: 2rem;
        }

        .map-actions {
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .footer {
            text-align: center;
        }

        .footer-contact p {
            justify-content: center;
        }

        .social-links {
            justify-content: center;
        }

        .footer-links h4::after,
        .footer-map h4::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .footer-links a {
            justify-content: center;
        }

        .social-icon img {
            width: 28px;
            height: 28px;
        }

        .map-actions {
            flex-direction: column;
            align-items: center;
        }

        .btn-outline-light {
            width: 200px;
            margin-bottom: 5px;
        }
    }

    @media (max-width: 576px) {
        .footer-map iframe {
            height: 200px;
        }
    }
</style>