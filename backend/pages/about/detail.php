<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/about/show.php';
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Detail Profil Sekolah</h5>
            <a href="./index.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="text-center">
                        <img src="../../../storages/about/<?= $about->school_logo ?>"
                            class="img-fluid rounded mb-2"
                            style="max-height: 200px;">
                        <h6>Logo Sekolah</h6>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-center">
                        <img src="../../../storages/about/<?= $about->school_banner ?>"
                            class="img-fluid rounded mb-2"
                            style="max-height: 200px;">
                        <h6>Banner Sekolah</h6>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Informasi Sekolah</h6>
                            <div class="mb-3">
                                <label class="text-muted small">Nama Sekolah</label>
                                <p><?= htmlspecialchars($about->school_name) ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small">Slogan Sekolah</label>
                                <p><?= htmlspecialchars($about->school_tagline) ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small">Tahun Berdiri</label>
                                <p><?= date('d F Y', strtotime($about->since)) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Alamat Sekolah</h6>
                            <div>
                                <p><?= nl2br(htmlspecialchars($about->alamat)) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h6 class="font-weight-bold mb-3">Deskripsi Sekolah</h6>
                    <div class="p-3 bg-light rounded">
                        <?= nl2br(htmlspecialchars($about->school_description)) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>