<?php
session_start();
include '../../app.php';

// Mengecek apakah user sudah login 
if (!isset($_SESSION['email'])) {
    echo "
      <script>
          alert('Anda Harus Login Dahulu');
          window.location.href='../auth/login.php';
      </script>    
    ";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Admin SMKN 1 Sanden</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="../../admin.tamplate/img/SMK logo.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../../admin.tamplate/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="../../admin.tamplate/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../../admin.tamplate/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="../../admin.tamplate/css/style.css" rel="stylesheet">
</head>

<style>
    .primary-light {
        background-color: #e3f2fd;
    }

    .success-light {
        background-color: #e8f5e9;
    }

    .info-light {
        background-color: #e1f5fe;
    }

    .warning-light {
        background-color: #fff8e1;
    }

    .access-card {
        transition: all 0.3s ease;
        border-radius: 10px;
    }

    .access-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .welcome-box {
        border-left: 4px solid #2196F3;
        background: linear-gradient(to right, #f8f9fa, #ffffff);
    }
</style>