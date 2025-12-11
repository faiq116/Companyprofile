<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qVisiMisi = "SELECT * FROM visi_missions ORDER BY category";
$result = mysqli_query($connect, $qVisiMisi) or die(mysqli_error($connect));
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="m-0 font-weight-bold">Visi & Misi</h5>
            <a href="./create.php" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Tambah
            </a>
        </div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Kategori</th>
                                <th>Isi</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($item = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td><?= ucfirst($item['category']) ?></td>
                                    <td><?= nl2br(htmlspecialchars($item['text'])) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="./edit.php?id=<?= $item['id'] ?>"
                                                class="btn btn-outline-warning"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/visi_missions/destroy.php?id=<?= $item['id'] ?>"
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
                    <i class="fas fa-info-circle fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada data visi/misi</p>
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