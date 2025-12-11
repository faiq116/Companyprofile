<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/majors/show.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Edit Jurusan</h1>
        <a href="./index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/majors/update.php?id=<?= $majors->id ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $majors->id ?>">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Jurusan</label>
                            <input type="text" name="majors_name" class="form-control"
                                value="<?= htmlspecialchars($majors->majors_name) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Kepala Jurusan</label>
                            <input type="text" name="head" class="form-control"
                                value="<?= htmlspecialchars($majors->head) ?>" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Jurusan</label>
                    <textarea name="majors_description" class="form-control" rows="3" required><?= htmlspecialchars($majors->majors_description) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo Jurusan</label>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../../../storages/majors/<?= $majors->majors_image ?>"
                            class="rounded me-3"
                            width="80" height="80"
                            alt="Logo Jurusan">
                        <div class="custom-file">
                            <input type="file" name="image" class="form-control" id="imageInput">
                        </div>
                    </div>
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah logo</small>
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