<!-- Contact Section -->
<section id="contact" class="contact-section">
    <!-- Section Title -->
    <div class="container section-title">
        <span class="section-subtitle">Hubungi Kami</span>
        <h2 class="fw-bold mt-2 mb-4 headmaster-name">Silakan hubungi SMK Negeri 1 Sanden untuk informasi lebih lanjut</h2>
    </div><!-- End Section Title -->

    <div class="container">
        <div class="contact-container">
            <!-- Contact Information Column -->
            <div class="contact-info-column">
                <div class="contact-info-card">
                    <div class="card-header">
                        <h3>Informasi Kontak</h3>
                        <p>Kami siap membantu Anda dengan segala pertanyaan mengenai sekolah, pendaftaran, dan informasi lainnya.</p>
                    </div>

                    <!-- Location Info -->
                    <div class="info-card">
                        <?php
                        require_once(__DIR__ . '/../../config/connection.php');
                        $qAbout = "SELECT * FROM abouts LIMIT 1";
                        $about = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
                        $dataAbout = mysqli_fetch_assoc($about);
                        ?>
                        <div class="icon-wrapper">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="info-content">
                            <h4>Alamat Sekolah</h4>
                            <p><?= $dataAbout['alamat'] ?></p>
                            <a href="https://maps.google.com/?q=<?= urlencode($dataAbout['alamat']) ?>"
                                target="_blank" class="map-link">
                                Lihat di Google Maps
                            </a>
                        </div>
                    </div>

                    <!-- Website Info -->
                    <div class="info-card">
                        <?php
                        require_once(__DIR__ . '/../../config/connection.php');
                        $qContacts = "SELECT * FROM contacts LIMIT 1";
                        $contacts = mysqli_query($connect, $qContacts) or die(mysqli_error($connect));
                        $dataContacts = mysqli_fetch_assoc($contacts);
                        ?>
                        <div class="icon-wrapper">
                            <i class="bi bi-globe"></i>
                        </div>
                        <div class="info-content">
                            <h4><?= htmlspecialchars($dataContacts['contact']) ?></h4>
                            <a href="<?= htmlspecialchars($dataContacts['link_url']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="website-link">
                                Kunjungi Website Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form Column -->
            <div class="contact-form-column">
                <div class="contact-form-card">
                    <div class="form-header">
                        <h3>Masukan Kritik Dan Saran</h3>
                    </div>

                    <form action="./action/contact.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <div class="form-fields">
                            <div class="input-row">
                                <div class="form-group">
                                    <label for="name">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap Anda" required>
                                    <div class="invalid-feedback">Harap isi nama Anda</div>
                                </div>

                                <div class="form-group">
                                    <label for="email">Alamat Email</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan alamat email Anda" required>
                                    <div class="invalid-feedback">Harap isi email yang valid</div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="message">Pesan Anda</label>
                                <textarea class="form-control" id="message" name="message" placeholder="Tulis pesan Anda di sini..." required rows="5"></textarea>
                                <div class="invalid-feedback">Harap isi pesan Anda</div>
                            </div>

                            <div class="form-submit">
                                <button class="submit-btn" type="submit" name="tombol">
                                    Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section><!-- /Contact Section -->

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

    /* Contact Section Styles */
    .contact-section {
        padding: 3rem 0;
        background-color: #f8f9fa;
    }

    .section-title {
        text-align: center;
        margin-bottom: 2rem;
    }

    .section-title h2 {
        color: #0d6efd;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .section-title p {
        color: #6c757d;
    }

    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 2rem;
    }

    .contact-info-card,
    .contact-form-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .card-header {
        margin-bottom: 1.5rem;
    }

    .card-header h3 {
        color: #0d6efd;
        margin-bottom: 0.5rem;
    }

    .card-header p {
        color: #6c757d;
        margin-bottom: 0;
    }

    .info-card {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 8px;
        background-color: #f8f9fa;
    }

    .icon-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .info-content h4 {
        font-size: 1rem;
        margin-bottom: 0.25rem;
        color: #333;
    }

    .info-content p {
        margin-bottom: 0.5rem;
        color: #666;
    }

    .map-link,
    .website-link {
        color: #0d6efd;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .map-link:hover,
    .website-link:hover {
        text-decoration: underline;
    }

    .form-header {
        margin-bottom: 1.5rem;
    }

    .form-header h3 {
        color: #0d6efd;
        margin-bottom: 0;
    }

    .form-fields {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .input-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        margin-bottom: 0.5rem;
        color: #495057;
        font-weight: 500;
    }

    .form-control {
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
        border: 1px solid #ced4da;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: #0d6efd;
        outline: none;
        box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-submit {
        margin-top: 0.5rem;
    }

    .submit-btn {
        background: #0d6efd;
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-weight: 500;
        font-size: 1rem;
        cursor: pointer;
        width: 100%;
        transition: background-color 0.2s;
    }

    .submit-btn:hover {
        background: #0b5ed7;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .contact-container {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .input-row {
            grid-template-columns: 1fr;
        }

        .contact-info-card,
        .contact-form-card {
            padding: 1rem;
        }
    }
</style>

<script>
    // Form validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
</script>