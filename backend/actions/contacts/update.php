<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $contact = escapeString($_POST['contact']);
    $link_url = escapeString($_POST['link_url']);
    $imageOld = $_FILES['image']['tmp_name'];

    $imageNew = $contacts->img;
    $storages = "../../../storages/contacts/";

    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        if (!empty($contacts->img) && file_exists($storages . $contacts->img)) {
            unlink($storages . $contacts->img);
        }

        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE contacts SET contact='$contact', link_url='$link_url', img='$imageNew' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/contacts/index.php';
                </script>    
            ";
    } else {
        echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/contacts/create.php';
                </script> 
                ";
    }
}
