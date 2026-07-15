<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";
$data = mysqli_query($conn,"SELECT * FROM bahan_baku");
?>

<div class="container mt-5">

<h2>Data Bahan Baku</h2>

<a href="tambah.php" class="btn btn-primary mb-3">
Tambah Bahan
</a>
<div class="table-responsive">
<table class="table table-bordered table-hover table-striped">

<tr>

<th>ID</th>
<th>Nama Bahan</th>
<th>Stok</th>
<th>Satuan</th>
<th>Aksi</th>

</tr>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['id_bahan']; ?></td>

<td><?= $d['nama_bahan']; ?></td>

<td><?= $d['stok']; ?></td>

<td><?= $d['satuan']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id_bahan']; ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil-square"></i>
Edit
</a>

<a href="hapus.php?id=<?= $d['id_bahan']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">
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