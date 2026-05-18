<?php

include 'db.php';

$message = "";
$messageType = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $check = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($check) > 0){

        $message = "Email sudah digunakan";
        $messageType = "error";

    } else {

        $sql = "INSERT INTO users(name,email,password)
                VALUES('$name','$email','$password')";

        if(mysqli_query($conn, $sql)){

            $message = "Register berhasil";
            $messageType = "success";

        } else {

            $message = "Register gagal";
            $messageType = "error";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
    font-family:'Poppins',sans-serif;
    padding:20px;
}

.register-card{
    width:100%;
    max-width:450px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:25px;
    padding:40px;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
    color:white;
}

.logo{
    font-size:32px;
    font-weight:700;
    text-align:center;
    margin-bottom:10px;
}

.logo span{
    color:#38bdf8;
}

.subtitle{
    text-align:center;
    color:#cbd5e1;
    margin-bottom:30px;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
}

.input-group input{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:rgba(255,255,255,0.1);
    color:white;
    font-size:14px;
}

.input-group input::placeholder{
    color:#cbd5e1;
}

.input-group input:focus{
    outline:none;
    border:1px solid #38bdf8;
}

button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:#38bdf8;
    color:#0f172a;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#0ea5e9;
    transform:translateY(-2px);
}

.message{
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
    text-align:center;
    font-size:14px;
}

.success{
    background:rgba(34,197,94,0.2);
    color:#4ade80;
}

.error{
    background:rgba(239,68,68,0.2);
    color:#f87171;
}

.login-link{
    text-align:center;
    margin-top:25px;
    color:#cbd5e1;
}

.login-link a{
    color:#38bdf8;
    text-decoration:none;
    font-weight:600;
}

</style>

</head>

<body>

<div class="register-card">

    <div class="logo">
        Cloud <span>Storage</span>
    </div>

    <div class="subtitle">
        Create your account 🚀
    </div>

    <?php if($message != ""): ?>

        <div class="message <?= $messageType ?>">

            <?= $message ?>

        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="input-group">

            <label>Nama Lengkap</label>

            <input type="text"
                   name="name"
                   placeholder="Masukkan nama"
                   required>

        </div>

        <div class="input-group">

            <label>Email</label>

            <input type="email"
                   name="email"
                   placeholder="Masukkan email"
                   required>

        </div>

        <div class="input-group">

            <label>Password</label>

            <input type="password"
                   name="password"
                   placeholder="Masukkan password"
                   required>

        </div>

        <button type="submit" name="register">

            Register

        </button>

    </form>

    <div class="login-link">

        Sudah punya akun?

        <a href="index.php">
            Login
        </a>

    </div>

</div>

</body>
</html>