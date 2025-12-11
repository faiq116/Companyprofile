<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/headmasters/";

//Hapus gambar jika aada
if (!empty($headmasters->headmaster_photo) && file_exists($storages . $headmasters->headmaster_photo)) {
    unlink($storages . $headmasters->headmaster_photo);
}

//hapus data
$qDelete = "DELETE FROM headmasters WHERE id = '$headmasters->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/headmasters/index.php';
                </script>    
            ";
} else {
    echo "
                    <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/headmasters/create.php';
                </script> 
                ";
}
