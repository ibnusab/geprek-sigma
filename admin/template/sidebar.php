<?php

if (!isset($page)) {
    $page = "";
}

$judul = [
    "dashboard" => "Dashboard",
    "kategori"  => "Kategori",
    "menu"      => "Menu",
    "pesanan"   => "Pesanan",
    "laporan"   => "Laporan"
];

?>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">

    <div class="logo text-center py-4">

        <img src="../assets/img/logo.png" width="100">

        <h4 class="mt-2 fw-bold text-white">
            Geprek Sigma
        </h4>

        <small class="text-light">
            Admin Panel
        </small>

    </div>

    <ul class="nav flex-column mt-4">

        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?= ($page=="dashboard") ? "active" : ""; ?>">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="kategori.php" class="nav-link <?= ($page=="kategori") ? "active" : ""; ?>">
                <i class="fa-solid fa-layer-group"></i>
                <span>Kategori</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="menu.php" class="nav-link <?= ($page=="menu") ? "active" : ""; ?>">
                <i class="fa-solid fa-burger"></i>
                <span>Menu</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="pesanan.php" class="nav-link <?= ($page=="pesanan") ? "active" : ""; ?>">
                <i class="fa-solid fa-receipt"></i>
                <span>Pesanan</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="laporan.php" class="nav-link <?= ($page=="laporan") ? "active" : ""; ?>">
                <i class="fa-solid fa-chart-column"></i>
                <span>Laporan</span>
            </a>
        </li>

        <li class="nav-item mt-5">
            <a href="logout.php" class="nav-link text-warning">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>

</div>

<!-- Main -->
<div class="main-content">

    <div class="topbar">

        <div class="d-flex align-items-center">

            <button class="menu-toggle" id="menuToggle">
                <i class="fa-solid fa-bars"></i>
            </button>

            <h4 class="fw-bold mb-0 ms-3">
                <?= $judul[$page] ?? "Admin Panel"; ?>
            </h4>

        </div>

        <div>

            <i class="fa-solid fa-user-circle fs-4"></i>

            <strong class="ms-2">
                <?= htmlspecialchars($_SESSION['nama_admin'] ?? "Administrator"); ?>
            </strong>

        </div>

    </div>