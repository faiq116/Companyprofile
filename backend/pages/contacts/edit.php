<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/contacts/show.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Edit Kontak</h1>
        <a href="./index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/contacts/update.php?id=<?= $contacts->id ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $contacts->id ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Kontak</label>
                    <input type="text" name="contact" class="form-control"
                        value="<?= htmlspecialchars($contacts->contact) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Link URL</label>
                    <input type="url" name="link_url" class="form-control"
                        value="<?= htmlspecialchars($contacts->link_url) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo Saat Ini</label>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../../../storages/contacts/<?= $contacts->img ?>"
                            class="img-thumbnail me-3"
                            width="80" height="80"
                            alt="Logo Kontak">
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