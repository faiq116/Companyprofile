<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// Data statistik contoh (dalam implementasi nyata, data ini akan diambil dari database)
$totalGuru = 42;
$totalJurusan = 5;
$totalBerita = 28;
?>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <div class="d-flex align-items-center justify-content-between">
                    <img src="../../admin.tamplate/img/SMK logo.png" alt="Logo SMK" style="height: 50px;">
                    <h4 class="mb-0 text-primary font-weight-bold">PANEL ADMIN SMK NEGERI 1 SANDEN</h4>
                    <div class="text-muted small">
                        <div id="digital-clock" class="font-weight-bold text-dark"></div>
                        <div><?= date('d F Y'); ?></div>
                    </div>
                </div>
            </div>

            <div class="card-body bg-white py-4">
                <!-- Card Statistik -->

                <div class="welcome-box text-center p-4 mb-4 bg-light rounded">
                    <h2 class="text-primary mb-3"><i class="fas fa-hand-wave mr-2"></i>SELAMAT DATANG</h2>
                    <h3 class="font-weight-normal"><?php echo $_SESSION['name'] ?? 'Administrator'; ?></h3>
                    <p class="text-muted mt-2">Selamat bekerja di Panel Admin SMK Negeri 1 Sanden</p>
                </div>

                <!-- Card Menu Cepat -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"></i>Menu Cepat</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4 col-6 mb-3">
                                        <a href="../blog/index.php" class="btn btn-outline-primary btn-block py-3">
                                            <i class="fas fa-newspaper fa-2x mb-2"></i><br>
                                            Kelola Berita
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-6 mb-3">
                                        <a href="../teachers/index.php" class="btn btn-outline-success btn-block py-3">
                                            <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i><br>
                                            Data Guru
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-6 mb-3">
                                        <a href="../majors/index.php" class="btn btn-outline-info btn-block py-3">
                                            <i class="fas fa-book-open fa-2x mb-2"></i><br>
                                            Jurusan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
        </div>
    </div>
</div>

<style>
    .stat-card {
        border-radius: 10px;
        transition: transform 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .bg-primary-dark {
        background-color: #1a252f !important;
    }

    .bg-success-dark {
        background-color: #14532d !important;
    }

    .bg-info-dark {
        background-color: #0c4a6e !important;
    }

    #digital-clock {
        font-size: 1.2rem;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .welcome-box {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-left: 4px solid #3b82f6;
    }
</style>

<script>
    // Fungsi untuk menampilkan jam digital
    function updateDigitalClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        document.getElementById('digital-clock').textContent = `${hours}:${minutes}:${seconds}`;
    }

    // Update jam setiap detik
    setInterval(updateDigitalClock, 1000);

    // Jalankan pertama kali
    updateDigitalClock();
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>