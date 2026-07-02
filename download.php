<?php
session_start();
include 'db.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID file tidak ditemukan. <br><a href='dashboard.php'>Kembali ke Dashboard</a>");
}

$id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];
$username = mysqli_real_escape_string($conn, $_SESSION['username']);
$role = mysqli_real_escape_string($conn, $_SESSION['role']);

$query = mysqli_query($conn, "SELECT * FROM files WHERE id = '$id' LIMIT 1");

if (!$query || mysqli_num_rows($query) === 0) {
    die("File tidak ditemukan. <br><a href='dashboard.php'>Kembali ke Dashboard</a>");
}

$file = mysqli_fetch_assoc($query);

$original_name = mysqli_real_escape_string($conn, $file['original_name']);

// User biasa hanya boleh download file sendiri
if ($_SESSION['role'] === 'user' && $file['user_id'] != $user_id) {
    @mysqli_query($conn, "INSERT INTO activity_logs 
        (user_id, username, role, action, file_name, status)
        VALUES
        ('$user_id', '$username', '$role', 'DOWNLOAD', '$original_name', 'DITOLAK')");

    die("Akses ditolak. User hanya boleh download file milik sendiri. <br><a href='dashboard.php'>Kembali ke Dashboard</a>");
}

// Viewer boleh download terbatas dari daftar yang terlihat
// Admin boleh download semua file

$filePath = $file['file_path'];

if (!file_exists($filePath)) {
    @mysqli_query($conn, "INSERT INTO activity_logs 
        (user_id, username, role, action, file_name, status)
        VALUES
        ('$user_id', '$username', '$role', 'DOWNLOAD', '$original_name', 'GAGAL')");

    die("File fisik tidak ditemukan di server. <br><a href='dashboard.php'>Kembali ke Dashboard</a>");
}

@mysqli_query($conn, "INSERT INTO activity_logs 
    (user_id, username, role, action, file_name, status)
    VALUES
    ('$user_id', '$username', '$role', 'DOWNLOAD', '$original_name', 'BERHASIL')");

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file['original_name']) . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: must-revalidate');
header('Pragma: public');

readfile($filePath);
exit;
?>