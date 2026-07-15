<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";
$data = mysqli_query($conn,"SELECT * FROM pengguna");
?>

<div class="container mt-5">

<h2>Data Pengguna</h2>

<a href="tambah.php" class="btn btn-primary mb-3">
Tambah Pengguna
</a>
<div class="table-responsive">
<table class="table table-bordered table-hover table-striped">

<tr>

<th>ID</th>

<th>Nama</th>

<th>Username</th>

<th>Peran</th>

<th>Aksi</th>

</tr>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['id_pengguna']; ?></td>

<td><?= $d['nama']; ?></td>

<td><?= $d['username']; ?></td>

<td><?= $d['peran']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id_pengguna']; ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil-square"></i>
Edit
</a>

<a href="hapus.php?id=<?= $d['id_pengguna']; ?>" class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i>
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>
</div>
<a href="../dashboard/" class="btn btn-secondary">
Kembali
</a>

</div>

<?php
include "../template/footer.php";
?>