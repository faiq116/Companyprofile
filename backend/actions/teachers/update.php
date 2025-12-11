<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $teachers_name = escapeString($_POST['teachers_name']);
    $teachers_major = escapeString($_POST['teachers_major']);
    $imageOld = $_FILES['image']['tmp_name'];

    $imageNew = $teachers->teachers_photo;
    $storages = "../../../storages/teachers/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        //hapus gambar lama jika ada
        if (!empty($teachers->teachers_photo) && file_exists($storages . $teachers->teachers_photo)) {
            unlink($storages . $teachers->teachers_photo);
        }

        //simpan gambr baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE teachers SET teachers_name='$teachers_name', teachers_major='$teachers_major', teachers_photo='$imageNew' WHERE id='$id'";


    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/teachers/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/teachers/create.php';
                </script> 
                ";
    }
}
