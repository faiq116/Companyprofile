<?php
include '../../app.php';
include './show.php';

//hapus data
$qDelete = "DELETE FROM message WHERE id = '$message->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/message/index.php';
                </script>    
            ";
}
