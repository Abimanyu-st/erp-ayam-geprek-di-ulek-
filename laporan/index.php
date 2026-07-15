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
ORDER BY tanggal DESC
");
?>

<h2 class="text-center">

ERP AYAM GEPREK DI ULEK

</h2>

<h4 class="text-center mb-4">

Laporan Penjualan

</h4>
<div class="table-responsive">
<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Kasir</th>
<th>Total</th>
<th>Status Pesanan</th>
<th>Status Pembayaran</th>

</tr>

</thead>

<tbody>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['tanggal'] ?></td>

<td><?= $d['nama'] ?></td>

<td>Rp <?= number_format($d['total']) ?></td>

<td><?= $d['status_pesanan'] ?></td>

<td><?= $d['status_pembayaran'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>
</div>
<a href="cetak.php"
class="btn btn-success">

<i class="bi bi-printer"></i>

Cetak Laporan

</a>

<?php
include "../template/footer.php";
?>