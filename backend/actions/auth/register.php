<?php
include '../../app.php';

// Mengecek apakah form dikirim dengan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Membersihkan input dan hashing password
    $name = htmlentities($_POST['username']);
    $email = htmlentities($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $qCheckEmail = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($connect, $qCheckEmail);

    if (mysqli_num_rows($result) > 0) {
        echo "
            <script>
                alert('Email sudah terdaftar. Silakan gunakan email lain.');
                window.location.href='../../pages/auth/register.php';
            </script>    
        ";
        exit();
    }

    // Query insert disesuaikan dengan struktur database
    $qInsert = "INSERT INTO users(name, email, password) VALUES('$name', '$email', '$password')";

    if (mysqli_query($connect, $qInsert)) {
        echo "
            <script>
                alert('Akun Berhasil Dibuat');
                window.location.href='../../pages/auth/login.php';
            </script>    
        ";
    } else {
        // Cek jika error disebabkan oleh constraint unique
        if (mysqli_errno($connect) == 1062) {
            echo "
                <script>
                    alert('Email sudah terdaftar. Silakan gunakan email lain.');
                    window.location.href='../../pages/auth/register.php';
                </script> 
            ";
        } else {
            echo "
                <script>
                    alert('Akun Gagal Dibuat : " . addslashes(mysqli_error($connect)) . "');
                    window.location.href='../../pages/auth/register.php';
                </script> 
            ";
        }
    }
}
