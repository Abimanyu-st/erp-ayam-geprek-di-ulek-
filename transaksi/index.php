<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$data = mysqli_query($conn,"
SELECT transaksi.*, pengguna.nama
FROM transaksi
JOIN pengguna
ON transaksi.id_pengguna=pengguna.id_pengguna
ORDER BY id_transaksi DESC
");
?>

<h2>Data Transaksi</h2>

<a href="tambah.php" class="btn btn-primary mb-3">
+ Transaksi Baru
</a>
<div class="table-responsive">
<table class="table table-bordered table-hover table-striped">

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Admin</th>
<th>Total</th>
<th>Status Pesanan</th>
<th>Status Pembayaran</th>
<th>Aksi</th>

</tr>

<?php
$no=1;

while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['tanggal'] ?></td>

<td><?= $d['nama'] ?></td>

<td>Rp <?= number_format($d['total']) ?></td>

<td><?= $d['status_pesanan'] ?></td>

<td><?= $d['status_pembayaran'] ?></td>

<td>

<a href="detail.php?id=<?= $d['id_transaksi'] ?>" class="btn btn-success btn-sm">
Detail
</a>

</td>

</tr>

<?php
}
?>

</table>
</div>
<?php
include "../template/footer.php";
?>