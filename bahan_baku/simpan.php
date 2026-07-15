<?php

include "../koneksi.php";

$nama=$_POST['nama_bahan'];
$stok=$_POST['stok'];
$satuan=$_POST['satuan'];

mysqli_query($conn,"
INSERT INTO bahan_baku
(nama_bahan,stok,satuan)

VALUES

('$nama','$stok','$satuan')
");

header("Location:index.php");

?>