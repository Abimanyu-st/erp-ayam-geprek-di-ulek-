<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";
?>

<h1 class="page-title">
Tambah Bahan Baku
</h1>

<div class="form-card">
<div class="form-card">

<form action="simpan.php" method="POST">

<div class="mb-3">

<label class="form-label">Nama Bahan</label>

<input
type="text"
name="nama_bahan"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Satuan</label>

<input
type="text"
name="satuan"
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
<?php
include "../template/footer.php";
?>