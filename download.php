<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(isset($_GET['file'])){

    $file = basename($_GET['file']);

    $filePath = "uploads/" . $file;

    if(file_exists($filePath)){

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header(
            'Content-Disposition: attachment; filename="' .
            basename($filePath) . '"'
        );

        header('Content-Length: ' . filesize($filePath));

        readfile($filePath);

        exit;
    }
}

echo "File tidak ditemukan";

?>