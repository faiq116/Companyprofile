<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/blog/show.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Edit Berita</h1>
        <a href="./index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/blog/update.php?id=<?= $blog->id ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $blog->id ?>">

                <div class="mb-3">
                    <label class="form-label">Judul Berita</label>
                    <input type="text" name="title" class="form-control"
                        value="<?= htmlspecialchars($blog->title) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($blog->content) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../../../storages/blog/<?= $blog->image ?>"
                            class="img-thumbnail me-3"
                            style="max-width: 200px;"
                            alt="Gambar Berita">
                        <div class="custom-file">
                            <input type="file" name="image" class="form-control" id="imageInput">
                        </div>
                    </div>
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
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

<script>
    // Menampilkan nama file yang dipilih
    document.getElementById('imageInput').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : "Pilih gambar...";
        e.target.nextElementSibling.textContent = fileName;
    });
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>