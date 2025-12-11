<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $description = escapeString($_POST['description']);
    $title = escapeString($_POST['title']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";

    $storages = "../../../storages/achievements/";

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT  INTO achievements(description, title, image) 
        VALUES('$description','$title','$imageNew')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href='../../pages/achievements/index.php';
                </script>    
            ";
    } else {
        echo "
                    <script>
                    alert('Data Gagal Ditambah');
                    window.location.href='../../pages/achievements/create.php';
                </script> 
            ";
    }
}
