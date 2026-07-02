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
        ('$user_id', '$log_username', '$log_role', 'ACCESS_LOG', '-', 'DITOLAK')");

    die("
        <div style='font-family: Arial; padding: 40px;'>
            <h2>Akses Ditolak</h2>
            <p>Hanya admin yang dapat melihat audit log.</p>
            <a href='dashboard.php'>Kembali ke Dashboard</a>
        </div>
    ");
}

$logs = mysqli_query($conn, "SELECT * FROM activity_logs ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Audit Log - Cloud Storage</title>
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
            width: 1100px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .info {
            background: #f1f7ff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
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

        .status-berhasil {
            color: #0f5132;
            font-weight: bold;
        }

        .status-ditolak,
        .status-gagal {
            color: #842029;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            background: #0d83f2;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .logout {
            background: #d62828 !important;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Audit Log Aktivitas</h1>
    <p>Riwayat aktivitas pengguna pada sistem Cloud Storage</p>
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
    <h2>Audit Log</h2>

    <div class="info">
        <b>Pengguna:</b> <?php echo htmlspecialchars($username); ?><br>
        <b>Role:</b> <?php echo htmlspecialchars(strtoupper($role)); ?><br>
        <b>Keterangan:</b> Halaman ini hanya dapat diakses oleh admin.
    </div>

    <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>
    <a href="logout.php" class="btn logout">Logout</a>

    <table>
        <tr>
            <th>No</th>
            <th>Waktu</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
            <th>Nama File</th>
            <th>Status</th>
        </tr>

        <?php
        $no = 1;

        if ($logs && mysqli_num_rows($logs) > 0) {
            while ($log = mysqli_fetch_assoc($logs)) {
                $status = strtoupper($log['status']);

                $statusClass = "";
                if ($status === "BERHASIL") {
                    $statusClass = "status-berhasil";
                } elseif ($status === "DITOLAK" || $status === "GAGAL") {
                    $statusClass = "status-ditolak";
                }
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($log['created_at']); ?></td>
                <td><?php echo htmlspecialchars($log['username']); ?></td>
                <td><?php echo htmlspecialchars(strtoupper($log['role'])); ?></td>
                <td><?php echo htmlspecialchars($log['action']); ?></td>
                <td><?php echo htmlspecialchars($log['file_name']); ?></td>
                <td class="<?php echo $statusClass; ?>">
                    <?php echo htmlspecialchars($status); ?>
                </td>
            </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='7'>Belum ada aktivitas.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>