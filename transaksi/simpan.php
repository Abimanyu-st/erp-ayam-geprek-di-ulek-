<?php
session_start();
include "../koneksi.php";

$tanggal = $_POST['tanggal'];
$id_menu = $_POST['id_menu'];
$jumlah = $_POST['jumlah'];

// id admin yang login
$id_pengguna = $_SESSION['id_pengguna'];

// Ambil harga menu
$menu = mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id_menu'");
$m = mysqli_fetch_assoc($menu);

$harga = $m['harga'];

$subtotal = $harga * $jumlah;

// Simpan ke tabel transaksi
mysqli_query($conn,"
INSERT INTO transaksi
(tanggal,total,id_pengguna,status_pesanan,status_pembayaran)
VALUES
('$tanggal','$subtotal','$id_pengguna','Diproses','Belum Lunas')
");

// Ambil id transaksi terakhir
$id_transaksi = mysqli_insert_id($conn);

// Simpan ke detail transaksi
mysqli_query($conn,"
INSERT INTO detail_transaksi
(id_transaksi,id_menu,jumlah,subtotal)
VALUES
('$id_transaksi','$id_menu','$jumlah','$subtotal')
");

// kembali ke halaman transaksi
header("Location:index.php");