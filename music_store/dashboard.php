<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>Dashboard Music Store</h2>

<a href="logout.php"
class="btn btn-danger mb-3">

Logout

</a>

<div class="row">

<div class="col-md-6">

<h3>Tambah Produk</h3>

<form action="produk/tambah.php" method="POST">

<input type="text"
name="nama_produk"
class="form-control mb-2"
placeholder="Nama Produk">

<input type="number"
name="harga"
class="form-control mb-2"
placeholder="Harga">

<input type="number"
name="stok"
class="form-control mb-2"
placeholder="Stok">

<button class="btn btn-success">
Simpan
</button>

</form>

</div>

<div class="col-md-6">

<h3>Tambah Kategori</h3>

<form action="kategori/tambah.php" method="POST">

<input type="text"
name="nama_kategori"
class="form-control mb-2"
placeholder="Nama Kategori">

<button class="btn btn-primary">
Simpan
</button>

</form>

</div>

</div>

<hr>

<h3>Data Produk</h3>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Nama</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php
include 'config/koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM produk");

while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $d['id_produk']; ?></td>
<td><?= $d['nama_produk']; ?></td>
<td><?= $d['harga']; ?></td>
<td><?= $d['stok']; ?></td>

<td>

<a href="produk/edit.php?id=<?= $d['id_produk']; ?>"
class="btn btn-warning">

Edit

</a>

<a href="produk/hapus.php?id=<?= $d['id_produk']; ?>"
class="btn btn-danger">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

<hr>

<h3>Data Kategori</h3>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Nama Kategori</th>
<th>Aksi</th>
</tr>

<?php

$data = mysqli_query($conn,
"SELECT * FROM kategori");

while($k=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $k['id_kategori']; ?></td>

<td><?= $k['nama_kategori']; ?></td>

<td>

<a href="kategori/edit.php?id=<?= $k['id_kategori']; ?>"
class="btn btn-warning">

Edit

</a>

<a href="kategori/hapus.php?id=<?= $k['id_kategori']; ?>"
class="btn btn-danger">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>