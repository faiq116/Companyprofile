<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $school_name = escapeString($_POST['school_name']);
    $school_tagline = escapeString($_POST['school_tagline']);
    $school_description = escapeString($_POST['school_description']);
    $since = escapeString($_POST['since']);
    $alamat = escapeString($_POST['alamat']);

    $bannerOld = $_FILES['school_banner']['tmp_name'];
    $bannerName = uniqid() . "_banner.png";
    $bannerPath = "../../../storages/about/" . $bannerName;

    $logoOld = $_FILES['school_logo']['tmp_name'];
    $logoName = uniqid() . "_logo.png";
    $logoPath = "../../../storages/about/" . $logoName;

    if (move_uploaded_file($bannerOld, $bannerPath) && move_uploaded_file($logoOld, $logoPath)) {
        $qInsert = "INSERT INTO abouts(school_name, school_tagline, school_description, since, alamat, school_banner, school_logo) 
            VALUES('$school_name', '$school_tagline', '$school_description', '$since', '$alamat', '$bannerName', '$logoName')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
            echo "<script>alert('Data Berhasil Ditambah'); window.location.href='../../pages/about/index.php';</script>";
        } else {
            echo "Query error: " . mysqli_error($connect);
        }
    } else {
        echo "<script>alert('Data Gagal Ditambah'); window.location.href='../../pages/about/create.php';</script>";
    }

