<!-- Majors Section -->
<section id="majors" class="majors section py-5 bg-light">

    <!-- Section Title -->
    <div class="container section-title text-center mb-5" data-aos="fade-up">
        <span class="section-subtitle">Jurusan SMK Negeri 1 Sanden</span>
        <h2 class="fw-bold mt-2 mb-4 headmaster-name">Pilih jurusan yang sesuai dengan minat dan bakatmu untuk meraih masa depan gemilang</h2>
        
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4 justify-content-center">

            <?php
            // Get all majors data - database query remains exactly the samez
            $qMajors = "SELECT * FROM majors LIMIT 3";
            $majors = mysqli_query($connect, $qMajors) or die(mysqli_error($connect));
            while ($dataMajors = mysqli_fetch_assoc($majors)) :
                // Create short description (same logic as before)
                $shortDescription = substr($dataMajors['majors_description'], 0, 120);
                if (strlen($dataMajors['majors_description']) > 120) {
                    $shortDescription .= '...';
                }
            ?>
                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="major-card h-100">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden">
                            <!-- Image Container -->
                            <div class="major-image-container position-relative">
                                <img src="../storages/majors/<?= htmlspecialchars($dataMajors['majors_image']) ?>"
                                    class="card-img-top"
                                    alt="<?= htmlspecialchars($dataMajors['majors_name']) ?>"
                                    loading="lazy">
                                <div class="major-overlay"></div>
                                <div class="major-name-badge">
                                    <h4 class="mb-0 text-white"><?= htmlspecialchars($dataMajors['majors_name']) ?></h4>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="card-body d-flex flex-column">
                                <div class="major-content flex-grow-1">
                                    <p class="card-text mb-3"><?= nl2br(htmlspecialchars($shortDescription)) ?></p>
                                </div>
                                <!-- <div class="major-action mt-auto">
                                    <a href="./pages/majorsdetails.php?id=<?= htmlspecialchars($dataMajors['id']) ?>"
                                        class="btn btn-primary w-100 d-flex align-items-center justify-content-between">
                                        <span>Selengkapnya</span>
                                        <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div><!-- End Major Card -->
            <?php endwhile; ?>

            <!-- View All Button -->
            <div class="col-12 text-center mt-4" data-aos="fade-up" data-aos-delay="200">
                <a href="./pages/majorsdata.php" class="btn btn-outline-primary btn-lg px-4">
                    <i class="fas fa-book-open me-2"></i>Lihat Semua
                </a>
            </div>
        </div>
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

        .majors {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .major-card {
            transition: transform 0.3s ease;
        }

        .major-card:hover {
            transform: translateY(-8px);
        }

        .major-card .card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .major-card .card:hover {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .major-image-container {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .major-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .major-card:hover .major-image-container img {
            transform: scale(1.1);
        }

        .major-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
            opacity: 0.8;
        }

        .major-name-badge {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px;
            text-align: center;
        }

        .major-name-badge h4 {
            font-weight: 600;
            font-size: 1.25rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .card-body {
            padding: 1.5rem;
        }

        .major-content .card-text {
            color: #555;
            line-height: 1.6;
            font-size: 0.95rem;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .major-action .btn {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .major-action .btn:hover {
            transform: translateX(5px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .major-image-container {
                height: 180px;
            }

            .major-name-badge h4 {
                font-size: 1.1rem;
            }

            .card-body {
                padding: 1.25rem;
            }
        }

        @media (max-width: 576px) {
            .major-image-container {
                height: 160px;
            }

            .major-name-badge {
                padding: 12px;
            }
        }
    </style>

</section><!-- /Majors Section -->