<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM pengguna WHERE id_pengguna='$id'");

$d = mysqli_fetch_assoc($query);
include "../template/header.php";
include "../template/sidebar.php";
?>
<h1 class="page-title">
    <i class="bi bi-person-gear"></i>
    Edit Pengguna
</h1>

<form action="update.php" method="POST">
<div class="card shadow form-card">
<div class="card-body">
<input type="hidden"
name="id_pengguna"
value="<?= $d['id_pengguna']; ?>">

<div class="mb-3">

<label class="form-label fw-semibold">
    Nama
</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $d['nama']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
    Username
</label>

<input
type="text"
name="username"
class="form-control"
value="<?= $d['username']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
    Password
</label>

<input  class="form-control"
type="text"
name="kata_sandi"
class="form-control"
value="<?= $d['kata_sandi']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
    Peran
</label>

<select name="peran" class="form-control">

<option value="Admin"
<?= $d['peran']=="Admin"?"selected":""; ?>>
Admin
</option>

<option value="Kasir"
<?= $d['peran']=="Kasir"?"selected":""; ?>>
Kasir
</option>

</select>

</div>

<div class="mt-4">
    <button type="submit" class="btn btn-success">
        <i class="bi bi-check-circle"></i> Update
    </button>

    <a href="index.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

</div> <!-- Penutup card-body -->

</div> <!-- Penutup card -->

</form>

<?php
include "../template/footer.php";
?>