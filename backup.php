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

if ($role !== 'admin') {
    $log_username = mysqli_real_escape_string($conn, $username);
    $log_role = mysqli_real_escape_string($conn, $role);

    @mysqli_query($conn, "INSERT INTO activity_logs 
        (user_id, username, role, action, file_name, status)
        VALUES
        ('$user_id', '$log_username', '$log_role', 'BACKUP', '-', 'DITOLAK')");

    die("
        <div style='font-family: Arial; padding: 40px;'>
            <h2>Akses Ditolak</h2>
            <p>Hanya admin yang dapat melakukan backup.</p>
            <a href='dashboard.php'>Kembali ke Dashboard</a>
        </div>
    ");
}

if (!is_dir("backup")) {
    mkdir("backup", 0777, true);
}

$date = date("Ymd_His");
$sqlFile = "backup/database_backup_$date.sql";
$zipFile = "backup/project_backup_$date.zip";

/* =========================
   BACKUP DATABASE
========================= */

$tables = ['users', 'files', 'activity_logs'];
$sqlContent = "-- Backup Database Cloud Storage\n";
$sqlContent .= "-- Tanggal: " . date("Y-m-d H:i:s") . "\n\n";

foreach ($tables as $table) {
    $result = mysqli_query($conn, "SELECT * FROM $table");

    if ($result) {
        $sqlContent .= "\n-- Data tabel: $table\n";

        while ($row = mysqli_fetch_assoc($result)) {
            $columns = array_keys($row);
            $values = [];

            foreach ($row as $value) {
                if ($value === null) {
                    $values[] = "NULL";
                } else {
                    $values[] = "'" . mysqli_real_escape_string($conn, $value) . "'";
                }
            }

            $sqlContent .= "INSERT INTO `$table` (`" . implode("`, `", $columns) . "`) VALUES (" . implode(", ", $values) . ");\n";
        }
    }
}

file_put_contents($sqlFile, $sqlContent);

/* =========================
   BACKUP SOURCE CODE + FOLDER
========================= */

$backupStatus = "BERHASIL";
$message = "";

if (!class_exists('ZipArchive')) {
    $backupStatus = "GAGAL";
    $message = "ZipArchive belum aktif di PHP. Backup database berhasil dibuat, tetapi ZIP project gagal dibuat.";
} else {
    $zip = new ZipArchive();

    if ($zip->open($zipFile, ZipArchive::CREATE) === TRUE) {
        $items = [
            'index.php',
            'login.php',
            'dashboard.php',
            'upload.php',
            'download.php',
            'delete.php',
            'log.php',
            'backup.php',
            'logout.php',
            'db.php',
            $sqlFile
        ];

        foreach ($items as $item) {
            if (file_exists($item)) {
                $zip->addFile($item, $item);
            }
        }

        $folders = ['uploads', 'trash', 'config'];

        foreach ($folders as $folder) {
            if (is_dir($folder)) {
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($folder, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );

                foreach ($files as $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $relativePath = $folder . "/" . substr($filePath, strlen(realpath($folder)) + 1);
                        $zip->addFile($filePath, $relativePath);
                    }
                }
            }
        }

        $zip->close();
        $message = "Backup project dan database berhasil dibuat.";
    } else {
        $backupStatus = "GAGAL";
        $message = "Gagal membuat file ZIP backup.";
    }
}

$log_username = mysqli_real_escape_string($conn, $username);
$log_role = mysqli_real_escape_string($conn, $role);
$log_file = mysqli_real_escape_string($conn, $zipFile);

@mysqli_query($conn, "INSERT INTO activity_logs 
    (user_id, username, role, action, file_name, status)
    VALUES
    ('$user_id', '$log_username', '$log_role', 'BACKUP', '$log_file', '$backupStatus')");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Backup Project - Cloud Storage</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f4f7;
        }

        .header {
            background: #0d83f2;
            color: white;
            text-align: center;
            padding: 35px 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 32px;
        }

        .header p {
            margin-top: 12px;
            font-size: 16px;
        }

        .nav {
            background: #075eb5;
            text-align: center;
            padding: 12px;
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 16px;
        }

        .container {
            width: 800px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .box {
            background: #f1f7ff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background: #0d83f2;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            margin-right: 8px;
            margin-bottom: 8px;
        }

        .btn:hover {
            background: #075eb5;
        }

        .logout {
            background: #d62828 !important;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Backup Project</h1>
    <p>Backup Source Code, Uploads, Trash, Config, dan Database</p>
</div>

<div class="nav">
    <a href="index.php">Home</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="upload.php">Upload</a>
    <a href="log.php">Audit Log</a>
    <a href="backup.php">Backup</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Hasil Backup</h2>

    <?php if ($backupStatus === "BERHASIL") { ?>
        <div class="success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } else { ?>
        <div class="error">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="box">
        <p><b>Database Backup:</b></p>
        <p><?php echo htmlspecialchars($sqlFile); ?></p>

        <p><b>Project Backup:</b></p>
        <p><?php echo htmlspecialchars($zipFile); ?></p>
    </div>

    <?php if (file_exists($sqlFile)) { ?>
        <a class="btn" href="<?php echo $sqlFile; ?>">Download Database Backup</a>
    <?php } ?>

    <?php if (file_exists($zipFile)) { ?>
        <a class="btn" href="<?php echo $zipFile; ?>">Download Project Backup ZIP</a>
    <?php } ?>

    <a class="btn" href="dashboard.php">Kembali ke Dashboard</a>
    <a class="btn logout" href="logout.php">Logout</a>
</div>

</body>
</html>