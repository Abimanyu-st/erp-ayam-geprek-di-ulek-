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

<div class="content">

    <h1 class="page-title">
        Tambah Supplier
    </h1>

    <div class="form-card">

        <form action="simpan.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Supplier</label>
                <input type="text"
                       name="nama_supplier"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea
                    name="alamat"
                    class="form-control"
                    rows="4"
                    required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text"
                       name="telepon"
                       class="form-control"
                       required>
            </div>

            <button type="submit"
                    class="btn btn-success">
                Simpan
            </button>

            <a href="index.php"
               class="btn btn-secondary ms-2">
                Kembali
            </a>

        </form>

    </div>

</div>

<?php
include "../template/footer.php";
?>