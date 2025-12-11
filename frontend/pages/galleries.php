<!-- Features Section -->
<section id="galleries" class="features section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <span class="section-subtitle">Galeri</span>
        <h2 class="fw-bold mt-2 mb-4 headmaster-name">Koleksi galeri kami yang menampilkan berbagai produk dan hasil kerja</h2>
    </div><!-- End Section Title -->

    <div class="container">
        <div class="row gy-4">
            <?php
            $qGalleries = "SELECT * FROM galleries";
            $galleries = mysqli_query($connect, $qGalleries) or die(mysqli_error($connect));
            while ($dataGalleries = mysqli_fetch_assoc($galleries)) :
                $description = htmlspecialchars($dataGalleries['description']);
                $truncated = (strlen($description) > 150) ? substr($description, 0, 150) . '...' : $description;
            ?>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card gallery-card h-100">
                        <div class="row g-0 h-100">
                            <!-- Image Column with 16:9 aspect ratio -->
                            <div class="col-md-6 position-relative">
                                <div class="ratio-16x9">
                                    <img src="../storages/galleries/<?= htmlspecialchars($dataGalleries['image']) ?>"
                                        class="img-fluid rounded-start object-fit-cover"
                                        alt="<?= htmlspecialchars($dataGalleries['title'] ?? 'Galeri Image') ?>">
                                </div>
                            </div>
                            <div class="col-md-6 d-flex flex-column">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= htmlspecialchars($dataGalleries['title'] ?? 'Deskripsi Galeri') ?></h5>
                                    <p class="card-text gallery-description">
                                        <?= $truncated ?>
                                    </p>
                                    <!-- <a href="./pages/galleriesdetails.php?id=<?= $dataGalleries['id'] ?>" class="btn btn-primary mt-auto align-self-start">
                                        Lihat Detail
                                    </a> -->


                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            <div class="col-12 text-center mt-4" data-aos="fade-up" data-aos-delay="200">
                <a href="./pages/galleriesdata.php" class="btn btn-outline-primary btn-lg px-4">
                    <i class="fas fa-book-open me-2"></i>Lihat Semua
                </a>
            </div>
        </div>
    </div>
</section><!-- /Features Section -->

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

    .gallery-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .gallery-card:hover {
        transform: translateY(-5px);
    }

    /* 16:9 Aspect Ratio Container */
    .ratio-16x9 {
        position: relative;
        width: 100%;
        padding-top: 56.25%;
        /* 16:9 Aspect Ratio (9/16 = 0.5625) */
    }

    .ratio-16x9 img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Adjust the image column to maintain full height */
    .col-md-6.position-relative {
        display: flex;
        flex-direction: column;
    }

    .object-fit-cover {
        object-fit: cover;
    }
</style>