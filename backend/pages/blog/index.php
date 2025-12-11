<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qblog = "SELECT * FROM blogs";
$resultBlog = mysqli_query($connect, $qblog) or die(mysqli_error($connect));
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Daftar Berita</h1>
        <a href="./create.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Buat Berita Baru
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (mysqli_num_rows($resultBlog) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Gambar</th>
                                <th>Judul</th>
                                <th>Isi</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($item = $resultBlog->fetch_object()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <img src="../../../storages/blog/<?= $item->image ?>"
                                            class="img-thumbnail"
                                            style="max-width: 120px;"
                                            alt="Gambar Berita">
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($item->title) ?></strong>
                                    </td>
                                    <td>
                                        <small><?= substr(htmlspecialchars($item->content), 0, 100) ?>...</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-warning"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/blog/destroy.php?id=<?= $item->id ?>"
                                                class="btn btn-danger"
                                                title="Hapus"
                                                onclick="return confirm('Hapus berita ini?')">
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
                    <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada berita</h5>
                    <p class="text-muted mb-4">Mulailah dengan membuat berita pertama Anda</p>
                    <a href="./create.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Buat Berita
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