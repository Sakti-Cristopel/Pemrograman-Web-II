<?php

include '../config/koneksi.php';

mysqli_query($conn,
"DELETE FROM produk
WHERE id_produk='$_GET[id]'");

header("Location: ../dashboard.php");