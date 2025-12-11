<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/testimonials/show.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Edit Testimoni</h1>
        <a href="./index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/testimonials/update.php?id=<?= $testimonials->id ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $testimonials->id ?>">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control"
                                value="<?= htmlspecialchars($testimonials->name) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <input type="text" name="status" class="form-control"
                                value="<?= htmlspecialchars($testimonials->status) ?>" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pesan Testimoni</label>
                    <textarea name="message" class="form-control" rows="3" required><?= htmlspecialchars($testimonials->message) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Profil</label>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../../../storages/testimonials/<?= $testimonials->image ?>"
                            class="rounded-circle me-3"
                            width="80" height="80"
                            alt="Foto Testimoni">
                        <div class="custom-file">
                            <input type="file" name="image" class="form-control" id="imageInput">
                        </div>
                    </div>
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                </div>

                <div class="d-flex justify-content-end pt-3">
                    <button type="submit" class="btn btn-primary" name="tombol">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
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