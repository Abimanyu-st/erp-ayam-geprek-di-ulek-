<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"
SELECT * FROM bahan_baku
WHERE id_bahan='$id'
");

$d=mysqli_fetch_assoc($data);

include "../template/header.php";
include "../template/sidebar.php";
?>

<h1 class="page-title">
Edit Bahan Baku
</h1>

<div class="form-card">

<form action="update.php" method="POST">

<input
type="hidden"
name="id_bahan"
value="<?= $d['id_bahan']; ?>">

<div class="mb-3">

<label>Nama Bahan</label>

<input
type="text"
name="nama_bahan"
class="form-control"
value="<?= $d['nama_bahan']; ?>"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $d['stok']; ?>"
required>

</div>

<div class="mb-3">

<label>Satuan</label>

<input
type="text"
name="satuan"
class="form-control"
value="<?= $d['satuan']; ?>"
required>

</div>

<button
class="btn btn-success">

Update

</button>

<a
href="index.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

<?php
include "../template/footer.php";
?>