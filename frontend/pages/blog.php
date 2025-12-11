<!-- Section Blog -->
<section id="blogs" class="blogs-section bg-light">
    <div class="container py-5" data-aos="fade-up">
        <!-- Header Section -->
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Berita</span>
            <h2 class="fw-bold mt-2 mb-4 headmaster-name">Berita SMK Negeri 1 Sanden</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div class="row">
            <?php
            require_once(__DIR__ . '/../../config/connection.php');

            $qBlogs = "SELECT * FROM blogs";
            $blogs = mysqli_query($connect, $qBlogs) or die(mysqli_error($connect));

            while ($dataBlogs = mysqli_fetch_assoc($blogs)) :
            ?>
                <!-- Blog Card -->
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 shadow-sm overflow-hidden">
                        <!-- Blog Image Container -->
                        <div class="blog-image-container">
                            <img src="../storages/blog/<?= $dataBlogs['image'] ?>"
                                class="blog-image"
                                alt="Foto Berita <?= htmlspecialchars($dataBlogs['title']) ?>">
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($dataBlogs['title']) ?></h5>
                            <p class="card-text"><?= nl2br(htmlspecialchars(substr($dataBlogs['content'], 0, 150))) ?>...</p>
                        </div>

                        <!-- Card Footer -->
                        <!-- <div class="card-footer bg-transparent border-top-0">
                            <a href="./pages/blogdetail.php?id=<?= $dataBlogs['id'] ?>" class="read-more-link">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </a>
                        </div> -->
                    </div>
                </div>
            <?php endwhile; ?>
            <div class="col-12 text-center mt-4" data-aos="fade-up" data-aos-delay="200">
                <a href="./pages/blogdata.php" class="btn btn-outline-primary btn-lg px-4">
                    <i class="fas fa-book-open me-2"></i>Lihat Semua
                </a>
            </div>
        </div>
    </div>
</section>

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

    /* Container untuk gambar blog */
    .blog-image-container {
        width: 100%;
        height: 200px;
        /* Tinggi tetap untuk semua gambar */
        overflow: hidden;
        position: relative;
    }

    /* Gambar blog */
    .blog-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* Gambar akan menyesuaikan container tanpa distorsi */
        transition: transform 0.3s ease;
    }

    /* Efek hover pada gambar */
    .card:hover .blog-image {
        transform: scale(1.05);
    }

    /* Card styling */
    .card {
        border: none;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    /* Link baca selengkapnya */
    .read-more-link {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .read-more-link:hover {
        text-decoration: underline;
    }

    /* Judul card */
    .card-title {
        font-size: 1.1rem;
        margin-bottom: 0.75rem;
        color: #333;
    }

    /* Teks card */
    .card-text {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
    }
</style>