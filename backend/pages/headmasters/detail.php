<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/headmasters/show.php';
?>

<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 font-weight-bold">Detail Kepala Sekolah</h5>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Nama Kepala Sekolah</label>
                <input type="text" name="headmaster_name" class="form-control form-control-sm"
                    value="<?= htmlspecialchars($headmasters->headmaster_name) ?>" disabled>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="headmaster_description" class="form-control form-control-sm" rows="3" disabled><?= htmlspecialchars($headmasters->headmaster_description) ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto Kepala Sekolah</label><br>
                <img src="../../../storages/headmasters/<?= $headmasters->headmaster_photo ?>"
                    alt="Foto Kepala Sekolah"
                    class="img-thumbnail"
                    style="max-width: 200px;"
                    disabled>
            </div>

            <div class="d-flex justify-content-between border-top pt-3">
                <a href="./index.php" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>