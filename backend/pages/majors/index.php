<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qmajors = "SELECT * FROM majors";
$resultMajors = mysqli_query($connect, $qmajors) or die(mysqli_error($connect));
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Data Jurusan</h1>
        <a href="./create.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Jurusan
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Logo</th>
                            <th>Nama Jurusan</th>
                            <th>Kepala Jurusan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($resultMajors) > 0): ?>
                            <?php $no = 1;
                            while ($item = $resultMajors->fetch_object()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <img src="../../../storages/majors/<?= $item->majors_image ?>"
                                            class="rounded"
                                            width="80" height="80"
                                            alt="Logo Jurusan">
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($item->majors_name) ?></strong>
                                        <p class="text-muted small mb-0"><?= substr(htmlspecialchars($item->majors_description), 0, 50) ?>...</p>
                                    </td>
                                    <td><?= htmlspecialchars($item->head) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-warning"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/majors/destroy.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-danger"
                                                title="Hapus"
                                                onclick="return confirm('Hapus data ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php $no++;
                            endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada data jurusan</p>
                                    <a href="./create.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i> Tambah Jurusan
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>