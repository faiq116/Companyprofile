<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $link_url = escapeString($_POST['link_url']);
    $contact = escapeString($_POST['contact']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";

    $storages = "../../../storages/contacts/";

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO contacts(link_url, contact, img) 
                    VALUES('$link_url', '$contact', '$imageNew')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href='../../pages/contacts/index.php';
                </script>    
            ";
    } else {
        echo "
                <script>
                    alert('Data Gagal Ditambah');
                    window.location.href='../../pages/contacts/create.php';
                </script> 
            ";
    }
}
