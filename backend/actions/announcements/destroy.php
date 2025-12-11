<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/announcements/";

//Hapus gambar jika aada
if (!empty($announcements->announcements_image) && file_exists($storages . $announcements->announcements_image)) {
    unlink($storages . $announcements->announcements_image);
}

//hapus data
$qDelete = "DELETE FROM announcements WHERE id = '$announcements->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/announcements/index.php';
                </script>    
            ";
} else {
    echo "
                    <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/announcements/create.php';
                </script> 
                ";
}
