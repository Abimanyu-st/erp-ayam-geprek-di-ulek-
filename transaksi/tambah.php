<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";

$menu=mysqli_query($conn,"SELECT * FROM menu");

include "../template/header.php";
include "../template/sidebar.php";
?>
<div class="content">

<h1 class="page-title">

Transaksi Baru

</h1>

<div class="form-card">

<form action="simpan.php" method="POST">

<div class="mb-3">

<label class="form-label">Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="<?= date('Y-m-d') ?>">

</div>

<div class="mb-3">

<label class="form-label">Menu</label>

<select
name="id_menu"
class="form-select">

<?php while($m=mysqli_fetch_array($menu)){ ?>

<option value="<?= $m['id_menu'] ?>">

<?= $m['nama_menu'] ?> - Rp <?= number_format($m['harga']) ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
required>

</div>

<button type="submit" class="btn btn-success">

Simpan

</button>

<a href="index.php" class="btn btn-secondary ms-2">

Kembali

</a>

</form>

</div>

</div>