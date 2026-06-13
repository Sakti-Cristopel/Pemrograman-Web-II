<?php

include '../config/koneksi.php';

mysqli_query($conn,
"INSERT INTO produk
(nama_produk,harga,stok)
VALUES
(
'$_POST[nama_produk]',
'$_POST[harga]',
'$_POST[stok]'
)");

header("Location: ../dashboard.php");