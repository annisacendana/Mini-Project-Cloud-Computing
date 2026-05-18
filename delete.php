<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

if($user['role'] == 'viewer'){
    die("Viewer tidak boleh hapus file");
}

if(isset($_GET['file'])){

    $file = basename($_GET['file']);

    $filePath = "uploads/" . $file;

    if(file_exists($filePath)){

        unlink($filePath);

    }
}

header("Location: index.php");
exit;

?>