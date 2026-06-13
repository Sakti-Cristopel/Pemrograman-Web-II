<?php
session_start();
include 'config/koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $status   = $_POST['status'];

    $cek = mysqli_query($conn,
    "SELECT * FROM users
    WHERE username='$username'
    AND password='$password'
    AND status='$status'");

    if(mysqli_num_rows($cek)>0){

        $_SESSION['login']=true;

        header("Location: dashboard.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Login</h2>

<form method="POST">

<input type="text"
name="username"
class="form-control mb-3"
placeholder="Username">

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password">

<select name="status"
class="form-control mb-3">

<option value="Admin">Admin</option>
<option value="User">User</option>

</select>

<button type="submit"
name="login"
class="btn btn-primary">

Login

</button>

<a href="register.php"
class="btn btn-success">

Register

</a>

</form>

</div>

</body>
</html>