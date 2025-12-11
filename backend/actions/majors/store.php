<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $majors_name = escapeString($_POST['majors_name']);
    $majors_description = escapeString($_POST['majors_description']);
    $head = escapeString($_POST['head']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";
    $storages = "../../../storages/majors/";

    
    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
       
        $qInsert = "INSERT INTO majors(majors_name, majors_description, head, majors_image) 
                    VALUES('$majors_name', '$majors_description', '$head', '$imageNew')";

       
        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));

        
        echo "
            <script>
                alert('Data Berhasil Ditambah');
                window.location.href='../../pages/majors/index.php';
            </script>    
        ";
    } else {
        
        echo "
            <script>
                alert('Data Gagal Ditambah');
                window.location.href='../../pages/majors/create.php';
            </script> 
        ";
    }
}
