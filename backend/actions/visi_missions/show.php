<?php
if (!isset($_GET['id'])) {
    echo "
        <script>
            alert('Tidak bisa memilih ID ini');
            window.location.href = '../../pages/visi_missions/index.php'
        </script>
        ";
    exit;
}

$id = $_GET['id'];

// Lindungi dari SQL Injection
$id = mysqli_real_escape_string($connect, $id);

$qSelect = "SELECT * FROM visi_missions WHERE id = '$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$visi_missions = mysqli_fetch_assoc($result);
if (!$visi_missions) {
    echo "
        <script>
            alert('Data tidak ditemukan');
            window.location.href = '../../pages/visi_missions/index.php'
        </script>
        ";
    exit;
}
