<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/teachers/show.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Edit Data Guru</h1>
        <a href="./index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/teachers/update.php?id=<?= $teachers->id ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $teachers->id ?>">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Guru</label>
                            <input type="text" name="teachers_name" class="form-control"
                                value="<?= htmlspecialchars($teachers->teachers_name) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="teachers_major" class="form-control"
                                value="<?= htmlspecialchars($teachers->teachers_major) ?>" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Guru</label>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../../../storages/teachers/<?= $teachers->teachers_photo ?>"
                            class="rounded-circle me-3"
                            width="80" height="80"
                            alt="Foto Guru">
                        <div class="custom-file">
                            <input type="file" name="image" class="custom-file-input form-control" id="imageInput">
                        </div>
                    </div>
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