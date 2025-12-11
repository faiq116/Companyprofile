<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Tambah Foto Baru</h1>
        <a href="./index.php" class="btn btn-warning">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/galleries/store.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Deskripsi Foto</label>
                    <textarea name="description" class="form-control"
                        placeholder="Masukkan deskripsi foto..."
                        rows="3" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Pilih Foto</label>
                    <input type="file" name="image" class="form-control" required>
                    <small class="text-muted">Format: JPG/PNG, Maksimal 2MB</small>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-success" name="tombol">
                        <i class="fas fa-save"></i> Simpan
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