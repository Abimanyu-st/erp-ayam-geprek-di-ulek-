<?php

include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM pengguna
WHERE id_pengguna='$id'
");

header("Location:index.php");

?>