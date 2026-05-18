<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

if($user['role'] == 'viewer'){
    die("Viewer tidak boleh upload file");
}

$uploadDir = "uploads/";

if(!is_dir($uploadDir)){
    mkdir($uploadDir, 0777, true);
}

if(isset($_FILES['fileToUpload'])){

    $file = $_FILES['fileToUpload'];

    $originalName = basename($file['name']);

    $extension = strtolower(
        pathinfo($originalName, PATHINFO_EXTENSION)
    );

    $allowed = [
        'jpg',
        'jpeg',
        'png',
        'pdf',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'zip',
        'txt'
    ];

    if(!in_array($extension, $allowed)){
        die("Format file tidak diizinkan");
    }

    if($file['size'] > 10 * 1024 * 1024){
        die("Ukuran file maksimal 10MB");
    }

    $safeName =
        time() . "_" .
        preg_replace("/[^a-zA-Z0-9._-]/", "_", $originalName);

    $targetFile = $uploadDir . $safeName;

    if(move_uploaded_file($file['tmp_name'], $targetFile)){

        header("Location: index.php");
        exit;

    } else {

        echo "Upload gagal";
    }
}
?>