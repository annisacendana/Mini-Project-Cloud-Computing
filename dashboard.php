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

if ($role === 'admin' || $role === 'viewer') {
    $files = mysqli_query($conn, "SELECT files.*, users.username 
                                  FROM files 
                                  JOIN users ON files.user_id = users.id 
                                  ORDER BY files.uploaded_at DESC");
} else {
    $files = mysqli_query($conn, "SELECT files.*, users.username 
                                  FROM files 
                                  JOIN users ON files.user_id = users.id 
                                  WHERE files.user_id = '$user_id'
                                  ORDER BY files.uploaded_at DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Cloud Storage</title>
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
            width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .role-box {
            background: #f1f7ff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            margin-bottom: 25px;
        }

        .menu {
            margin-top: 25px;
            margin-bottom: 25px;
        }

        .menu a, .btn {
            display: inline-block;
            background: #0d83f2;
            color: white;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 8px;
            margin-right: 6px;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .menu a:hover, .btn:hover {
            background: #075eb5;
        }

        .logout {
            background: #d62828 !important;
        }

        .delete {
            background: #d62828 !important;
        }

        .backup {
            background: #198754 !important;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #0d83f2;
            color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            font-size: 14px;
            text-align: left;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Dashboard Cloud Storage</h1>
    <p>Halaman Pengguna Berdasarkan Hak Akses</p>
</div>

<div class="nav">
    <a href="index.php">Home</a>
    <a href="dashboard.php">Dashboard</a>

    <?php if ($role === 'admin' || $role === 'user') { ?>
        <a href="upload.php">Upload</a>
    <?php } ?>

    <?php if ($role === 'admin') { ?>
        <a href="log.php">Audit Log</a>
        <a href="backup.php">Backup</a>
    <?php } ?>

    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Selamat datang, <?php echo htmlspecialchars($username); ?></h2>
    <p>Role: <b><?php echo htmlspecialchars(strtoupper($role)); ?></b></p>

    <div class="role-box">
        <?php if ($role === 'admin') { ?>

            <h3>Hak Akses Admin</h3>
            <ul>
                <li>Mengelola semua file</li>
                <li>Upload file</li>
                <li>Download semua file</li>
                <li>Delete semua file</li>
                <li>Melihat audit log</li>
                <li>Melakukan backup data</li>
            </ul>

        <?php } elseif ($role === 'user') { ?>

            <h3>Hak Akses User</h3>
            <ul>
                <li>Upload file</li>
                <li>Download file milik sendiri</li>
                <li>Delete file milik sendiri</li>
                <li>Tidak dapat mengelola user lain</li>
                <li>Tidak dapat melihat audit log</li>
            </ul>

        <?php } elseif ($role === 'viewer') { ?>

            <h3>Hak Akses Viewer</h3>
            <ul>
                <li>Melihat file tertentu</li>
                <li>Download terbatas</li>
                <li>Tidak dapat upload file</li>
                <li>Tidak dapat delete file</li>
                <li>Tidak dapat melihat audit log</li>
            </ul>

        <?php } else { ?>

            <h3>Role Tidak Dikenali</h3>
            <p>Role pengguna belum sesuai. Periksa data pada tabel users.</p>

        <?php } ?>
    </div>

    <div class="menu">
        <?php if ($role === 'admin' || $role === 'user') { ?>
            <a href="upload.php">Upload File</a>
        <?php } ?>

        <?php if ($role === 'admin') { ?>
            <a href="log.php">Audit Log</a>
            <a href="backup.php" class="backup">Backup</a>
        <?php } ?>

        <a href="logout.php" class="logout">Logout</a>
    </div>

    <h3>Daftar File</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama File</th>
            <th>Pemilik</th>
            <th>Ukuran</th>
            <th>Tanggal Upload</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if ($files && mysqli_num_rows($files) > 0) {
            while ($file = mysqli_fetch_assoc($files)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($file['original_name']); ?></td>
                <td><?php echo htmlspecialchars($file['username']); ?></td>
                <td><?php echo round($file['file_size'] / 1024, 2); ?> KB</td>
                <td><?php echo $file['uploaded_at']; ?></td>
                <td>
                    <a class="btn" href="download.php?id=<?php echo $file['id']; ?>">Download</a>

                    <?php if ($role === 'admin' || ($role === 'user' && $file['user_id'] == $user_id)) { ?>
                        <a class="btn delete" href="delete.php?id=<?php echo $file['id']; ?>" onclick="return confirm('Yakin ingin menghapus file ini?')">Delete</a>
                    <?php } ?>
                </td>
            </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='6'>Belum ada file.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>