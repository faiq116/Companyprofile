<!-- Pengumuman Section -->
<section id="announcements" class="announcements-section py-5 bg-light">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Pengumuman</span>
            <h2 class="fw-bold mt-2 mb-4 headmaster-name">Informasi terbaru dari SMK Negeri 1 Sanden
            </h2>

        </div>

        <div class="row g-4">
            <?php
            $qAnnouncements = "SELECT * FROM announcements ORDER BY id DESC";
            $announcements = mysqli_query($connect, $qAnnouncements) or die(mysqli_error($connect));
            while ($dataAnnouncements = mysqli_fetch_assoc($announcements)) :
            ?>
                <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="announcement-card card border-0 shadow-sm h-100">
                        <div class="row g-0 h-100">
                            <!-- Gambar Pengumuman -->
                            <div class="col-md-5">
                                <img src="../storages/announcements/<?= htmlspecialchars($dataAnnouncements['announcements_image']) ?>"
                                    alt="<?= htmlspecialchars($dataAnnouncements['announcements_title']) ?>"
                                    class="img-fluid rounded-start h-100 object-fit-cover">
                            </div>

                            <!-- Konten Pengumuman -->
                            <div class="col-md-7">
                                <div class="card-body h-100 d-flex flex-column">
                                    <h3 class="card-title fw-bold mb-3"><?= htmlspecialchars($dataAnnouncements['announcements_title']) ?></h3>
                                    <p class="card-text flex-grow-1"><?= nl2br(htmlspecialchars($dataAnnouncements['announcements_description'])) ?></p>
                                    <!-- <div class="mt-auto d-flex justify-content-between align-items-center">
                                        <a href="./pages/announcementsdetails.php?id=<?= $dataAnnouncements['id'] ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-info-circle me-1"></i> Lihat Detail
                                        </a>
                                        
                                    </div> -->
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            <div class="col-12 text-center mt-4" data-aos="fade-up" data-aos-delay="200">
                <a href="./pages/announcementsdata.php" class="btn btn-outline-primary btn-lg px-4">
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

    .announcements-section {
        background-color: #f8f9fa;
    }

    .section-title {
        color: #2c3e50;
        font-size: 2rem;
    }

    .section-subtitle {
        color: #6c757d;
        font-size: 1.1rem;
    }

    .divider {
        width: 60px;
        height: 3px;
    }

    .announcement-card {
        transition: transform 0.3s ease;
        border-radius: 8px;
        overflow: hidden;
    }

    .announcement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-title {
        color: #3498db;
        font-size: 1.3rem;
    }
</style>