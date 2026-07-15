<?php

include "../koneksi.php";

$nama=$_POST['nama'];
$username=$_POST['username'];
$password=$_POST['kata_sandi'];
$peran=$_POST['peran'];

mysqli_query($conn,"INSERT INTO pengguna
(nama,username,kata_sandi,peran)
VALUES
('$nama','$username','$password','$peran')");

header("Location:index.php");