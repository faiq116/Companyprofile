<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/galleries/show.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Edit Foto Galeri</h1>
        <a href="./index.php" class="btn btn-warning">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/galleries/update.php?id=<?= $galleries->id ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Deskripsi Foto</label>
                    <textarea name="description" class="form-control"
                        placeholder="Masukkan deskripsi foto..."
                        rows="3"><?= $galleries->description ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Saat Ini</label>
                    <div class="mb-2">
                        <img src="../../../storages/galleries/<?= $galleries->image ?>"
                            class="img-thumbnail"
                            style="max-height: 200px;">
                    </div>
                    <label class="form-label">Ganti Foto</label>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto</small>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-warning text-white" name="tombol">
                        <i class="fas fa-save"></i> Simpan Perubahan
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