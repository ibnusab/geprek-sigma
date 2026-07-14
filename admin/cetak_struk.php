<?php
session_start();
include "../config/koneksi.php";

require_once __DIR__ . "/../vendor/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;

/* ==========================================================
   VALIDASI
========================================================== */

if (!isset($_GET['kode']) || trim($_GET['kode']) == "") {
    die("Kode pesanan tidak ditemukan.");
}

$kode = mysqli_real_escape_string($conn, $_GET['kode']);

/* ==========================================================
   AMBIL DATA PESANAN
========================================================== */

$qPesanan = mysqli_query($conn, "
SELECT *
FROM pesanan
WHERE kode_pesanan='$kode'
LIMIT 1
");

if (!$qPesanan || mysqli_num_rows($qPesanan) == 0) {
    die("Pesanan tidak ditemukan.");
}

$pesanan = mysqli_fetch_assoc($qPesanan);

/* ==========================================================
   AMBIL DETAIL PESANAN
========================================================== */

$qDetail = mysqli_query($conn, "
SELECT
    dp.*,
    m.nama_menu
FROM detail_pesanan dp
JOIN menu m
ON m.id = dp.menu_id
WHERE dp.pesanan_id='{$pesanan['id']}'
ORDER BY dp.id ASC
");

/* ==========================================================
   INFORMASI PESANAN
========================================================== */

$kodePesanan = $pesanan['kode_pesanan'];
$nama        = $pesanan['nama_pelanggan'];
$tipe        = $pesanan['tipe_pesanan'];
$status      = $pesanan['status'];

$tanggal = "";

if (!empty($pesanan['tanggal'])) {

    $tanggal = date(
        "d/m/Y H:i",
        strtotime($pesanan['tanggal'])
    );

} elseif (!empty($pesanan['created_at'])) {

    $tanggal = date(
        "d/m/Y H:i",
        strtotime($pesanan['created_at'])
    );

}

$nomorMeja = $pesanan['nomor_meja'] ?? "";
$alamat    = $pesanan['alamat'] ?? "";
$metode    = $pesanan['metode_pembayaran'] ?? "-";

/* ==========================================================
   TOKO
========================================================== */

$namaToko   = "GEPREK SIGMA";
$alamatToko = "Jl. Raya Contoh No.1";
$kotaToko   = "Purwokerto";
$telepon    = "0812-3456-7890";
$instagram  = "@gepreksigma";

/* ==========================================================
   PERHITUNGAN
========================================================== */

$subtotal       = 0;
$totalItem      = 0;
$jumlahMenu     = 0;
$biayaLayanan   = 2000;

/*
Jika database sudah punya biaya_layanan
gunakan nilai database
*/

if (isset($pesanan['biaya_layanan'])) {

    $biayaLayanan = (int)$pesanan['biaya_layanan'];

}

$detailMenu = [];

/* ==========================================================
   LOOP DETAIL
========================================================== */

while ($row = mysqli_fetch_assoc($qDetail)) {

    $jumlahMenu++;

    $qty = (int)$row['jumlah'];

    // jika nama field qty
    if(isset($row['qty'])){
        $qty = (int)$row['qty'];
    }

    $harga = (int)$row['harga'];

    $sub = (int)$row['subtotal'];

    $subtotal += $sub;

    $totalItem += $qty;

    $detailMenu[] = [

        "nama" => htmlspecialchars($row['nama_menu']),

        "qty" => $qty,

        "harga" => $harga,

        "subtotal" => $sub

    ];

}

/* ==========================================================
   TOTAL
========================================================== */

$totalBayar = $subtotal + $biayaLayanan;

/*
Jika tabel pesanan sudah punya total
gunakan total database
*/

if (isset($pesanan['total']) && $pesanan['total'] > 0) {

    $totalBayar = (int)$pesanan['total'];

}

/* ==========================================================
   UKURAN KERTAS OTOMATIS
========================================================== */

/*
Header
*/

$tinggi = 220;

/*
Setiap menu
*/

$tinggi += ($jumlahMenu * 42);

/*
Bagian total
*/

$tinggi += 120;

/*
Footer
*/

$tinggi += 90;

/*
Minimal
*/

if ($tinggi < 420) {

    $tinggi = 420;

}

/*
Thermal 80 mm
*/

$lebar = 240;

/* ==========================================================
   MULAI HTML
========================================================== */

ob_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:"Courier New", monospace;
    font-size:11px;
    color:#000;

    margin:8px;
    line-height:1.45;

}

.receipt{

    width:100%;

}

.center{

    text-align:center;

}

.right{

    text-align:right;

}

.bold{

    font-weight:bold;

}

.title{

    font-size:24px;
    font-weight:bold;
    letter-spacing:2px;
    margin-bottom:4px;

}

.small{

    font-size:10px;

}

hr{

    border:none;
    border-top:1px dashed #000;
    margin:8px 0;

}

table{

    width:100%;
    border-collapse:collapse;

}

td{

    vertical-align:top;
    padding:2px 0;

}

.info{

    table-layout:fixed;

}

.info td:nth-child(1){

    width:68px;

}

.info td:nth-child(2){

    width:10px;
    text-align:center;

}

.info td:nth-child(3){

    width:auto;
    word-wrap:break-word;

}

.total{

    font-size:13px;
    font-weight:bold;

}

.footer{

    margin-top:10px;
    text-align:center;
    font-size:10px;

}

.menu-title{

    font-weight:bold;
    padding-top:7px;
    font-size:11px;

}

.menu-detail{

    font-size:11px;

}

</style>

</head>

<body>

<div class="receipt">

<!-- ===================================================
HEADER TOKO
=================================================== -->

<div class="center">

<div class="title">

<?= strtoupper($namaToko); ?>

</div>

<div class="small">

<?= $alamatToko; ?><br>

<?= $kotaToko; ?><br>

WA : <?= $telepon; ?>

</div>

</div>

<hr>

<!-- ===================================================
INFORMASI PESANAN
=================================================== -->

<table class="info">

<tr>

<td>Date</td>

<td>:</td>

<td><?= $tanggal; ?></td>

</tr>

<tr>

<td>Order No</td>

<td>:</td>

<td><?= $kodePesanan; ?></td>

</tr>

<tr>

<td>Customer</td>

<td>:</td>

<td><?= htmlspecialchars($nama); ?></td>

</tr>

<tr>

<td>Sales</td>

<td>:</td>

<td><?= $tipe; ?></td>

</tr>

<?php if($tipe=="Dine In"){ ?>

<tr>

<td>Table</td>

<td>:</td>

<td><?= $nomorMeja; ?></td>

</tr>

<?php } ?>

<?php if($tipe!="Dine In" && !empty($alamat)){ ?>

<tr>

<td>Address</td>

<td>:</td>

<td><?= htmlspecialchars($alamat); ?></td>

</tr>

<?php } ?>

<tr>
    <td>Payment</td>
    <td>:</td>
    <td><?= $pesanan['metode_pembayaran']; ?></td>
</tr>

<tr>

<td>Status</td>

<td>:</td>

<td><?= $status; ?></td>

</tr>

</table>

<hr>

<!-- ===================================================
DAFTAR MENU
=================================================== -->

<table>

<?php foreach($detailMenu as $item){ ?>

<tr>

<td colspan="2" class="menu-title">

<?= strtoupper($item['nama']); ?>

</td>

</tr>

<tr>

<td class="menu-detail">

<?= $item['qty']; ?> × Rp <?= number_format($item['harga'],0,",","."); ?>

</td>

<td class="right menu-detail">

Rp <?= number_format($item['subtotal'],0,",","."); ?>

</td>

</tr>

<tr>

<td colspan="2">

&nbsp;

</td>

</tr>

<?php } ?>

</table>

<hr>

<!-- ===================================================
RINGKASAN PEMBAYARAN
=================================================== -->

<table>

<tr>

<td>Total Item</td>

<td class="right">

<?= $totalItem; ?>

</td>

</tr>

<tr>

<td>Subtotal</td>

<td class="right">

Rp <?= number_format($subtotal,0,",","."); ?>

</td>

</tr>

<tr>

<td>Biaya Layanan</td>

<td class="right">

Rp <?= number_format($biayaLayanan,0,",","."); ?>

</td>

</tr>

<tr>

<td colspan="2">

<hr style="margin:4px 0;">

</td>

</tr>

<tr class="total">

<td>

TOTAL

</td>

<td class="right">

Rp <?= number_format($totalBayar,0,",","."); ?>

</td>

</tr>

</table>

<hr>

<!-- ===================================================
FOOTER STRUK
=================================================== -->

<div class="footer">

<div class="bold">

TERIMA KASIH

</div>

<div>

Selamat Menikmati...

</div>

<br>

<div>

<?= strtoupper($namaToko); ?>

</div>

<div>

Instagram : <?= $instagram; ?>

</div>

<div>

<?= $telepon; ?>

</div>

</div>

</div>

</body>

</html>

<?php

/*
==================================================
AMBIL HTML
==================================================
*/

$html = ob_get_clean();

/* ==========================================================
   DOMPDF OPTIONS
========================================================== */

$options = new Options();

$options->set('isRemoteEnabled', true);

$options->set('isHtml5ParserEnabled', true);

$options->set('isPhpEnabled', true);

$options->set('defaultFont', 'Courier New');

/* ==========================================================
   DOMPDF
========================================================== */

$dompdf = new Dompdf($options);

$dompdf->loadHtml($html, 'UTF-8');

/* ==========================================================
   UKURAN KERTAS THERMAL 80 mm
========================================================== */

/*
1 mm = 2.83465 point

80 mm = 226.77 point

Lebar dibuat sedikit lebih besar agar
tidak terlalu mepet.
*/

$lebar = 235;

/*
==================================================
TINGGI OTOMATIS
==================================================
*/

/*
Header
*/
$tinggi = 220;

/*
Informasi pesanan
*/
$tinggi += 90;

/*
Setiap menu
*/
$tinggi += ($jumlahMenu * 42);

/*
Ringkasan pembayaran
*/
$tinggi += 100;

/*
Footer
*/
$tinggi += 80;

/*
Minimal tinggi
*/

if($tinggi < 520){

    $tinggi = 520;

}

/*
Jika menu banyak
tinggi akan otomatis bertambah
*/

$paper = [

    0,
    0,
    $lebar,
    $tinggi

];

$dompdf->setPaper($paper, 'portrait');

/* ==========================================================
   RENDER PDF
========================================================== */

$dompdf->render();

/* ==========================================================
   STREAM PDF
========================================================== */

$dompdf->stream(

    "Struk-".$kodePesanan.".pdf",

    [

        "Attachment" => false

    ]

);

exit;