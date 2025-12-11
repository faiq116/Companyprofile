<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/social_media/show.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Edit Media Sosial</h1>
        <a href="./index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="../../actions/social_media/update.php?id=<?= $social_media->id ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $social_media->id ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Platform</label>
                    <input type="text" name="title" class="form-control"
                        value="<?= htmlspecialchars($social_media->title) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Link URL</label>
                    <input type="url" name="link_url" class="form-control"
                        value="<?= htmlspecialchars($social_media->link_url) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon Saat Ini</label>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../../../storages/social_media/<?= $social_media->icon ?>"
                            class="img-thumbnail me-3"
                            width="80" height="80"
                            alt="Icon <?= htmlspecialchars($social_media->title) ?>">
                        <div class="custom-file">
                            <input type="file" name="icon" class="form-control" id="iconInput">
                        </div>
                    </div>
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah icon</small>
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