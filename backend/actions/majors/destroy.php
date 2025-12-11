<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/majors/";

//Hapus gambar jika aada
if (!empty($majors->majors_image) && file_exists($storages . $majors->majors_image)) {
    unlink($storages . $majors->majors_image);
}

//hapus data
$qDelete = "DELETE FROM majors WHERE id = '$majors->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/majors/index.php';
                </script>    
            ";
} else {
    echo "
                    <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/majors/create.php';
                </script> 
                ";
}
