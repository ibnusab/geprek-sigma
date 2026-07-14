<?php
session_start();
include "../config/koneksi.php";

date_default_timezone_set("Asia/Jakarta");

/* ==========================================
   VALIDASI KODE PESANAN
========================================== */

if (!isset($_GET['kode']) || trim($_GET['kode']) == "") {

    header("Location: index.php");
    exit;

}

$kode = mysqli_real_escape_string($conn, trim($_GET['kode']));

/* ==========================================
   AMBIL DATA PESANAN
========================================== */

$queryPesanan = mysqli_query($conn, "
SELECT *
FROM pesanan
WHERE kode_pesanan='$kode'
LIMIT 1
");

if (!$queryPesanan || mysqli_num_rows($queryPesanan) == 0) {
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pesanan Tidak Ditemukan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow border-0 rounded-4">

<div class="card-body text-center p-5">

<i class="fa-solid fa-circle-xmark fa-4x text-danger mb-4"></i>

<h3 class="fw-bold">

Pesanan Tidak Ditemukan

</h3>

<p class="text-muted">

Kode pesanan yang Anda masukkan tidak tersedia.

</p>

<a href="dashboard.php"
class="btn btn-danger rounded-pill px-4">

<i class="fa-solid fa-arrow-left"></i>

Kembali ke Dashboard

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>

<?php
exit;
}

$pesanan = mysqli_fetch_assoc($queryPesanan);

/* ==========================================
   AMBIL DETAIL PESANAN
========================================== */

$queryDetail = mysqli_query($conn, "
SELECT
    detail_pesanan.*,
    menu.nama_menu,
    menu.foto
FROM detail_pesanan
JOIN menu
ON menu.id = detail_pesanan.menu_id
WHERE detail_pesanan.pesanan_id='{$pesanan['id']}'
ORDER BY detail_pesanan.id ASC
");

/* ==========================================
   HITUNG SUBTOTAL
========================================== */

$subtotal = 0;

while($row = mysqli_fetch_assoc($queryDetail)){

    $subtotal += $row['subtotal'];

    $detailPesanan[] = $row;

}

$biayaLayanan = 2000;

$totalBayar = $subtotal + $biayaLayanan;

/* ==========================================
   STATUS BADGE
========================================== */

$statusClass = "secondary";

switch($pesanan['status']){

    case "Menunggu":
        $statusClass = "warning";
    break;

    case "Diproses":
        $statusClass = "primary";
    break;

    case "Selesai":
        $statusClass = "success";
    break;

    case "Dibatalkan":
        $statusClass = "danger";
    break;

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Detail Pesanan | Geprek Sigma

</title>

<link rel="icon"
href="../assets/img/logo.png">

<!-- Bootstrap -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Font Awesome -->

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<!-- Bootstrap Icons -->

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<!-- CSS -->

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body style="background:#f8f9fa;">


<!-- ==========================================
   NAVBAR
========================================== -->

<nav class="navbar navbar-dark shadow-sm">

<div class="container">

<a
href="index.php"
class="navbar-brand d-flex align-items-center">

<img
src="../assets/img/logo.png"
width="55"
class="me-3">

<div>

<h5 class="mb-0 fw-bold">

Geprek Sigma

</h5>

<small>

Detail Pesanan

</small>

</div>

</a>

<button type="button"
        class="btn btn-light rounded-pill"
        onclick="history.back()">
    <i class="fa-solid fa-arrow-left me-2"></i>
    Kembali
</button>

</div>

</nav>


<!-- ==========================================
   CONTENT
========================================== -->

<div class="container py-5">

<div class="row g-4">


<!-- ==========================================
   KOLOM KIRI - INFO PELANGGAN
========================================== -->

<div class="col-lg-7">

<div class="card border-0 shadow-sm rounded-4 mb-4">

<div class="card-header bg-danger text-white">

<h5 class="mb-0">

<i class="fa-solid fa-user me-2"></i>

Informasi Pelanggan

</h5>

</div>

<div class="card-body">

<h5 class="fw-bold mb-1">

<?= htmlspecialchars($pesanan['nama_pelanggan']); ?>

</h5>

<p class="text-muted mb-0">

<i class="fa-solid fa-phone me-1"></i>

<?= htmlspecialchars($pesanan['no_hp']); ?>

</p>

</div>

</div>


<!-- ==========================================
   DETAIL PESANAN
========================================== -->

<div class="card border-0 shadow-sm rounded-4">

<div class="card-header bg-dark text-white">

<h5 class="mb-0">

<i class="fa-solid fa-receipt me-2"></i>

Detail Pesanan

</h5>

</div>

<div class="card-body">


<div class="row mb-3">

<div class="col-6">

<small class="text-muted">Kode Pesanan</small>

<h6 class="fw-bold">

<?= $pesanan['kode_pesanan']; ?>

</h6>

</div>


<div class="col-6 text-end">

<small class="text-muted">Status</small><br>

<span class="badge bg-<?= $statusClass; ?> px-3 py-2">

<?= $pesanan['status']; ?>

</span>

</div>

</div>


<div class="row mb-3">

    <div class="col-6">

        <small class="text-muted">Tanggal</small>

        <h6 class="fw-bold">
            <?= date("d M Y H:i", strtotime($pesanan['tanggal'])); ?>
        </h6>

    </div>

    <div class="col-6 text-end">

        <small class="text-muted">Tipe Pesanan</small>

        <h6 class="fw-bold">
            <?= $pesanan['tipe_pesanan']; ?>
        </h6>

    </div>

</div>

<div class="row mb-3">

    <div class="col-6">

        <small class="text-muted">Metode Pembayaran</small>

        <h6 class="fw-bold text-success">

            <?php
            $icon = "fa-money-bill-wave";

            if($pesanan['metode_pembayaran']=="QRIS"){
                $icon = "fa-qrcode";
            }

            if($pesanan['metode_pembayaran']=="Transfer"){
                $icon = "fa-building-columns";
            }
            ?>

            <i class="fa-solid <?= $icon; ?> me-1"></i>

            <?= $pesanan['metode_pembayaran']; ?>

        </h6>

    </div>

    

</div>


<!-- Lokasi / Meja -->

<div class="mb-3">

<small class="text-muted">

<?= $pesanan['tipe_pesanan'] == "Dine In" ? "Nomor Meja" : "Alamat Pengiriman"; ?>

</small>

<h6 class="fw-bold">

<?php if($pesanan['tipe_pesanan'] == "Dine In"): ?>

<?= $pesanan['nomor_meja'] ?: '-' ?>

<?php elseif($pesanan['tipe_pesanan'] == "Delivery"): ?>

<?= $pesanan['alamat'] ?: '-' ?>

<?php else: ?>

-

<?php endif; ?>

</h6>

</div>

</div>

</div>


<!-- ==========================================
   RINGKASAN PEMBAYARAN
========================================== -->

<div class="card border-0 shadow-sm rounded-4">

<div class="card-header bg-danger text-white">

<h5 class="mb-0">

<i class="fa-solid fa-money-bill me-2"></i>

Ringkasan Pembayaran

</h5>

</div>

<div class="card-body">


<div class="d-flex justify-content-between mb-2">

<span>Subtotal</span>

<strong>

Rp <?= number_format($subtotal,0,',','.'); ?>

</strong>

</div>


<div class="d-flex justify-content-between mb-2">

<span>Biaya Layanan</span>

<strong>

Rp <?= number_format($biayaLayanan,0,',','.'); ?>

</strong>

</div>


<hr>


<div class="d-flex justify-content-between">

<h5>Total</h5>

<h5 class="text-danger">

Rp <?= number_format($totalBayar,0,',','.'); ?>

</h5>

</div>


</div>

</div>

</div>


<!-- ==========================================
   KOLOM KANAN - DETAIL MENU
========================================== -->

<div class="col-lg-5">

<div class="card border-0 shadow-sm rounded-4 mb-4">

<div class="card-header bg-dark text-white">

<h5 class="mb-0">

<i class="fa-solid fa-utensils me-2"></i>

Detail Menu Pesanan

</h5>

</div>

<div class="card-body p-0">


<?php foreach($detailPesanan as $item): ?>

<div class="d-flex align-items-center p-3 border-bottom">

<img

src="../assets/img/menu/<?= $item['foto']; ?>"

onerror="this.src='../assets/img/default-menu.png'"

class="rounded me-3"

width="60"

height="60"

style="object-fit:cover;">


<div class="flex-grow-1">

<h6 class="mb-1 fw-bold">

<?= htmlspecialchars($item['nama_menu']); ?>

</h6>

<small class="text-muted">

<?= $item['jumlah']; ?> x Rp <?= number_format($item['harga'],0,',','.'); ?>

</small>

</div>


<div class="text-end">

<strong class="text-danger">

Rp <?= number_format($item['subtotal'],0,',','.'); ?>

</strong>

</div>

</div>

<?php endforeach; ?>


</div>

</div>


<!-- ==========================================
   TOTAL CARD
========================================== -->

<div class="card border-0 shadow-sm rounded-4">

<div class="card-body">

<div class="d-flex justify-content-between mb-2">

<span>Subtotal</span>

<strong>

Rp <?= number_format($subtotal,0,',','.'); ?>

</strong>

</div>


<div class="d-flex justify-content-between mb-2">

<span>Biaya Layanan</span>

<strong>

Rp <?= number_format($biayaLayanan,0,',','.'); ?>

</strong>

</div>


<hr>


<div class="d-flex justify-content-between">

<h5>Total</h5>

<h4 class="text-danger">

Rp <?= number_format($totalBayar,0,',','.'); ?>

</h4>

</div>

</div>

</div>


<!-- ==========================================
   ACTION BUTTON
========================================== -->

<div class="mt-4 d-grid gap-2">

<a href="dashboard.php" class="btn btn-danger rounded-pill">

<i class="fa-solid fa-house me-1"></i>

Kembali ke Dashboard

</a>

</div>

</div>

</div>


</div>

</div>