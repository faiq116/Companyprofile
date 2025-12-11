<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/contacts/";

if (!empty($contacts->img) && file_exists($storages . $contacts->img)) {
    unlink($storages . $contacts->img);
}

$qDelete = "DELETE FROM contacts WHERE id = '$contacts->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

if ($result) {
    echo "
            <script>
                alert('Data Berhasil Dihapus');
                window.location.href='../../pages/contacts/index.php';
            </script>    
        ";
} else {
    echo "
            <script>
                alert('Data Gagal Dihapus');
                window.location.href='../../pages/contacts/create.php';
            </script> 
            ";
}
