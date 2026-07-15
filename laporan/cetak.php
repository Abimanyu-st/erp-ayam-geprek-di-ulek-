<?php
include "../koneksi.php";

$data=mysqli_query($conn,"
SELECT transaksi.*, pengguna.nama
FROM transaksi
JOIN pengguna
ON transaksi.id_pengguna=pengguna.id_pengguna
ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Cetak Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body onload="window.print()">

<div class="container">

<h2 class="text-center">
LAPORAN PENJUALAN
</h2>

<table class="table table-bordered">

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Kasir</th>
<th>Total</th>

</tr>

<?php
$no=1;

while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['tanggal'] ?></td>

<td><?= $d['nama'] ?></td>

<td>Rp <?= number_format($d['total']) ?></td>

</tr>

<?php } ?>

</table>
<br>

<p class="text-end">

Dicetak :

<?= date('d-m-Y H:i'); ?>

</p>
</div>

</body>

</html>