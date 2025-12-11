<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qMessage = "SELECT * FROM message";
$result = mysqli_query($connect, $qMessage) or die(mysqli_error($connect));
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Daftar Pesan</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Nama</th>
                                <th width="20%">Email</th>
                                <th>Pesan</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($item = $result->fetch_object()): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td><?= htmlspecialchars($item->name) ?></td>
                                    <td>
                                        <a href="mailto:<?= htmlspecialchars($item->email) ?>">
                                            <?= htmlspecialchars($item->email) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="message-preview">
                                            <?= nl2br(htmlspecialchars(substr($item->message, 0, 100))) ?>
                                            <?= strlen($item->message) > 100 ? '...' : '' ?>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="../../actions/message/destroy.php?id=<?= $item->id ?>"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus"
                                            onclick="return confirm('Hapus pesan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php $no++;
                            endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-envelope fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada pesan</h5>
                    <p class="text-muted">Tidak ada pesan yang tersimpan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .message-preview {
        max-height: 60px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>