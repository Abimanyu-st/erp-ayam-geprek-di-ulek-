<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$data = mysqli_query($conn,"SELECT * FROM menu");
?>

<h1 class="page-title">
    Data Menu
</h1>
<?php
if (isset($_GET['pesan'])) {

    if ($_GET['pesan'] == "simpan") {
?>

<div class="alert alert-success alert-dismissible fade show">

    <i class="bi bi-check-circle-fill"></i>

    Data menu berhasil disimpan.

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>

</div>

<?php
    }

    if ($_GET['pesan'] == "hapus") {
?>

<div class="alert alert-danger alert-dismissible fade show">

    <i class="bi bi-trash-fill"></i>

    Data menu berhasil dihapus.

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>

</div>

<?php
    }

}
?>
<a href="tambah.php" class="btn btn-primary mb-3">
    + Tambah Menu
</a>
<input
type="text"
id="searchTable"
class="form-control mb-3"
placeholder="🔍 Cari Menu...">
<div class="table-responsive">
<table class="table table-bordered table-hover table-striped">

<thead>

<tr>
    <th>ID</th>
    <th>Nama Menu</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

</thead>

<tbody>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $d['id_menu']; ?></td>

<td><?= $d['nama_menu']; ?></td>

<td>Rp <?= number_format($d['harga']); ?></td>

<td>

<a href="edit.php?id=<?= $d['id_menu']; ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil-square"></i>
Edit
</a>

<a href="hapus.php?id=<?= $d['id_menu']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus menu ini?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>
</div>
<script>

document.getElementById("searchTable").addEventListener("keyup", function () {

    let value = this.value.toLowerCase();

    let rows = document.querySelectorAll("table tbody tr");

    rows.forEach(function (row) {

        row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ""
            : "none";

    });

});

</script>
<?php
include "../template/footer.php";
?>