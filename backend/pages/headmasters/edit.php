<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/headmasters/show.php';
?>

<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 font-weight-bold">Edit Kepala Sekolah</h5>
        </div>
        <div class="card-body">
            <form action="../../actions/headmasters/update.php?id=<?= $headmasters->id ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Kepala Sekolah</label>
                    <input type="text" name="headmaster_name" class="form-control form-control-sm"
                        value="<?= htmlspecialchars($headmasters->headmaster_name) ?>" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="headmaster_description" class="form-control form-control-sm" rows="3"><?= htmlspecialchars($headmasters->headmaster_description) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Foto Saat Ini</label>
                    <div class="mb-2">
                        <img src="../../../storages/headmasters/<?= $headmasters->headmaster_photo ?>"
                            class="img-thumbnail"
                            style="max-height: 100px;">
                    </div>
                    <div class="custom-file">
                        <input type="file" name="image" class="custom-file-input" id="imageInput">
                        <label class="custom-file-label" for="imageInput">Ganti foto (opsional)</label>
                    </div>
                </div>

                <div class="d-flex justify-content-between border-top pt-3">
                    <a href="./index.php" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary btn-sm" name="tombol">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelector('#imageInput').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : "Pilih file";
        e.target.nextElementSibling.textContent = fileName;
    });
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>