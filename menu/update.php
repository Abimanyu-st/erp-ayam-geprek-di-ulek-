<?php
include "../koneksi.php";

$id = $_POST['id_menu'];
$nama = $_POST['nama_menu'];
$harga = $_POST['harga'];

mysqli_query($conn, "UPDATE menu
SET
nama_menu='$nama',
harga='$harga'
WHERE id_menu='$id'");

header("Location: index.php");
exit;
?>