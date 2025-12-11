<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $description = escapeString($_POST['description']);
    $imageOld = $_FILES['image']['tmp_name'];

    $imageNew = $galleries->image;
    $storages = "../../../storages/galleries/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        //hapus gambar lama jika ada
        if (!empty($galleries->image) && file_exists($storages . $galleries->image)) {
            unlink($storages . $galleries->image);
        }

        //simpan gambr baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE galleries SET description='$description', image='$imageNew' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/galleries/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/galleries/create.php';
                </script> 
                ";
    }
}
