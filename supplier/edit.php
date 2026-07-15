<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login");
    exit;
}

include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM supplier
WHERE id_pemasok='$id'
");

$d = mysqli_fetch_assoc($data);
include "../template/header.php";
include "../template/sidebar.php";
?>

<h1 class="page-title">

Edit Supplier

</h1>

<div class="form-card">

<form action="update.php" method="POST">

<input
type="hidden"
name="id_pemasok"
value="<?= $d['id_pemasok']; ?>">

<div class="mb-3">

<label class="form-label">

Nama Supplier

</label>

<input
type="text"
name="nama_pemasok"
class="form-control"
value="<?= $d['nama_pemasok']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Alamat

</label>

<textarea
name="alamat"
class="form-control"
rows="4"
required><?= $d['alamat']; ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Telepon

</label>

<input
type="text"
name="telepon"
class="form-control"
value="<?= $d['telepon']; ?>"
required>

</div>

<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Update

</button>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</form>

</div>

<?php include "../template/footer.php"; ?>