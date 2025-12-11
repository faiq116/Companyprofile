<?php
require_once(__DIR__ . '/../../config/connection.php');

$qHeadmasters = "SELECT * FROM headmasters ORDER BY id DESC LIMIT 1";
$headmasters = mysqli_query($connect, $qHeadmasters) or die(mysqli_error($connect));
$dataHeadmasters = mysqli_fetch_assoc($headmasters);

// Split the description into parts (first 200 characters for preview)
$fullDescription = htmlspecialchars($dataHeadmasters['headmaster_description']);
$previewDescription = substr($fullDescription, 0, 200) . (strlen($fullDescription) > 200 ? '...' : '');
?>

<!-- Bagian Kepala Sekolah -->
<section id="headmasters" class="headmaster-section bg-light">
    <div class="container py-5" data-aos="fade-up">
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Data Kepala Sekolah</span>
            <h2 class="fw-bold mt-2 mb-4 headmaster-name">Sambutan Kepala Sekolah</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div class="row align-items-start">
            <!-- Foto Kepala Sekolah -->
            <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-right" data-aos-delay="100">
                <div class="headmaster-photo-wrapper text-center">
                    <img src="../storages/headmasters/<?= htmlspecialchars($dataHeadmasters['headmaster_photo']) ?>"
                        alt="Foto <?= htmlspecialchars($dataHeadmasters['headmaster_name']) ?>"
                        class="img-fluid rounded-circle shadow-lg border border-5 border-white">
                    <div class="photo-frame"></div>
                </div>
            </div>

            <!-- Informasi Kepala Sekolah -->
            <div class="col-lg-8" data-aos="fade-left" data-aos-delay="200">
                <div class="headmaster-info bg-white p-4 p-lg-5 rounded shadow-sm">
                    <h3 class="text-center mb-4"><?= htmlspecialchars($dataHeadmasters['headmaster_name']) ?></h3>

                    <!-- Deskripsi dengan read more -->
                    <div class="headmaster-description">
                        <div class="description-container">
                            <div class="description-preview">
                                <p><?= $previewDescription ?></p>
                                <?php if (strlen($fullDescription) > 200): ?>
                                    <button class="btn btn-link p-0 read-more-btn">Selengkapnya</button>
                                <?php endif; ?>
                            </div>
                            <div class="description-full" style="display: none;">
                                <p><?= $fullDescription ?></p>
                                <button class="btn btn-link p-0 read-less-btn">Lebih Sedikit</button>
                            </div>
                        </div>
                    </div>
                </div>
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

    .headmaster-description {
        line-height: 1.8;
        color: #555;
        position: relative;
    }

    .description-container {
        position: relative;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .read-more-btn,
    .read-less-btn {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
        margin-top: 10px;
    }

    .read-more-btn:hover,
    .read-less-btn:hover {
        color: #0a58ca;
        text-decoration: underline;
    }

    .headmaster-info {
        transition: all 0.3s ease;
        height: 100%;
    }

    .headmaster-photo-wrapper img {
        width: 250px;
        height: 250px;
        object-fit: cover;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const readMoreBtns = document.querySelectorAll('.read-more-btn');
        const readLessBtns = document.querySelectorAll('.read-less-btn');

        readMoreBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const description = this.closest('.headmaster-description');
                description.querySelector('.description-preview').style.display = 'none';
                description.querySelector('.description-full').style.display = 'block';
            });
        });

        readLessBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const description = this.closest('.headmaster-description');
                description.querySelector('.description-full').style.display = 'none';
                description.querySelector('.description-preview').style.display = 'block';
            });
        });
    });
</script>