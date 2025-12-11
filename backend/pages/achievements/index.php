<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qachievements = "SELECT * FROM achievements ORDER BY id DESC";
$resultAchievements = mysqli_query($connect, $qachievements) or die(mysqli_error($connect));
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="m-0 font-weight-bold text-primary">Daftar Prestasi</h5>
            <a href="./create.php" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Tambah Prestasi
            </a>
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($resultAchievements) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Gambar</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($item = $resultAchievements->fetch_object()): ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-center">
                                        <img src="../../../storages/achievements/<?= $item->image ?>"
                                            class="img-thumbnail"
                                            style="max-height: 80px; max-width: 120px; object-fit: cover;">
                                    </td>
                                    <td><?= htmlspecialchars($item->title) ?></td>
                                    <td><?= nl2br(substr(htmlspecialchars($item->description), 0, 100)) ?></td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-warning btn-sm"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/achievements/destroy.php?id=<?= $item->id ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus prestasi ini?')"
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
                    <i class="fas fa-trophy fa-4x text-muted mb-4"></i>
                    <h5 class="text-muted mb-3">Belum ada data prestasi</h5>
                    <p class="text-muted mb-4">Silahkan tambahkan data prestasi terlebih dahulu</p>
                    <a href="./create.php" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i> Tambah Prestasi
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