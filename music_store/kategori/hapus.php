<?php

include '../config/koneksi.php';

mysqli_query($conn,
"DELETE FROM kategori
WHERE id_kategori='$_GET[id]'");

header("Location: ../dashboard.php");