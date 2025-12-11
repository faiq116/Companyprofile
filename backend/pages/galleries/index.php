<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qgalleries = "SELECT * FROM galleries";
$resultGalleries = mysqli_query($connect, $qgalleries) or die(mysqli_error($connect));
?>

<main>
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mt-4">Galeri Foto</h1>
            <a href="./create.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Foto
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <?php if (mysqli_num_rows($resultGalleries) > 0): ?>
                    <div class="row">
                        <?php while ($item = $resultGalleries->fetch_object()): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <img src="../../../storages/galleries/<?= $item->image ?>"
                                        class="card-img-top"
                                        alt="Galeri Foto"
                                        style="height: 200px; object-fit: cover;">
                                    <div class="card-body">
                                        <p class="card-text"><?= substr(strip_tags($item->description), 0, 100) ?></p>
                                    </div>
                                    <div class="card-footer bg-white">
                                        <div class="btn-group btn-group-sm">
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/galleries/destroy.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-danger"
                                                onclick="return confirm('Hapus foto ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        Belum ada foto di galeri. Silakan tambahkan foto baru.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>