<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login");
    exit;
}

include "../koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$data = mysqli_query($conn, "SELECT * FROM supplier");
?>

<h1 class="page-title">Data Supplier</h1>

<a href="tambah.php" class="btn btn-primary mb-3">
    <i class="bi bi-plus-circle"></i> Tambah Supplier
</a>

<div class="table-responsive">

<table class="table table-bordered table-hover">

    <thead>

        <tr>
            <th width="70">ID</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th width="170">Aksi</th>
        </tr>

    </thead>

    <tbody>

    <?php while($d = mysqli_fetch_assoc($data)){ ?>

        <tr>

            <td><?= $d['id_pemasok']; ?></td>

            <td><?= $d['nama_pemasok']; ?></td>

            <td><?= $d['alamat']; ?></td>

            <td><?= $d['telepon']; ?></td>

            <td>

                <a href="edit.php?id=<?= $d['id_pemasok']; ?>"
                   class="btn btn-warning btn-sm">

                    <i class="bi bi-pencil-square"></i>
                    Edit

                </a>

                <a href="hapus.php?id=<?= $d['id_pemasok']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus pemasok?')">

                    <i class="bi bi-trash"></i>
                    Hapus

                </a>

            </td>

        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

<a href="../dashboard/index.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

<?php include "../template/footer.php"; ?>