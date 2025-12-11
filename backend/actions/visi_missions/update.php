<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $category = escapeString($_POST['category']);
    $text = escapeString($_POST['text']);

    // Lindungi dari SQL Injection
    $category = mysqli_real_escape_string($connect, $category);
    $text = mysqli_real_escape_string($connect, $text);
    $id = mysqli_real_escape_string($connect, $visi_missions['id']);

    $qUpdate = "UPDATE visi_missions SET category='$category', text='$text' WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Diedit');
                window.location.href='../../pages/visi_missions/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Diedit: " . addslashes(mysqli_error($connect)) . "');
                window.history.back();
            </script>
        ";
    }
}
