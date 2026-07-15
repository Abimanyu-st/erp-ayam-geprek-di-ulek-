<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";
?>
<body>

<h2 class="mb-4">Tambah Data Menu</h2>

<form method="POST" action="simpan.php">

<div class="mb-3">
<label>Nama Menu</label>
<input type="text" name="nama_menu" class="form-control">
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" class="form-control">
</div>

<button class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<br>



<?php
include "../template/footer.php";
?>