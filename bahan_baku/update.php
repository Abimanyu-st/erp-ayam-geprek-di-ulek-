<?php

include "../koneksi.php";

$id = $_POST['id_bahan'];
$nama = $_POST['nama_bahan'];
$stok = $_POST['stok'];
$satuan = $_POST['satuan'];

mysqli_query($conn,"
UPDATE bahan_baku SET

nama_bahan='$nama',
stok='$stok',
satuan='$satuan'

WHERE id_bahan='$id'
");

header("Location:index.php");

?>