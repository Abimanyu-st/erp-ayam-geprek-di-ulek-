<?php

include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM bahan_baku
WHERE id_bahan='$id'
");

header("Location:index.php");

?>