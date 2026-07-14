<?php
session_start();
include "../config/koneksi.php";

/* ===============================
   DATA KATEGORI
=================================*/
$kategori = mysqli_query($conn, "
SELECT *
FROM kategori
ORDER BY nama_kategori ASC
");

/* ===============================
   DATA MENU
=================================*/
$menu = mysqli_query($conn, "
SELECT
menu.*,
kategori.nama_kategori
FROM menu
JOIN kategori
ON kategori.id = menu.kategori_id
WHERE menu.status='Tersedia'
ORDER BY menu.id DESC
");

/* ===============================
   CART
=================================*/
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$totalCart = 0;

foreach ($_SESSION['cart'] as $item) {
    $totalCart += $item['qty'];
}

?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Geprek Sigma</title>

<link rel="icon"
href="../assets/img/logo.png">

<!-- Bootstrap -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Bootstrap Icon -->

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<!-- Font Awesome -->

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<!-- CSS -->

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<!-- ===========================
NAVBAR
=========================== -->

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">

<div class="container">

<a
class="navbar-brand d-flex align-items-center"
href="#">

<img
src="../assets/img/logo.png"
class="logo-navbar me-3">

<div>

<h5 class="mb-0 fw-bold">

Geprek Sigma

</h5>

<small>

Pedasnya Bikin Nagih 🔥

</small>

</div>

</a>

<div class="d-flex align-items-center">

<!-- Search -->

<div class="search-box me-3 d-none d-md-block">

<input
type="text"
class="form-control"
id="searchMenu"
placeholder="Cari menu...">

<i class="fa-solid fa-magnifying-glass"></i>

</div>

<!-- Cart -->

<button
class="btn btn-light position-relative rounded-pill px-4 btn-cart"

data-bs-toggle="offcanvas"

data-bs-target="#cartCanvas">

<i class="fa-solid fa-cart-shopping me-2"></i>

<span class="d-none d-md-inline">



</span>

<span

id="badge-cart"

class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

<?= $totalCart ?>

</span>

</button>

</div>

</div>

</nav>

<div class="container mt-3 d-md-none">

<div class="search-box">

<input
type="text"
id="searchMenuMobile"
class="form-control"
placeholder="Cari menu...">

<i class="fa-solid fa-magnifying-glass"></i>

</div>

</div>

<!-- ===========================
HERO
=========================== -->

<section class="hero">

<div class="container">

<div class="row align-items-center gy-5">

<div class="col-lg-6">

<span class="badge rounded-pill bg-warning text-dark px-3 py-2 mb-3">

🔥 Promo Hari Ini

</span>

<h1 class="hero-title fw-bold text-white">

Ayam Geprek

<span class="text-warning">

Sigma

</span>

</h1>

<p class="lead text-white mt-3">

Ayam geprek crispy dengan sambal khas,
disajikan hangat bersama nasi dan
pilihan topping favoritmu.

Nikmati cita rasa pedas yang bikin
ketagihan!

</p>

<div class="mt-4 d-grid gap-2 d-md-block">

<a
href="#menu"

class="btn btn-warning btn-lg rounded-pill px-4 me-3">

<i class="fa-solid fa-bowl-food"></i>

Lihat Menu

</a>

<button
class="btn btn-outline-light btn-lg rounded-pill px-4"

data-bs-toggle="offcanvas"

data-bs-target="#cartCanvas">

<i class="fa-solid fa-cart-shopping"></i>

Keranjang

</button>

</div>

<div class="row mt-5 text-center gy-4">

<div class="col">

<h3 class="fw-bold text-white">

100+

</h3>

<small class="text-white-50">

Menu Terjual

</small>

</div>

<div class="col">

<h3 class="fw-bold text-white">

4.9★

</h3>

<small class="text-white-50">

Rating

</small>

</div>

<div class="col">

<h3 class="fw-bold text-">

Fast

</h3>

<small class="text-white-50">

Delivery

</small>

</div>

</div>

</div>

<div class="col-lg-6 text-center">

<img

src="../assets/img/logo.png"

class="img-fluid hero-img">

</div>

</div>

</div>

<div class="wave-bottom">

<svg xmlns="http://www.w3.org/2000/svg"
viewBox="0 0 1440 320">

<path
fill="#870d0d"
fill-opacity="1"
d="M0,96L60,90.7C120,85,240,75,360,101.3C480,128,600,192,720,202.7C840,213,960,171,1080,144C1200,117,1320,107,1380,101.3L1440,96L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z">

</path>

</svg>

</div>

</section>

<!-- ===========================
KATEGORI
(Bagian 2 dimulai dari sini)
=========================== -->

<section
id="menu"
class="py-5">

<div class="container">

<h2 class="fw-bold mb-4">

<i class="fa-solid fa-fire text-danger"></i>

Menu Favorit

</h2>

<!-- ===========================
KATEGORI
=========================== -->

<div class="kategori-scroll mb-5">

    <button
        class="btn btn-danger rounded-pill px-4 me-2 kategori-btn active"
        data-kategori="all">

        Semua

    </button>

    <?php while($k=mysqli_fetch_assoc($kategori)): ?>

        <button
            class="btn btn-outline-danger rounded-pill px-4 me-2 kategori-btn"
            data-kategori="<?= $k['id']; ?>">

            <?= htmlspecialchars($k['nama_kategori']); ?>

        </button>

    <?php endwhile; ?>

</div>

<!-- ===========================
MENU
=========================== -->

<div class="row g-4" id="menuContainer">

<?php while($m=mysqli_fetch_assoc($menu)): ?>

<div
class="col-md-6 col-lg-4 menu-item"
data-kategori="<?= $m['kategori_id']; ?>"
data-nama="<?= strtolower($m['nama_menu']); ?>">

<div class="card menu-card border-0 shadow-sm h-100">

<div class="position-relative">

<img
src="../assets/img/menu/<?= !empty($m['foto']) ? htmlspecialchars($m['foto']) : 'default-menu.png'; ?>"
class="card-img-top menu-img"
onerror="this.src='../assets/img/default-menu.png'">

<?php if($m['status']=="Habis"): ?>

<span
class="badge bg-secondary position-absolute top-0 end-0 m-3">

Habis

</span>

<?php else: ?>

<span
class="badge bg-danger position-absolute top-0 end-0 m-3">

<?= htmlspecialchars($m['nama_kategori']); ?>

</span>

<?php endif; ?>

</div>

<div class="card-body d-flex flex-column">

<h5 class="fw-bold">

<?= htmlspecialchars($m['nama_menu']); ?>

</h5>

<p class="text-muted small flex-grow-1">

<?= nl2br(htmlspecialchars($m['deskripsi'])); ?>

</p>

<div class="mb-3">

<i class="fa-solid fa-star text-warning"></i>

<i class="fa-solid fa-star text-warning"></i>

<i class="fa-solid fa-star text-warning"></i>

<i class="fa-solid fa-star text-warning"></i>

<i class="fa-solid fa-star-half-stroke text-warning"></i>

<span class="ms-2 text-muted">

4.9

</span>

</div>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

<div>

<h5 class="fw-bold text-danger mb-0">

Rp <?= number_format($m['harga'],0,',','.'); ?>

</h5>

<small class="text-muted">

Stok :

<?= $m['stok']; ?>

</small>

</div>

<?php if($m['status']=="Tersedia" && $m['stok']>0): ?>

<button

class="btn btn-danger rounded-pill btn-add"

data-id="<?= $m['id']; ?>"

data-nama="<?= htmlspecialchars($m['nama_menu'],ENT_QUOTES); ?>"

data-harga="<?= $m['harga']; ?>"

data-foto="<?= $m['foto']; ?>">

<i class="fa-solid fa-plus"></i>

Tambah

</button>

<?php else: ?>

<button
class="btn btn-secondary rounded-pill"
disabled>

Habis

</button>

<?php endif; ?>

</div>

</div>

</div>

</div>

<?php endwhile; ?>

</div>

<!-- Jika Menu Kosong -->

<div
id="menuKosong"
class="text-center py-5 d-none">

<img

src="../assets/img/logo.png"

width="120"

class="mb-3 opacity-50">

<h4 class="fw-bold">

Menu tidak ditemukan

</h4>

<p class="text-muted">

Silakan coba kata kunci lain.

</p>

</div>

</div>

</section>

<!-- ==========================================
OFFCANVAS KERANJANG
=========================================== -->

<div class="offcanvas offcanvas-end"
     tabindex="-1"
     id="cartCanvas"
     style="max-width:420px;width:100%;">

    <div class="offcanvas-header border-bottom">

        <div>

            <h4 class="fw-bold mb-0">

                <i class="fa-solid fa-cart-shopping text-danger"></i>

                Keranjang

            </h4>

            <small class="text-muted">

                Periksa kembali pesanan Anda

            </small>

        </div>

        <button
            class="btn-close"
            data-bs-dismiss="offcanvas">
        </button>

    </div>

    <div class="offcanvas-body">

        <div id="cartBody">

            <div class="text-center py-5 text-secondary">

                <i class="fa-solid fa-cart-shopping fa-4x mb-3"></i>

                <h5>

                    Keranjang Masih Kosong

                </h5>

                <p>

                    Silakan pilih menu terlebih dahulu.

                </p>

            </div>

        </div>

        <hr>

        <div class="d-flex justify-content-between">

            <span>Subtotal</span>

            <strong id="subtotal">

                Rp 0

            </strong>

        </div>

        <div class="d-flex justify-content-between mt-2">

            <span>Biaya Layanan</span>

            <strong>

                Rp 2.000

            </strong>

        </div>

        <hr>

        <div class="d-flex justify-content-between">

            <h5>Total</h5>

            <h4
                class="text-danger"
                id="grandTotal">

                Rp 2.000

            </h4>

        </div>

        <button
            id="checkoutBtn"
            class="btn btn-danger w-100 rounded-pill py-3 mt-4">

            <i class="fa-solid fa-credit-card"></i>

            Checkout

        </button>

    </div>

</div>

<!-- ==========================================
FOOTER
=========================================== -->

<footer class="bg-dark text-white py-5 mt-5">

<div class="container">

<div class="row gy-4 text-center text-lg-start">

<div class="col-lg-4">

<h4 class="fw-bold">

Geprek Sigma

</h4>

<p>

Ayam Geprek Pedas dengan cita rasa khas
yang bikin ketagihan.

</p>

</div>

<div class="col-lg-4">

<h5>

Jam Operasional

</h5>

<ul class="list-unstyled">

<li>Senin - Minggu</li>

<li>09.00 - 22.00 WIB</li>

</ul>

</div>

<div class="col-lg-4">

<h5>

Kontak

</h5>

<ul class="list-unstyled">

<li>

<i class="fa-solid fa-phone"></i>

0812-3456-7890

</li>

<li>

<i class="fa-solid fa-location-dot"></i>

Indonesia

</li>

</ul>

</div>

</div>

<hr>

<div class="text-center">

© <?= date('Y'); ?> Geprek Sigma.

All Rights Reserved.

</div>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="../assets/js/script.js"></script>

</body>

</html>