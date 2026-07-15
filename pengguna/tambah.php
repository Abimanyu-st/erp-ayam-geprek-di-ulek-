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
    <i class="bi bi-person-plus"></i>
    Tambah Pengguna
</h1>

<form action="simpan.php" method="POST">

<div class="card shadow form-card">

<div class="card-body">

<div class="mb-3">

<label class="form-label fw-semibold">
Nama
</label>

<input
type="text"
name="nama"
class="form-control"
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
required>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
Password
</label>

<input
type="password"
name="kata_sandi"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
Peran
</label>

<select
name="peran"
class="form-select">

<option value="Admin">Admin</option>
<option value="Kasir">Kasir</option>

</select>

</div>

<div class="mt-4">

<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>
Simpan

</button>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>
Kembali

</a>

</div>

</div>

</div>

</form>

<?php
include "../template/footer.php";
?>