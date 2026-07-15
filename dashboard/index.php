<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login");
    exit;
}
include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";
$menu = mysqli_query($conn,"SELECT * FROM menu");
$total_menu = mysqli_num_rows($menu);
$supplier = mysqli_query($conn,"SELECT * FROM supplier");
$total_supplier = mysqli_num_rows($supplier);
$bahan = mysqli_query($conn,"SELECT * FROM bahan_baku");
$total_bahan = mysqli_num_rows($bahan);
$pengguna = mysqli_query($conn,"SELECT * FROM pengguna");
$total_pengguna = mysqli_num_rows($pengguna);
$transaksi = mysqli_query($conn,"SELECT * FROM transaksi");
$total_transaksi = mysqli_num_rows($transaksi);

$omzet = mysqli_query($conn,"SELECT SUM(total) AS omzet FROM transaksi");
$data_omzet = mysqli_fetch_assoc($omzet);

$total_omzet = $data_omzet['omzet'];

if($total_omzet == ""){
    $total_omzet = 0;
}
$transaksi_terbaru = mysqli_query($conn,"
SELECT transaksi.*, pengguna.nama
FROM transaksi
JOIN pengguna
ON transaksi.id_pengguna = pengguna.id_pengguna
ORDER BY id_transaksi DESC
LIMIT 5
");

?>

<h1>Dashboard</h1>
<p class="text-muted">
<i class="bi bi-calendar-event"></i>
<span id="tanggal"></span>
&nbsp;&nbsp;
<i class="bi bi-clock"></i>
<span id="jam"></span>
</p>
<hr>



<div class="row">
<div class="col-md-4 mb-3">
<div class="card bg-primary text-white shadow">
<div class="card-body">
<h5>
<i class="bi bi-list"></i>
Total Menu
<div class="d-flex justify-content-between align-items-center">

<h5 class="mb-0">
<i class="bi bi-list"></i>
Total Menu
</h5>

</div>

<h2 class="mt-3">
<?= $total_menu ?>
</h2>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card bg-success text-white shadow">
<div class="card-body">
<h5>
<i class="bi bi-truck"></i>
Total Supplier
</h5>
<h2><?= $total_supplier ?></h2>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card bg-warning shadow">
<div class="card-body">
<h5>
<i class="bi bi-box-seam"></i>
Total Bahan
</h5>
<h2><?= $total_bahan ?></h2>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card bg-info text-white shadow">
<div class="card-body">
<h5>
<i class="bi bi-people"></i>
Total Pengguna
</h5>
<h2><?= $total_pengguna ?></h2>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card bg-danger text-white shadow">
<div class="card-body">
<h5>
<i class="bi bi-receipt"></i>
Total Transaksi
</h5>
<h2><?= $total_transaksi ?></h2>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card bg-dark text-white shadow">
<div class="card-body">
<h5>
<i class="bi bi-cash-stack"></i>
Total Omzet
</h5>
<h2>
Rp <?= number_format($total_omzet) ?>
</h2>
</div>
</div>
</div>
<hr>

<h3>5 Transaksi Terbaru</h3>
<div class="table-responsive">
<table class="table table-bordered table-striped">

<thead>

<tr>
<th>ID</th>
<th>Tanggal</th>
<th>Kasir</th>
<th>Total</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php while($t = mysqli_fetch_assoc($transaksi_terbaru)){ ?>

<tr>

<td><?= $t['id_transaksi']; ?></td>

<td><?= $t['tanggal']; ?></td>

<td><?= $t['nama']; ?></td>

<td>Rp <?= number_format($t['total']); ?></td>

<td><?= $t['status_pesanan']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>
</div>
<script>
function updateJam() {
    const sekarang = new Date();

    const hari = sekarang.toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    const jam = sekarang.toLocaleTimeString('id-ID');

    document.getElementById("tanggal").innerHTML = hari;
    document.getElementById("jam").innerHTML = jam;
}

updateJam();
setInterval(updateJam, 1000);
</script>
<?php
include "../template/footer.php";
?>