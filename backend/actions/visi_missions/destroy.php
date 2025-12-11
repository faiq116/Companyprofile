<?php
include '../../app.php';
include './show.php';

// Validasi ID
if (empty($visi_missions['id'])) {
    echo "
        <script>
            alert('ID tidak valid');
            window.location.href='../../pages/visi_missions/index.php';
        </script>    
    ";
    exit;
}

// Hapus data
$qDelete = "DELETE FROM visi_missions WHERE id = '" . mysqli_real_escape_string($connect, $visi_missions['id']) . "'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// Cek apakah data berhasil dihapus atau tidak
if ($result) {
    echo "
        <script>
            alert('Data Berhasil Dihapus');
            window.location.href='../../pages/visi_missions/index.php';
        </script>    
    ";
} else {
    echo "
        <script>
            alert('Data Gagal Dihapus: " . addslashes(mysqli_error($connect)) . "');
            window.location.href='../../pages/visi_missions/index.php';
        </script> 
    ";
}
