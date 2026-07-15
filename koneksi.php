<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_ayam_geprek"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>