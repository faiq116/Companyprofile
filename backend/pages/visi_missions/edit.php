<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include '../../actions/visi_missions/show.php';
?>

<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 font-weight-bold">Edit Visi/Misi</h5>
        </div>
        <div class="card-body">
            <form action="../../actions/visi_missions/update.php?id=<?= $visi_missions['id'] ?>" method="POST">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" class="form-control form-control-sm" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="visi" <?= $visi_missions['category'] == 'visi' ? 'selected' : '' ?>>Visi</option>
                        <option value="misi" <?= $visi_missions['category'] == 'misi' ? 'selected' : '' ?>>Misi</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Isi</label>
                    <textarea name="text" class="form-control form-control-sm" rows="3" required><?= htmlspecialchars($visi_missions['text']) ?></textarea>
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

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>