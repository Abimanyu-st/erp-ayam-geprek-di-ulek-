<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$id = $_GET['id'];

// Data transaksi
$transaksi = mysqli_query($conn,"
SELECT transaksi.*, pengguna.nama
FROM transaksi
JOIN pengguna
ON transaksi.id_pengguna = pengguna.id_pengguna
WHERE transaksi.id_transaksi='$id'
");

$t = mysqli_fetch_assoc($transaksi);

// Detail transaksi
$detail = mysqli_query($conn,"
SELECT detail_transaksi.*, menu.nama_menu, menu.harga
FROM detail_transaksi
JOIN menu
ON detail_transaksi.id_menu = menu.id_menu
WHERE detail_transaksi.id_transaksi='$id'
");
?>

<h2>Detail Transaksi</h2>

<table class="table table-bordered">

<tr>
    <th>Tanggal</th>
    <td><?= $t['tanggal']; ?></td>
</tr>

<tr>
    <th>Admin</th>
    <td><?= $t['nama']; ?></td>
</tr>

<tr>
    <th>Status Pesanan</th>
    <td><?= $t['status_pesanan']; ?></td>
</tr>

<tr>
    <th>Status Pembayaran</th>
    <td><?= $t['status_pembayaran']; ?></td>
</tr>

</table>

<hr>

<h4>Daftar Pesanan</h4>

<table class="table table-striped table-bordered">

<tr>

<th>No</th>
<th>Menu</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Subtotal</th>

</tr>

<?php
$no=1;

while($d=mysqli_fetch_assoc($detail)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_menu']; ?></td>

<td>Rp <?= number_format($d['harga']); ?></td>

<td><?= $d['jumlah']; ?></td>

<td>Rp <?= number_format($d['subtotal']); ?></td>

</tr>

<?php
}
?>

</table>

<h3 class="text-end">

Total :
Rp <?= number_format($t['total']); ?>

</h3>

<a href="index.php" class="btn btn-secondary">
Kembali
</a>

<?php
include "../template/footer.php";
?>