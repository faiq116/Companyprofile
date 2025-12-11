<?php
require_once(__DIR__ . '/../../config/connection.php');
$qAchievements = "SELECT * FROM achievements ORDER BY id DESC";
$resultAchievements = mysqli_query($connect, $qAchievements) or die(mysqli_error($connect));

// Helper function to truncate text
function truncateText($text, $length = 100)
{
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length);
        $text = substr($text, 0, strrpos($text, ' '));
        $text .= '...';
    }
    return $text;
}
?>

<section id="achievements" class="achievements-section py-5">
    <div class="container">
        <!-- Header Section -->
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Prestasi & Pencapaian</span>
            <h2 class="fw-bold mt-2 mb-4 headmaster-name">Berbagai prestasi yang telah diraih oleh SMK Negeri 1 Sanden
            </h2>
            
        </div>

        <!-- Achievement Cards -->
        <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
            <?php while ($item = mysqli_fetch_assoc($resultAchievements)): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="achievement-card card border-0 shadow-sm h-100">
                        <!-- Achievement Image -->
                        <div class="achievement-img-wrapper overflow-hidden rounded-top">
                            <img src="../storages/achievements/<?= htmlspecialchars($item['image']) ?>"
                                alt="<?= htmlspecialchars($item['title']) ?>"
                                class="img-fluid w-100"
                                loading="lazy">
                        </div>

                        <!-- Achievement Content -->
                        <div class="card-body d-flex flex-column">
                            <h3 class="card-title fw-bold mb-3"><?= htmlspecialchars($item['title']) ?></h3>
                            <p class="card-text flex-grow-1">
                                <?= htmlspecialchars(truncateText($item['description'], 150)) ?>
                            </p>
                            <!-- <div class="achievement-action mt-auto pt-3">
                                <a href="./pages/achievementsdetails.php?id=<?= htmlspecialchars($item['id']) ?>"
                                    class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
                                    <span>Selengkapnya</span>
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div> -->
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            <div class="col-12 text-center mt-4" data-aos="fade-up" data-aos-delay="200">
                <a href="./pages/achievementsdata.php" class="btn btn-outline-primary btn-lg px-4">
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

    .achievements-section {
        background-color: #f8f9fa;
    }

    .section-title {
        color: #2c3e50;
        font-size: 2.2rem;
    }

    .section-subtitle {
        font-size: 1.1rem;
    }

    .divider {
        width: 80px;
        height: 4px;
        opacity: 1;
    }

    .achievement-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
    }

    .achievement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .achievement-img-wrapper {
        position: relative;
        width: 100%;
        padding-top: 100%;
        overflow: hidden;
    }

    .achievement-img-wrapper img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .achievement-card:hover .achievement-img-wrapper img {
        transform: scale(1.05);
    }

    .card-title {
        color: #3498db;
        font-size: 1.25rem;
        min-height: 3rem;
    }

    .card-text {
        color: #555;
        line-height: 1.6;
        min-height: 4.5rem;
    }

    .btn-primary {
        background-color: #3498db;
        border-color: #3498db;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #2980b9;
        border-color: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }
</style>