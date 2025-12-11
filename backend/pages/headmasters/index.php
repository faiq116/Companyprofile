<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qheadmasters = "SELECT * FROM headmasters";
$resultHeadmasters = mysqli_query($connect, $qheadmasters) or die(mysqli_error($connect));
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="m-0 font-weight-bold">Data Kepala Sekolah</h5>
            <a href="./create.php" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Tambah
            </a>
        </div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($resultHeadmasters) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Foto</th>
                                <th>Nama</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($item = $resultHeadmasters->fetch_object()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <img src="../../../storages/headmasters/<?= $item->headmaster_photo ?>"
                                            class="img-thumbnail"
                                            style="max-height: 60px;">
                                    </td>
                                    <td><?= htmlspecialchars($item->headmaster_name) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="./detail.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-info"
                                                title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-warning"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/headmasters/destroy.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-danger"
                                                onclick="return confirm('Hapus data ini?')"
                                                title="Hapus">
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
                    <i class="fas fa-user-tie fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada data kepala sekolah</p>
                    <a href="./create.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-1"></i> Tambah Data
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