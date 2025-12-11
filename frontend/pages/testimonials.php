<!-- Testimonials Section -->
<section id="testimonials" class="testimonials section py-5 bg-light">
    <!-- Section Header -->
    <div class="container section-title text-center mb-5" data-aos="fade-up">
        <span class="section-subtitle">Testimoni Alumni</span>
        <h2 class="fw-bold mt-2 mb-4 headmaster-name">Pendapat dan pengalaman lulusan SMK Negeri 1 Sanden

        </h2>
        
    </div>

    <!-- Testimonials Slider -->
    <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper testimonialsSwiper">
            <div class="swiper-wrapper">
                <?php
                $qTestimonials = "SELECT * FROM testimonials";
                $testimonials = mysqli_query($connect, $qTestimonials) or die(mysqli_error($connect));
                while ($dataTestimonials = mysqli_fetch_assoc($testimonials)) :
                ?>
                    <div class="swiper-slide">
                        <div class="testimonial-card h-100">
                            <div class="card-body text-center p-4">
                                <!-- Profile Image -->
                                <div class="testimonial-img-container mb-3">
                                    <img src="../storages/testimonials/<?= htmlspecialchars($dataTestimonials['image']) ?>"
                                        class="testimonial-img"
                                        alt="Foto <?= htmlspecialchars($dataTestimonials['name']) ?>">
                                    <div class="quote-icon">
                                        <i class="fas fa-quote-left"></i>
                                    </div>
                                </div>

                                <!-- Testimonial Text -->
                                <div class="testimonial-content">
                                    <p class="testimonial-text mb-3">
                                        "<?= htmlspecialchars($dataTestimonials['message']) ?>"
                                    </p>
                                </div>

                                <!-- Testimonial Footer -->
                                <div class="testimonial-footer mt-auto">
                                    <h5 class="testimonial-name mb-1"><?= htmlspecialchars($dataTestimonials['name']) ?></h5>
                                    <p class="testimonial-position text-muted small"><?= htmlspecialchars($dataTestimonials['status']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Navigation Buttons -->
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
    .headmaster-name {
        color: #0d6efd;
        /* biru Bootstrap */
        font-weight: 700;
        text-transform: uppercase;
        /* opsional kalau mau huruf besar semua */
        letter-spacing: 1px;
        /* opsional untuk jarak antar huruf */
    }

    .testimonials {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }

    .testimonial-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        background: white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    /* Image Container */
    .testimonial-img-container {
        position: relative;
        display: inline-block;
    }

    .testimonial-img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .testimonial-card:hover .testimonial-img {
        transform: scale(1.05);
    }

    .quote-icon {
        position: absolute;
        bottom: 0;
        right: 0;
        background: #0d6efd;
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        border: 3px solid white;
    }

    /* Testimonial Content */
    .testimonial-content {
        flex-grow: 1;
        display: flex;
        align-items: center;
    }

    .testimonial-text {
        font-size: 1rem;
        line-height: 1.6;
        color: #555;
        font-style: italic;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Testimonial Footer */
    .testimonial-name {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.25rem;
    }

    .testimonial-position {
        font-size: 0.9rem;
        color: #6c757d !important;
    }

    /* Swiper Styles */
    .testimonialsSwiper {
        padding: 30px 10px 60px;
    }

    .swiper-slide {
        height: auto;
    }

    .swiper-button-next,
    .swiper-button-prev {
        color: #0d6efd;
        background: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .swiper-button-next:after,
    .swiper-button-prev:after {
        font-size: 20px;
        font-weight: bold;
    }

    .swiper-button-next:hover,
    .swiper-button-prev:hover {
        background: #0d6efd;
        color: white;
    }

    .swiper-pagination-bullet {
        width: 12px;
        height: 12px;
        background: #dee2e6;
        opacity: 1;
    }

    .swiper-pagination-bullet-active {
        background: #0d6efd;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .testimonialsSwiper {
            padding: 20px 5px 50px;
        }

        .testimonial-img {
            width: 80px;
            height: 80px;
        }

        .quote-icon {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }

        .swiper-button-next,
        .swiper-button-prev {
            display: none;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Testimonials Swiper
        const testimonialsSwiper = new Swiper('.testimonialsSwiper', {
            loop: true,
            speed: 800,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            slidesPerView: 1,
            spaceBetween: 30,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                576: {
                    slidesPerView: 1,
                    spaceBetween: 20
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 25
                },
                992: {
                    slidesPerView: 3,
                    spaceBetween: 30
                }
            }
        });
    });
</script>