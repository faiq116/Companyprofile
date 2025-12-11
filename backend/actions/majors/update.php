<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $majors_name = escapeString($_POST['majors_name']);
    $majors_description = escapeString($_POST['majors_description']);
    $head = escapeString($_POST['head']);
    $imageOld = $_FILES['image']['tmp_name'];

    $imageNew = $majors->majors_image;
    $storages = "../../../storages/majors/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        //hapus gambar lama jika ada
        if (!empty($majors->majors_image) && file_exists($storages . $majors->majors_image)) {
            unlink($storages . $majors->majors_image);
        }

        //simpan gambr baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE majors SET majors_name='$majors_name', majors_description='$majors_description', head='$head', majors_image='$imageNew' WHERE id='$id'";


    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/majors/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/majors/create.php';
                </script> 
                ";
    }
}
