<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qsocial_media = "SELECT * FROM social_media";
$resultSocial_media = mysqli_query($connect, $qsocial_media) or die(mysqli_error($connect));
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Media Sosial</h1>
        <a href="./create.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Media Sosial
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (mysqli_num_rows($resultSocial_media) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Icon</th>
                                <th>Nama Platform</th>
                                <th>Link</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($item = $resultSocial_media->fetch_object()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <img src="../../../storages/social_media/<?= $item->icon ?>"
                                            class="img-thumbnail"
                                            width="60" height="60"
                                            alt="Icon <?= htmlspecialchars($item->title) ?>">
                                    </td>
                                    <td><?= htmlspecialchars($item->title) ?></td>
                                    <td>
                                        <a href="<?= htmlspecialchars($item->link_url) ?>" target="_blank" class="text-truncate d-inline-block" style="max-width: 200px;">
                                            <?= htmlspecialchars($item->link_url) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-warning"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/social_media/destroy.php?id=<?= $item->id ?>"
                                                class="btn btn-danger"
                                                title="Hapus"
                                                onclick="return confirm('Hapus media sosial ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php $no++;
                            endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-share-alt fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada media sosial</h5>
                    <p class="text-muted mb-4">Mulailah dengan menambahkan media sosial pertama</p>
                    <a href="./create.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Media Sosial
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>