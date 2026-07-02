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
        ('$user_id', '$log_username', '$log_role', 'UPLOAD', '-', 'DITOLAK')");

    die("
        <div style='font-family:Arial; padding:40px;'>
            <h2>Akses Ditolak</h2>
            <p>Viewer tidak diperbolehkan melakukan upload file.</p>
            <a href='dashboard.php'>Kembali ke Dashboard</a>
        </div>
    ");
}

$message = "";
$message_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        $message = "File gagal diupload. Silakan pilih file yang valid.";
        $message_type = "error";
    } else {
        $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'zip', 'txt'];
        $maxSize = 5 * 1024 * 1024; // 5 MB

        $originalName = $_FILES['file']['name'];
        $tmpName = $_FILES['file']['tmp_name'];
        $fileSize = $_FILES['file']['size'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $message = "Jenis file tidak diizinkan. Gunakan PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, PNG, ZIP, atau TXT.";
            $message_type = "error";
        } elseif ($fileSize > $maxSize) {
            $message = "Ukuran file terlalu besar. Maksimal ukuran file adalah 5 MB.";
            $message_type = "error";
        } else {
            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }

            $storedName = date("YmdHis") . "_" . uniqid() . "." . $ext;
            $filePath = "uploads/" . $storedName;

            if (move_uploaded_file($tmpName, $filePath)) {
                $original_safe = mysqli_real_escape_string($conn, $originalName);
                $stored_safe = mysqli_real_escape_string($conn, $storedName);
                $path_safe = mysqli_real_escape_string($conn, $filePath);
                $log_username = mysqli_real_escape_string($conn, $username);
                $log_role = mysqli_real_escape_string($conn, $role);

                $insert = mysqli_query($conn, "INSERT INTO files 
                    (user_id, original_name, stored_name, file_path, file_size) 
                    VALUES 
                    ('$user_id', '$original_safe', '$stored_safe', '$path_safe', '$fileSize')");

                if ($insert) {
                    @mysqli_query($conn, "INSERT INTO activity_logs 
                        (user_id, username, role, action, file_name, status) 
                        VALUES 
                        ('$user_id', '$log_username', '$log_role', 'UPLOAD', '$original_safe', 'BERHASIL')");

                    $message = "File berhasil diupload.";
                    $message_type = "success";
                } else {
                    $message = "File berhasil masuk folder uploads, tetapi gagal tersimpan ke database: " . mysqli_error($conn);
                    $message_type = "error";
                }
            } else {
                $message = "Gagal memindahkan file ke folder uploads.";
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload File - Cloud Storage</title>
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
            width: 650px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
            text-align: center;
        }

        .user-info {
            background: #f1f7ff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .upload-box {
            border: 2px dashed #0d83f2;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            background: #f8fbff;
        }

        input[type="file"] {
            width: 100%;
            padding: 12px;
            background: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        button {
            background: #0d83f2;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #075eb5;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .error {
            background: #f8d7da;
            color: #842029;
        }

        .note {
            margin-top: 25px;
            background: #fff8e1;
            padding: 15px;
            border-radius: 10px;
            font-size: 14px;
        }

        .menu {
            text-align: center;
            margin-top: 25px;
        }

        .menu a {
            display: inline-block;
            background: #0d83f2;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            margin: 5px;
        }

        .logout {
            background: #d62828 !important;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Upload File</h1>
    <p>Cloud Storage Security - Penyimpanan File Dengan Hak Akses Pengguna</p>
</div>

<div class="nav">
    <a href="index.php">Home</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="upload.php">Upload</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Form Upload File</h2>

    <div class="user-info">
        <b>Pengguna:</b> <?php echo htmlspecialchars($username); ?><br>
        <b>Role:</b> <?php echo htmlspecialchars(strtoupper($role)); ?>
    </div>

    <?php if ($message !== "") { ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="upload-box">
        <form method="POST" enctype="multipart/form-data">
            <label><b>Pilih file yang ingin diupload</b></label>
            <input type="file" name="file" required>
            <button type="submit">Upload File</button>
        </form>
    </div>

    <div class="note">
        <b>Ketentuan Upload:</b>
        <ul>
            <li>Format file: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, JPEG, PNG, ZIP, TXT.</li>
            <li>Ukuran maksimal file: 5 MB.</li>
            <li>Nama file otomatis dibuat unik agar tidak menimpa file lain.</li>
            <li>Aktivitas upload akan tercatat pada audit log.</li>
        </ul>
    </div>

    <div class="menu">
        <a href="dashboard.php">Kembali ke Dashboard</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

</body>
</html>