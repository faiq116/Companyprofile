<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qTestimonials = "SELECT * FROM testimonials";
$resultTestimonials = mysqli_query($connect, $qTestimonials) or die(mysqli_error($connect));
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Data Testimoni</h1>
        <a href="./create.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Testimoni
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Foto</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Pesan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($resultTestimonials) > 0): ?>
                            <?php $no = 1;
                            while ($item = $resultTestimonials->fetch_object()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <img src="../../../storages/testimonials/<?= $item->image ?>"
                                            class="rounded-circle"
                                            width="80" height="80"
                                            alt="Foto Testimoni">
                                    </td>
                                    <td><?= htmlspecialchars($item->name) ?></td>
                                    <td><?= htmlspecialchars($item->status) ?></td>
                                    <td><?= substr(htmlspecialchars($item->message), 0, 50) ?>...</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-warning"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/testimonials/destroy.php?id=<?= $item->id ?>"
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
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-comment fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada data testimoni</p>
                                    <a href="./create.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i> Tambah Testimoni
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