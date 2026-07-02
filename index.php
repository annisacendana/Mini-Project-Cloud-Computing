<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

    <title>Cloud Storage</title>

    <style>

        body{
            font-family: Arial;
            background:#f4f4f4;
            margin:0;
        }

        header{
            background:#007bff;
            color:white;
            text-align:center;
            padding:20px;
        }

        nav{
            background:#0056b3;
            padding:10px;
            text-align:center;
        }

        nav a{
            color:white;
            text-decoration:none;
            margin:10px;
        }

        .container{
            padding:40px;
        }

        .card{
            background:white;
            padding:30px;
            width:80%;
            margin:auto;
            border-radius:10px;
        }

    </style>

</head>

<body>

<header>

    <h1>Cloud Storage Security</h1>

    <p>
        Sistem Penyimpanan File Dengan Hak Akses Pengguna
    </p>

</header>

<nav>

    <a href="index.php">Home</a>
    <a href="login.php">Login</a>
    <a href="upload.php">Upload</a>

</nav>

<div class="container">

    <div class="card">

        <h2>Selamat Datang</h2>

        <p>
            Website cloud storage dengan sistem keamanan,
            level pengguna, dan validasi upload file.
        </p>

    </div>

</div>

</body>
</html>