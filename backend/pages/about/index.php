<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qAbout = "SELECT * FROM abouts";
$result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="m-0 font-weight-bold text-primary">Profil Sekolah</h5>
            <a href="./create.php" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Data
            </a>
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Logo</th>
                                <th>Nama Sekolah</th>
                                <th>Slogan</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($item = $result->fetch_object()): ?>
                                <tr>
                                    <td class="text-center"><?= $no ?></td>
                                    <td class="text-center">
                                        <img src="../../../storages/about/<?= $item->school_logo ?>"
                                            alt="Logo Sekolah"
                                            class="rounded"
                                            width="60" height="60">
                                    </td>
                                    <td><?= htmlspecialchars($item->school_name) ?></td>
                                    <td><?= htmlspecialchars($item->school_tagline) ?></td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="./detail.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-info btn-sm"
                                                title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="./edit.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-warning btn-sm"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../../actions/about/destroy.php?id=<?= $item->id ?>"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Hapus"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                    <i class="fas fa-school fa-4x text-muted mb-4"></i>
                    <h5 class="text-muted mb-3">Belum ada data sekolah</h5>
                    <p class="text-muted mb-4">Silahkan tambahkan data sekolah terlebih dahulu</p>
                    <a href="./create.php" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i> Tambah Data Sekolah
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