<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM menu WHERE id_menu='$id'");

$d=mysqli_fetch_assoc($data);

include "../template/header.php";
include "../template/sidebar.php";
?>

<h1 class="page-title">Edit Menu</h1>

<div class="form-card">

<form method="POST" action="update.php">

<input type="hidden"
name="id_menu"
value="<?= $d['id_menu']; ?>">

<div class="mb-3">

<label>Nama Menu</label>

<input
type="text"
name="nama_menu"
class="form-control"
value="<?= $d['nama_menu']; ?>"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
value="<?= $d['harga']; ?>"
required>

</div>

<button class="btn btn-success">

<i class="bi bi-check-circle"></i>

Update

</button>

<a href="index.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

<?php
include "../template/footer.php";
?>