<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $title = escapeString($_POST['title']);
    $link_url = escapeString($_POST['link_url']);
    $imageOld = $_FILES['icon']['tmp_name'];
    $imageNew = time() . ".png";
    $storages = "../../../storages/social_media/";

    
    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
       
        $qInsert = "INSERT INTO social_media(title, link_url, icon) 
                    VALUES('$title', '$link_url', '$imageNew')";

       
        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));

        
        echo "
            <script>
                alert('Data Berhasil Ditambah');
                window.location.href='../../pages/social_media/index.php';
            </script>    
        ";
    } else {
        
        echo "
            <script>
                alert('Data Gagal Ditambah');
                window.location.href='../../pages/social_media/create.php';
            </script> 
        ";
    }
}
