<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    // Validasi input
    $category = isset($_POST['category']) ? strtolower(trim($_POST['category'])) : '';
    $text = isset($_POST['text']) ? trim($_POST['text']) : '';

    // Validasi data tidak kosong
    if (empty($category) || empty($text)) {
        echo "<script>alert('Semua field harus diisi!'); window.history.back();</script>";
        exit;
    }

    // Validasi kategori
    if (!in_array($category, ['visi', 'misi'])) {
        echo "<script>alert('Kategori tidak valid! Harus visi atau misi'); window.history.back();</script>";
        exit;
    }

    // Lindungi dari SQL Injection
    $category = mysqli_real_escape_string($connect, $category);
    $text = mysqli_real_escape_string($connect, $text);

    $qInsert = "INSERT INTO visi_missions (category, text) VALUES ('$category', '$text')";
    $result = mysqli_query($connect, $qInsert) or die(mysqli_error($connect));

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Ditambah');
                window.location.href='../../pages/visi_missions/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Ditambah: " . addslashes(mysqli_error($connect)) . "');
                window.history.back();
            </script>
        ";
    }
}
