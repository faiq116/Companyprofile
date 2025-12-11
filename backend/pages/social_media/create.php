<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Tambah Media Sosial</h1>
        <a href="./index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/social_media/store.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Nama Platform</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Facebook, Instagram" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Link URL</label>
                    <input type="url" name="link_url" class="form-control" placeholder="https://example.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon Platform</label>
                    <div class="custom-file">
                        <input type="file" name="icon" class="form-control" id="iconInput" required>
                    </div>
                    <small class="text-muted">Format: JPG/PNG, Maks: 2MB</small>
                </div>

                <div class="d-flex justify-content-end pt-3">
                    <button type="submit" class="btn btn-primary" name="tombol">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>