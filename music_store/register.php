<?php
include 'config/koneksi.php';

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $status   = $_POST['status'];

    mysqli_query($conn,
    "INSERT INTO users(username,password,status)
    VALUES('$username','$password','$status')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Register</h2>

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
name="register"
class="btn btn-success">

Register

</button>

<a href="login.php"
class="btn btn-primary">

Login

</a>

</form>

</div>

</body>
</html>