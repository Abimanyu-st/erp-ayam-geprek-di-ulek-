<?php
include "../koneksi.php";

$id = $_POST['id_supplier'];

$nama = $_POST['nama_supplier'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];

$query = mysqli_query($conn,"
UPDATE supplier SET

nama_pemasok='$nama',
alamat='$alamat',
telepon='$telepon'

WHERE id_pemasok='$id'
");

if($query){
    header("Location:index.php");
    exit;
}else{
    die(mysqli_error($conn));
}