<?php


$currentFolder = basename(dirname($_SERVER['PHP_SELF']));
?>

<!-- Sidebar -->
<div class="sidebar">

   <!-- Logo ERP -->

<div class="logo">

    <div class="logo-icon">

        <i class="bi bi-shop"></i>

    </div>

    <h2>ERP</h2>

    <span>Ayam Geprek Di Ulek</span>

</div>


<!-- Profil User -->

<div class="user-panel">

    <div class="avatar">

        <i class="bi bi-person-circle"></i>

    </div>

    <div class="user-info">

     <h5><?= isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Administrator'; ?></h5>

<small><?= isset($_SESSION['peran']) ? $_SESSION['peran'] : 'Admin'; ?></small>

    </div>

</div>

    <!-- Menu -->
    <ul>

        <li>

            <a href="../dashboard/index.php"
            class="<?= ($currentFolder=="dashboard") ? "active" : "" ?>">

                <i class="bi bi-speedometer2"></i>

                Dashboard

            </a>

        </li>

        <li>

            <a href="../menu/index.php"
            class="<?= ($currentFolder=="menu") ? "active" : "" ?>">

                <i class="bi bi-egg-fried"></i>

                Menu

            </a>

        </li>

        <li>

            <a href="../bahan_baku/index.php"
            class="<?= ($currentFolder=="bahan_baku") ? "active" : "" ?>">

                <i class="bi bi-box-seam"></i>

                Bahan Baku

            </a>

        </li>

        <li>

            <a href="../supplier/index.php"
            class="<?= ($currentFolder=="supplier") ? "active" : "" ?>">

                <i class="bi bi-truck"></i>

                Supplier

            </a>

        </li>

        <li>

            <a href="../transaksi/index.php"
            class="<?= ($currentFolder=="transaksi") ? "active" : "" ?>">

                <i class="bi bi-cart-check"></i>

                Transaksi

            </a>

        </li>

        <li>

            <a href="../pengguna/index.php"
            class="<?= ($currentFolder=="pengguna") ? "active" : "" ?>">

                <i class="bi bi-people"></i>

                Pengguna

            </a>

        </li>

        <li>

            <a href="../laporan/index.php"
            class="<?= ($currentFolder=="laporan") ? "active" : "" ?>">

                <i class="bi bi-file-earmark-bar-graph"></i>

                Laporan

            </a>

        </li>

    </ul>

    <!-- Logout -->
    <div class="logout">

        <a href="../login/logout.php"
        onclick="return confirm('Yakin ingin logout?')">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>

</div>

<!-- Konten -->
<div class="content">