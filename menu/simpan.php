<?php
include "../koneksi.php";

$nama = $_POST['nama_menu'];
$harga = $_POST['harga'];

$sql = mysqli_query($conn,"
INSERT INTO menu
(nama_menu,harga)
VALUES
('$nama','$harga')
");

if($sql){

    header("Location:index.php?pesan=simpan");

}else{

    echo mysqli_error($conn);

}
?>