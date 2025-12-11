<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $announcements_title = escapeString($_POST['announcements_title']);
    $announcements_description = escapeString($_POST['announcements_description']);
    $imageOld = $_FILES['image']['tmp_name'];

    $imageNew = $announcements->announcements_image;
    $storages = "../../../storages/announcements/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        //hapus gambar lama jika ada
        if (!empty($announcements->announcements_image) && file_exists($storages . $announcements->announcements_image)) {
            unlink($storages . $announcements->announcements_image);
        }

        //simpan gambr baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE announcements SET announcements_title='$announcements_title', announcements_description='$announcements_description', announcements_image='$imageNew' WHERE id='$id'";


    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/announcements/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/announcements/create.php';
                </script> 
                ";
    }
}
