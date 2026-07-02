<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password_input = trim($_POST['password'] ?? '');

    if ($username === "" || $password_input === "") {
        $error = "Username dan password wajib diisi.";
    } else {
        $username_safe = mysqli_real_escape_string($conn, $username);
        $password = md5($password_input);

        $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username_safe' AND password='$password' LIMIT 1");

        if (!$query) {
            die("Query error: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($query) === 1) {
            $user = mysqli_fetch_assoc($query);

            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = strtolower($user['role']);

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Cloud Storage</title>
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

        .container {
            width: 400px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0d83f2;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #075eb5;
        }

        .error {
            background: #ffe0e0;
            color: #b00020;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
        }

        .info {
            margin-top: 20px;
            background: #f1f7ff;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
        }

        .back {
            text-align: center;
            margin-top: 15px;
        }

        .back a {
            color: #0d83f2;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Cloud Storage Security</h1>
    <p>Sistem Penyimpanan File Dengan Hak Akses Pengguna</p>
</div>

<div class="container">
    <h2>Login Pengguna</h2>

    <?php if (!empty($error)) { ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST" action="login.php">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">Login</button>
    </form>

    <div class="info">
        <b>Akun Uji:</b><br>
        Admin: admin / admin123<br>
        User: user1 / user123<br>
        Viewer: viewer1 / viewer123
    </div>

    <div class="back">
        <a href="index.php">Kembali ke Home</a>
    </div>
</div>

</body>
</html>