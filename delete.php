<?php
session_start();
include 'db.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;

if ($role === 'viewer') {
    $log_username = mysqli_real_escape_string($conn, $username);
    $log_role = mysqli_real_escape_string($conn, $role);

    @mysqli_query($conn, "INSERT INTO activity_logs 
        (user_id, username, role, action, file_name, status)
        VALUES
        ('$user_id', '$log_username', '$log_role', 'DELETE', '-', 'DITOLAK')");

    die("
        <div style='font-family: Arial; padding: 40px;'>
            <h2>Akses Ditolak</h2>
            <p>Viewer tidak diperbolehkan menghapus file.</p>
            <a href='dashboard.php'>Kembali ke Dashboard</a>
        </div>
    ");
}

if (!isset($_GET['id'])) {
    die("
        <div style='font-family: Arial; padding: 40px;'>
            <h2>ID File Tidak Ditemukan</h2>
            <a href='dashboard.php'>Kembali ke Dashboard</a>
        </div>
    ");
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM files WHERE id = '$id' LIMIT 1");

if (!$query || mysqli_num_rows($query) === 0) {
    die("
        <div style='font-family: Arial; padding: 40px;'>
            <h2>File Tidak Ditemukan</h2>
            <a href='dashboard.php'>Kembali ke Dashboard</a>
        </div>
    ");
}

$file = mysqli_fetch_assoc($query);

if ($role === 'user' && $file['user_id'] != $user_id) {
    $log_username = mysqli_real_escape_string($conn, $username);
    $log_role = mysqli_real_escape_string($conn, $role);
    $original_name = mysqli_real_escape_string($conn, $file['original_name']);

    @mysqli_query($conn, "INSERT INTO activity_logs 
        (user_id, username, role, action, file_name, status)
        VALUES
        ('$user_id', '$log_username', '$log_role', 'DELETE', '$original_name', 'DITOLAK')");

    die("
        <div style='font-family: Arial; padding: 40px;'>
            <h2>Akses Ditolak</h2>
            <p>User hanya boleh menghapus file miliknya sendiri.</p>
            <a href='dashboard.php'>Kembali ke Dashboard</a>
        </div>
    ");
}

if (!is_dir("trash")) {
    mkdir("trash", 0777, true);
}

$oldPath = $file['file_path'];
$trashName = date("YmdHis") . "_" . basename($file['stored_name']);
$newPath = "trash/" . $trashName;

$deleteStatus = "BERHASIL";

if (file_exists($oldPath)) {
    if (!rename($oldPath, $newPath)) {
        $deleteStatus = "GAGAL";
    }
} else {
    $deleteStatus = "FILE_TIDAK_DITEMUKAN";
}

if ($deleteStatus === "BERHASIL" || $deleteStatus === "FILE_TIDAK_DITEMUKAN") {
    mysqli_query($conn, "DELETE FROM files WHERE id = '$id'");
}

$log_username = mysqli_real_escape_string($conn, $username);
$log_role = mysqli_real_escape_string($conn, $role);
$original_name = mysqli_real_escape_string($conn, $file['original_name']);

@mysqli_query($conn, "INSERT INTO activity_logs 
    (user_id, username, role, action, file_name, status)
    VALUES
    ('$user_id', '$log_username', '$log_role', 'DELETE', '$original_name', '$deleteStatus')");

header("Location: dashboard.php");
exit;
?>