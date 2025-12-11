<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Tambah Jurusan</h1>
        <a href="./index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/majors/store.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Jurusan</label>
                            <input type="text" name="majors_name" class="form-control" placeholder="Contoh: Teknik Komputer" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Kepala Jurusan</label>
                            <input type="text" name="head" class="form-control" placeholder="Nama kepala jurusan" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Jurusan</label>
                    <textarea name="majors_description" class="form-control" rows="3" placeholder="Deskripsi singkat tentang jurusan" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo Jurusan</label>
                    <div class="custom-file">
                        <input type="file" name="image" class="form-control" id="imageInput" required>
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