<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Tambah Profil Sekolah</h5>
            <a href="./index.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="../../actions/about/store.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Sekolah</label>
                            <input type="text" name="school_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Slogan Sekolah</label>
                            <input type="text" name="school_tagline" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Tahun Berdiri</label>
                            <input type="date" name="since" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Logo Sekolah</label>
                            <div class="custom-file">
                                <input type="file" name="school_logo" class="custom-file-input" id="logoInput" required>
                                <label class="custom-file-label" for="logoInput">Pilih file logo...</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Banner Sekolah</label>
                            <div class="custom-file">
                                <input type="file" name="school_banner" class="custom-file-input" id="bannerInput" required>
                                <label class="custom-file-label" for="bannerInput">Pilih file banner...</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label>Deskripsi Sekolah</label>
                    <textarea name="school_description" class="form-control" rows="5" required></textarea>
                </div>

                <div class="d-flex justify-content-end pt-3">
                    <button type="submit" class="btn btn-primary" name="tombol">
                        <i class="fas fa-save mr-1"></i> Simpan Data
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