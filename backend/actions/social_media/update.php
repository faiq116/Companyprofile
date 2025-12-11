<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $title = escapeString($_POST['title']);
    $link_url = escapeString($_POST['link_url']);
    $imageOld = $_FILES['icon']['tmp_name'];

    $imageNew = $social_media->icon;
    $storages = "../../../storages/headmasters/";

    //cek apakah user mengupload gambar baru
    if (!empty($_FILES['icon']['tmp_name'])) {
        $imageOld = $_FILES['icon']['tmp_name'];
        $imageNew = time() . '.png';

        //hapus gambar lama jika ada
        if (!empty($social_media->icon) && file_exists($storages . $social_media->icon)) {
            unlink($storages . $social_media->icon);
        }

        //simpan gambr baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE social_media SET title='$title', link_url='$link_url', icon='$imageNew' WHERE id='$id'";


    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/social_media/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/social_media/create.php';
                </script> 
                ";
    }
}
