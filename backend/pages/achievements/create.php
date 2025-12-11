<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Tambah Prestasi Baru</h5>
            <a href="./index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="../../actions/achievements/store.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Judul Prestasi</label>
                            <input type="text" name="title" class="form-control" placeholder="Masukkan judul prestasi" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Gambar Prestasi</label>
                            <div class="custom-file">
                                <input type="file" name="image" class="custom-file-input" id="imageInput" required>
                                <label class="custom-file-label" for="imageInput">Pilih gambar...</label>
                            </div>
                            <small class="form-text text-muted">Format: JPG/PNG, Maksimal 2MB</small>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Deskripsi Prestasi</label>
                    <textarea name="description" class="form-control" rows="5" placeholder="Masukkan deskripsi lengkap prestasi" required></textarea>
                </div>

                <div class="d-flex justify-content-between border-top pt-4">
                    <button type="submit" class="btn btn-primary" name="tombol">
                        <i class="fas fa-save mr-2"></i> Simpan Prestasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : "Pilih gambar...";
        e.target.nextElementSibling.textContent = fileName;
    });
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>