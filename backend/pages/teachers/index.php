<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qteachers = "SELECT * FROM teachers";
$resultTeachers = mysqli_query($connect, $qteachers) or die(mysqli_error($connect));
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Data Guru</h1>
        <a href="./create.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Guru
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Foto</th>
                            <th>Nama Guru</th>
                            <th>Jurusan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($resultTeachers) > 0): ?>
                            <?php $no = 1;
                            while ($item = $resultTeachers->fetch_object()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <img src="../../../storages/teachers/<?= $item->teachers_photo ?>"
                                            class="rounded-circle"
                                            width="60" height="60"
                                            alt="Foto Guru">
                                    </td>
                                    <td><?= htmlspecialchars($item->teachers_name) ?></td>
                                    <td><?= htmlspecialchars($item->teachers_major) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-warning"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/teachers/destroy.php?id=<?= $item->id ?>"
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
                                    <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada data guru</p>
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