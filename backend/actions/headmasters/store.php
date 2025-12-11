<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $headmaster_name = escapeString($_POST['headmaster_name']);
    $headmaster_description = escapeString($_POST['headmaster_description']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";
    $storages = "../../../storages/headmasters/";

    
    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
       
        $qInsert = "INSERT INTO headmasters(headmaster_name, headmaster_description, headmaster_photo) 
                    VALUES('$headmaster_name', '$headmaster_description', '$imageNew')";

       
        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));

        
        echo "
            <script>
                alert('Data Berhasil Ditambah');
                window.location.href='../../pages/headmasters/index.php';
            </script>    
        ";
    } else {
        
        echo "
            <script>
                alert('Data Gagal Ditambah');
                window.location.href='../../pages/headmasters/create.php';
            </script> 
        ";
    }
}
