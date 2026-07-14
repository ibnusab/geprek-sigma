<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/koneksi.php";

date_default_timezone_set("Asia/Jakarta");

$tanggal = date("Y-m-d H:i:s");
$tanggalKode = date("Ymd"); 

/* ==========================================
   HANYA BOLEH DARI FORM POST
========================================== */

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit;
}

/* ==========================================
   AMBIL DATA FORM
========================================== */

$nama          = trim($_POST['nama'] ?? '');
$no_hp         = trim($_POST['no_hp'] ?? '');
$tipe_pesanan  = trim($_POST['tipe'] ?? '');
$nomor_meja    = trim($_POST['meja'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');
$catatan             = trim($_POST['catatan'] ?? '');
$metode_pembayaran   = trim($_POST['metode_pembayaran'] ?? 'Cash');
$total_form          = (float) ($_POST['total'] ?? 0);
$cart_json           = $_POST['cart'] ?? '';

/* ==========================================
   VALIDASI INPUT
========================================== */

if ($nama == "") {
    die("Nama pelanggan wajib diisi.");
}

if ($no_hp == "") {
    die("Nomor HP wajib diisi.");
}

if (!in_array($tipe_pesanan, ['Dine In', 'Take Away', 'Delivery'])) {
    die("Tipe pesanan tidak valid.");
}

if (!in_array($metode_pembayaran, ['Cash', 'QRIS', 'Transfer'])) {
    die("Metode pembayaran tidak valid.");
}

if ($tipe_pesanan == "Dine In" && $nomor_meja == "") {
    die("Nomor meja wajib diisi.");
}

if ($tipe_pesanan == "Delivery" && $alamat == "") {
    die("Alamat wajib diisi.");
}

/* ==========================================
   DECODE JSON CART
========================================== */

$cart = json_decode($cart_json, true);

if (!is_array($cart) || count($cart) == 0) {
    die("Keranjang masih kosong.");
}

/* ==========================================
   VALIDASI ISI CART
========================================== */

foreach ($cart as $item) {

    if (
        !isset($item['id']) ||
        !isset($item['qty']) ||
        $item['qty'] <= 0
    ) {
        die("Data keranjang tidak valid.");
    }
}

/* ==========================================
   GENERATE KODE PESANAN
========================================== */



$queryKode = mysqli_query(
    $conn,
    "SELECT kode_pesanan
     FROM pesanan
     WHERE kode_pesanan LIKE 'GS{$tanggalKode}%'
     ORDER BY id DESC
     LIMIT 1"
);

if (mysqli_num_rows($queryKode) > 0) {

    $row = mysqli_fetch_assoc($queryKode);

    $last = substr($row['kode_pesanan'], -4);

    $urut = (int)$last + 1;

} else {

    $urut = 1;

}

$kode_pesanan = "GS" . $tanggal . str_pad($urut, 4, "0", STR_PAD_LEFT);

/* ==========================================
   MULAI TRANSACTION
========================================== */

mysqli_begin_transaction($conn);

try {

    $subtotal = 0;
    $biaya_layanan = 2000;

/* ==========================================
   HITUNG ULANG TOTAL DARI DATABASE
========================================== */

foreach ($cart as $item) {

    $menu_id = (int)$item['id'];
    $jumlah  = (int)$item['qty'];

    $qMenu = mysqli_query(
        $conn,
        "SELECT id, harga, status
         FROM menu
         WHERE id='$menu_id'
         LIMIT 1"
    );

    if (!$qMenu || mysqli_num_rows($qMenu) == 0) {
        throw new Exception("Menu tidak ditemukan.");
    }

    $menu = mysqli_fetch_assoc($qMenu);

    if ($menu['status'] != 'Tersedia') {
    throw new Exception("Salah satu menu sudah tidak tersedia.");
}

    $harga = (float)$menu['harga'];

    $subtotal += ($harga * $jumlah);
}

/* ==========================================
   TOTAL AKHIR
========================================== */

$total_harga = $subtotal + $biaya_layanan;

/* ==========================================
   SIMPAN PESANAN
========================================== */

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO pesanan
(
    kode_pesanan,
    tanggal,
    nama_pelanggan,
    no_hp,
    alamat,
    tipe_pesanan,
    nomor_meja,
    catatan,
    metode_pembayaran,
    total_harga,
    status
)
VALUES
(
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu'
)"
);

mysqli_stmt_bind_param(
    $stmt,
    "sssssssssd",
    $kode_pesanan,
    $tanggal,
    $nama,
    $no_hp,
    $alamat,
    $tipe_pesanan,
    $nomor_meja,
    $catatan,
    $metode_pembayaran,
    $total_harga
);

if (!mysqli_stmt_execute($stmt)) {
    throw new Exception("Gagal menyimpan data pesanan.");
}

$pesanan_id = mysqli_insert_id($conn);

mysqli_stmt_close($stmt);

/* ==========================================
   SIMPAN DETAIL PESANAN
========================================== */

$stmtDetail = mysqli_prepare(
    $conn,
    "INSERT INTO detail_pesanan
    (
        pesanan_id,
        menu_id,
        harga,
        jumlah,
        subtotal
    )
    VALUES
    (
        ?, ?, ?, ?, ?
    )"
);

foreach ($cart as $item) {

    $menu_id = (int)$item['id'];
    $jumlah  = (int)$item['qty'];

    $qMenu = mysqli_query(
        $conn,
        "SELECT harga
         FROM menu
         WHERE id='$menu_id'
         LIMIT 1"
    );

    if (!$qMenu || mysqli_num_rows($qMenu) == 0) {
        throw new Exception("Menu tidak ditemukan.");
    }

    $menu = mysqli_fetch_assoc($qMenu);

    $harga = (float)$menu['harga'];

    $subtotal_item = $harga * $jumlah;

    // ==========================
    // KURANGI STOK
    // ==========================

    mysqli_query($conn,"
        UPDATE menu
        SET stok = stok - $jumlah
        WHERE id = $menu_id
    ");

    mysqli_stmt_bind_param(
        $stmtDetail,
        "iiddi",
        $pesanan_id,
        $menu_id,
        $harga,
        $jumlah,
        $subtotal_item
    );

    if (!mysqli_stmt_execute($stmtDetail)) {
        throw new Exception("Gagal menyimpan detail pesanan.");
    }
}

mysqli_stmt_close($stmtDetail);

/* ==========================================
   COMMIT TRANSACTION
========================================== */

mysqli_commit($conn);

/* ==========================================
   BERHASIL
========================================== */

header("Location: detail_pesanan.php?kode=" . urlencode($kode_pesanan));
exit;

} catch (Exception $e) {

    /* ==========================================
       ROLLBACK
    ========================================== */

    mysqli_rollback($conn);

    ?>
    <!DOCTYPE html>
    <html lang="id">

    <head>

        <meta charset="UTF-8">

        <title>Checkout Gagal</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    </head>

    <body class="bg-light">

        <div class="container py-5">

            <div class="row justify-content-center">

                <div class="col-lg-6">

                    <div class="card shadow border-0">

                        <div class="card-body text-center p-5">

                            <h2 class="text-danger mb-3">

                                <i class="fa-solid fa-circle-xmark"></i>

                            </h2>

                            <h4 class="fw-bold">

                                Checkout Gagal

                            </h4>

                            <p class="text-muted">

                                <?= htmlspecialchars($e->getMessage()); ?>

                            </p>

                            <a href="checkout.php" class="btn btn-danger">

                                Kembali ke Checkout

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </body>

    </html>

    <?php

}

mysqli_close($conn);