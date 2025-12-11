<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $headmaster_name = escapeString($_POST['headmaster_name']);
    $headmaster_description = escapeString($_POST['headmaster_description']);
    $imageOld = $_FILES['image']['tmp_name'];

    $imageNew = $headmasters->headmaster_photo;
    $storages = "../../../storages/headmasters/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        //hapus gambar lama jika ada
        if (!empty($headmasters->headmaster_photo) && file_exists($storages . $headmasters->headmaster_photo)) {
            unlink($storages . $headmasters->headmaster_photo);
        }

        //simpan gambr baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE headmasters SET headmaster_name='$headmaster_name', headmaster_description='$headmaster_description', headmaster_photo='$imageNew' WHERE id='$id'";


    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/headmasters/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/headmasters/create.php';
                </script> 
                ";
    }
}
