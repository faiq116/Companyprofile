<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/teachers/";

//Hapus gambar jika aada
if (!empty($teachers->teachers_photo) && file_exists($storages . $teachers->teachers_photo)) {
    unlink($storages . $teachers->teachers_photo);
}

//hapus data
$qDelete = "DELETE FROM teachers WHERE id = '$teachers->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/teachers/index.php';
                </script>    
            ";
} else {
    echo "
                    <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/teachers/create.php';
                </script> 
                ";
}
