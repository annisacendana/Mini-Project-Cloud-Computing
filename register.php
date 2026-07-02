<?php

include 'db.php';

if(isset($_POST['register'])){

    $username = $_POST['username'];

    $password = md5($_POST['password']);

    $role = $_POST['role'];

    mysqli_query(
        $conn,
        "INSERT INTO users(username,password,role)
         VALUES('$username','$password','$role')"
    );

    echo "Register berhasil";

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST">

    <input type="text"
           name="username"
           placeholder="Username">

    <br><br>

    <input type="password"
           name="password"
           placeholder="Password">

    <br><br>

    <select name="role">

        <option value="user">User</option>

        <option value="viewer">Viewer</option>

        <option value="guest">Guest</option>

    </select>

    <br><br>

    <button name="register">
        Register
    </button>

</form>

</body>
</html>