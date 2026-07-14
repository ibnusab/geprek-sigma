<?php
session_start();
include("../config/koneksi.php");

require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;

if (!isset($_SESSION['admin'])) {
    die("Akses ditolak");
}

/* ==========================================
   FILTER
========================================== */

$tanggal_awal = $_GET['awal'] ?? date("Y-m-01");
$tanggal_akhir = $_GET['akhir'] ?? date("Y-m-d");

/* ==========================================
   AMBIL DATA
========================================== */

$query = mysqli_query($conn, "
SELECT *
FROM pesanan
WHERE status='Selesai'
AND DATE(tanggal)
BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
ORDER BY tanggal DESC
");

/* ==========================================
   HITUNG OMZET
========================================== */

$omzet = 0;

$data = "";

while ($row = mysqli_fetch_assoc($query)) {

    $omzet += $row['total_harga'];

    $data .= "
        <tr>
            <td>{$row['kode_pesanan']}</td>
            <td>{$row['nama_pelanggan']}</td>
            <td>" . date('d-m-Y H:i', strtotime($row['tanggal'])) . "</td>
            <td style='text-align:right;'>Rp " . number_format($row['total_harga'],0,',','.') . "</td>
        </tr>
    ";
}

/* ==========================================
   HTML PDF
========================================== */

$html = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <title>Laporan Penjualan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .info {
            text-align: center;
            margin-bottom: 20px;
            font-size: 11px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 8px;
        }

        table th {
            background: #f2f2f2;
        }

        .total {
            margin-top: 20px;
            text-align: right;
            font-size: 14px;
            font-weight: bold;
        }
    </style>

</head>

<body>

<h2>LAPORAN PENJUALAN</h2>

<div class='info'>
    Periode: $tanggal_awal s/d $tanggal_akhir
</div>

<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>
        $data
    </tbody>
</table>

<div class='total'>
    TOTAL OMZET: Rp " . number_format($omzet,0,',','.') . "
</div>

</body>
</html>
";

/* ==========================================
   GENERATE PDF
========================================== */

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("laporan_penjualan.pdf", ["Attachment" => false]);