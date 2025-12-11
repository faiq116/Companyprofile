<?php
require_once(__DIR__ . '/../../config/connection.php');
$qTeachers = "SELECT * FROM teachers";
$resultTeachers = mysqli_query($connect, $qTeachers) or die(mysqli_error($connect));
?>

<!-- Include Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<section id="teachers" class="team section py-5 bg-light">

    <!-- Section Title - Garis biru dihapus dari sini -->
    <div class="container section-title text-center mb-5" data-aos="fade-up">
        <span class="section-subtitle">Data Guru</span>
        <h2 class="fw-bold mt-2">GURU DAN STAF SMKN 1 SANDEN</h2>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper teachersSwiper position-relative">
            <div class="swiper-wrapper">
                <?php while ($item = mysqli_fetch_assoc($resultTeachers)): ?>
                    <div class="swiper-slide">
                        <div class="team-card shadow-sm rounded-4 p-4 bg-white text-center h-100 hover-shadow transition">
                            <div class="profile-image rounded-circle mx-auto overflow-hidden mb-3" style="width: 150px; height: 150px;">
                                <img src="../storages/teachers/<?= htmlspecialchars($item['teachers_photo']) ?>"
                                    alt="Foto <?= htmlspecialchars($item['teachers_name']) ?>"
                                    class="img-fluid object-fit-cover w-100 h-100"
                                    loading="lazy">
                            </div>
                            <div class="member-info">
                                <h4 class="fw-bold mb-1"><?= htmlspecialchars($item['teachers_name']) ?></h4>
                                <p class="text-muted"><?= htmlspecialchars($item['teachers_major']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Navigation buttons -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Include Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
    .teachersSwiper {
        padding: 20px 10px 50px;
    }

    .swiper-slide {
        height: auto;
        display: flex;
    }

    .team-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: none !important;
        /* Pastikan tidak ada border */
        outline: none !important;
        /* Pastikan tidak ada outline */
    }

    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .swiper-button-next,
    .swiper-button-prev {
        color: #0d6efd;
        background: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
        border: none !important;
        /* Hapus border */
        outline: none !important;
        /* Hapus outline */
    }

    .swiper-button-next:focus,
    .swiper-button-prev:focus {
        outline: none !important;
        /* Hapus outline saat focus */
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
        /* Tetap pertahankan shadow */
    }

    .swiper-button-next:hover,
    .swiper-button-prev:hover {
        transform: scale(1.1);
    }

    .swiper-button-next:after,
    .swiper-button-prev:after {
        font-size: 20px;
        font-weight: bold;
    }

    .swiper-pagination-bullet-active {
        background: #0d6efd;
    }

    /* Hapus garis fokus default pada semua elemen */
    *:focus {
        outline: none !important;
    }

    /* CSS untuk menghilangkan garis biru di section title */
    .section-title::after {
        display: none !important;
    }

    .section-title h2::after {
        display: none !important;
    }

    .section-title {
        border-bottom: none !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .teachersSwiper {
            padding: 20px 5px 60px;
        }

        .swiper-button-next,
        .swiper-button-prev {
            display: none;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Swiper dengan kecepatan lebih tinggi
        const teachersSwiper = new Swiper('.teachersSwiper', {
            loop: true,
            speed: 400,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                576: {
                    slidesPerView: 2,
                    spaceBetween: 20
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 25
                },
                992: {
                    slidesPerView: 3,
                    spaceBetween: 30
                },
                1200: {
                    slidesPerView: 4,
                    spaceBetween: 30
                }
            }
        });

        // Tambahkan event listener untuk interaksi yang lebih responsif
        const teacherCards = document.querySelectorAll('.team-card');
        teacherCards.forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'translateY(-3px)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Hapus outline dari semua elemen yang bisa difokuskan
        const focusableElements = document.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
        focusableElements.forEach(element => {
            element.addEventListener('focus', function() {
                this.style.outline = 'none';
            });
        });
    });
</script>