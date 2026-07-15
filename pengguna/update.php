<?php

include "../koneksi.php";

$id = $_POST['id_pengguna'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['kata_sandi'];
$peran = $_POST['peran'];

$query = mysqli_query($conn,"
UPDATE pengguna
SET
nama='$nama',
username='$username',
kata_sandi='$password',
peran='$peran'
WHERE id_pengguna='$id'
");

if($query){
    header("Location:index.php");
}else{
    die("Gagal Update : ".mysqli_error($conn));
}

?>