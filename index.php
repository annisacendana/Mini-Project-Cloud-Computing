<?php



$uploadDir = __DIR__ . "/uploads/";

if(!is_dir($uploadDir)){
    mkdir($uploadDir, 0777, true);
}

$files = [];

$items = scandir($uploadDir);

foreach($items as $item){

    if($item != "." && $item != ".."){

        $filePath = $uploadDir . $item;

        if(is_file($filePath)){
            $files[] = $item;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Cloud Storage</title>

<style>

*{
    box-sizing:border-box;
}

body{
    margin:0;
    padding:0;
    background:#f4f6f9;
    font-family:Arial;
}

.container{
    max-width:900px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.card{
    background:#f8f9fa;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    padding:10px 20px;
    border:none;
    background:#007bff;
    color:white;
    border-radius:5px;
    cursor:pointer;
    margin-top:10px;
}

button:hover{
    background:#0056b3;
}

ul{
    padding:0;
}

li{
    list-style:none;
    padding:15px;
    border-bottom:1px solid #ddd;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

a{
    text-decoration:none;
}

.download{
    color:green;
    margin-right:10px;
}

.delete{
    color:red;
}

.logout{
    color:red;
    font-weight:bold;
}

.role{
    color:#007bff;
    font-weight:bold;
}

.empty{
    color:gray;
    text-align:center;
    padding:20px;
}

</style>

</head>

<body>

<div class="container">

<h2>Cloud Storage</h2>

<?php if(!isset($_SESSION['user'])): ?>

<div class="card">

<h3>Login</h3>

<?php include 'login.php'; ?>

</div>

<div class="card">

<h3>Register</h3>

<?php include 'register.php'; ?>

</div>

<?php else: ?>

<?php $user = $_SESSION['user']; ?>

<div class="card">

<p>
    Login sebagai:
    <b>
        <?= htmlspecialchars($user['name']) ?>
    </b>
</p>

<p>
    Email:
    <?= htmlspecialchars($user['email']) ?>
</p>

<p>
    Role:
    <span class="role">
        <?= htmlspecialchars($user['role']) ?>
    </span>
</p>

<a class="logout" href="logout.php">
    Logout
</a>

</div>

<?php if($user['role'] != 'viewer'): ?>

<div class="card">

<h3>Upload File</h3>

<form action="upload.php"
      method="POST"
      enctype="multipart/form-data">

    <input type="file"
           name="fileToUpload"
           required>

    <button type="submit">
        Upload
    </button>

</form>

</div>

<?php endif; ?>

<div class="card">

<h3>Daftar File</h3>

<?php if(count($files) > 0): ?>

<ul>

<?php foreach($files as $file): ?>

<li>

<div>
    <?= htmlspecialchars($file) ?>
</div>

<div>

<a class="download"
   href="download.php?file=<?= urlencode($file) ?>">
    Download
</a>

<?php if($user['role'] != 'viewer'): ?>

<a class="delete"
   href="delete.php?file=<?= urlencode($file) ?>"
   onclick="return confirm('Hapus file ini?')">
    Hapus
</a>

<?php endif; ?>

</div>

</li>

<?php endforeach; ?>

</ul>

<?php else: ?>

<div class="empty">
    Belum ada file
</div>

<?php endif; ?>

</div>

<?php endif; ?>

</div>

</body>
</html>