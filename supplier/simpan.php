<?php
include "../koneksi.php";

$nama     = $_POST['nama_supplier'];
$alamat   = $_POST['alamat'];
$telepon  = $_POST['telepon'];

$query = mysqli_query($conn,"
INSERT INTO supplier
(nama_pemasok, alamat, telepon)
VALUES
('$nama','$alamat','$telepon')
");

if($query){
    header("Location: index.php");
    exit;
}else{
    die("Query gagal : ".mysqli_error($conn));
}