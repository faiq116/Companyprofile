<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qcontacts = "SELECT * FROM contacts";
$resultContacts = mysqli_query($connect, $qcontacts) or die(mysqli_error($connect));
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Daftar Kontak</h1>
        <a href="./create.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Kontak
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (mysqli_num_rows($resultContacts) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Logo</th>
                                <th>Kontak</th>
                                <th>Link</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($item = $resultContacts->fetch_object()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <img src="../../../storages/contacts/<?= $item->img ?>"
                                            class="img-thumbnail"
                                            width="60" height="60"
                                            alt="Logo Kontak">
                                    </td>
                                    <td><?= htmlspecialchars($item->contact) ?></td>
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
                                            <a href="../../actions/contacts/destroy.php?id=<?= $item->id ?>"
                                                class="btn btn-danger"
                                                title="Hapus"
                                                onclick="return confirm('Hapus kontak ini?')">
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
                    <i class="fas fa-address-book fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada kontak</h5>
                    <p class="text-muted mb-4">Mulailah dengan menambahkan kontak pertama</p>
                    <a href="./create.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Kontak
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