<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/about/";

//Hapus gambar jika aada
if (!empty($about->school_logo) && file_exists($storages . $about->school_logo))
    unlink($storages . $about->school_logo);

if (!empty($about->school_banner) && file_exists($storages . $about->school_banner)) {
    unlink($storages . $about->school_banner);
}

//hapus data
$qDelete = "DELETE FROM abouts WHERE id = '$about->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/about/index.php';
                </script>    
            ";
} else {
    echo "
                    <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/about/create.php';
                </script> 
                ";
}
