<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/announcements/show.php';
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Edit Pengumuman</h5>
            <a href="./index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="../../actions/announcements/update.php?id=<?= $announcements->id ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Judul Pengumuman</label>
                            <input type="text" name="announcements_title" class="form-control"
                                value="<?= htmlspecialchars($announcements->announcements_title) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Gambar Saat Ini</label>
                            <div class="mb-2">
                                <img src="../../../storages/announcements/<?= $announcements->announcements_image ?>"
                                    class="img-thumbnail"
                                    style="max-height: 150px;">
                            </div>
                            <div class="custom-file">
                                <input type="file" name="announcements_image" class="custom-file-input" id="imageInput">
                                <label class="custom-file-label" for="imageInput">Ganti gambar (opsional)</label>
                            </div>
                            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Deskripsi Pengumuman</label>
                    <textarea name="announcements_description" class="form-control" rows="5" required><?= htmlspecialchars($announcements->announcements_description) ?></textarea>
                </div>

                <div class="d-flex justify-content-between border-top pt-4">
                    <button type="submit" class="btn btn-primary" name="tombol">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- 
<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : "Pilih gambar...";
        e.target.nextElementSibling.textContent = fileName;
    });
</script> -->

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>