<?php

$page="dashboard";

include "template/header.php";

include "template/sidebar.php";

/* ===============================
FILTER PERIODE
================================ */

$tgl_awal  = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

$whereTanggal = "
tanggal BETWEEN '$tgl_awal 00:00:00'
AND '$tgl_akhir 23:59:59'
";

/* ===============================
TOTAL MENU
================================ */

$totalMenu=mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM menu
"));

/* ===============================
TOTAL PESANAN
================================ */

$totalPesanan=mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM pesanan
WHERE $whereTanggal
"));

/* ===============================
PENDAPATAN
================================ */

$pendapatan=mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT
IFNULL(SUM(total_harga),0) total
FROM pesanan
WHERE status='Selesai'
AND $whereTanggal
"));

/* ===============================
PESANAN MENUNGGU
================================ */

$menunggu=mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM pesanan
WHERE status='Menunggu'
AND $whereTanggal
"));

/* ===============================
PESANAN TERBARU
================================ */

$pesanan=mysqli_query($conn,"
SELECT *
FROM pesanan
WHERE $whereTanggal
ORDER BY id DESC
LIMIT 8
");

/* ===============================
STATUS
================================ */

$status=[];

$q=mysqli_query($conn,"
SELECT status,COUNT(*) jumlah
FROM pesanan
WHERE $whereTanggal
GROUP BY status
");

while($r=mysqli_fetch_assoc($q)){

$status[$r['status']]=$r['jumlah'];

}

/* ===============================
GRAFIK PENDAPATAN
================================ */

$grafik=mysqli_query($conn,"
SELECT
DATE(tanggal) tanggal,
SUM(total_harga) total
FROM pesanan
WHERE
status='Selesai'
AND $whereTanggal
GROUP BY DATE(tanggal)
ORDER BY DATE(tanggal)
");

$label=[];

$data=[];

while($g=mysqli_fetch_assoc($grafik)){

$label[]=date('d M',strtotime($g['tanggal']));

$data[]=$g['total'];

}

?>

<div class="row g-4 mb-4">

<div class="col-lg-3">

<div class="card shadow-sm border-0 rounded-4">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small class="text-muted">

Total Menu

</small>

<h2 class="fw-bold">

<?= $totalMenu['total']; ?>

</h2>

</div>

<i class="fa-solid fa-burger fa-2x text-danger"></i>

</div>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow-sm border-0 rounded-4">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small class="text-muted">

Total Pesanan

</small>

<h2 class="fw-bold">

<?= $totalPesanan['total']; ?>

</h2>

</div>

<i class="fa-solid fa-receipt fa-2x text-primary"></i>

</div>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow-sm border-0 rounded-4">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small class="text-muted">

Pendapatan

</small>

<h5 class="fw-bold text-success">

Rp <?= number_format($pendapatan['total'],0,',','.'); ?>

</h5>

</div>

<i class="fa-solid fa-money-bill fa-2x text-success"></i>

</div>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow-sm border-0 rounded-4">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<small class="text-muted">

Menunggu

</small>

<h2 class="fw-bold text-warning">

<?= $menunggu['total']; ?>

</h2>

</div>

<i class="fa-solid fa-clock fa-2x text-warning"></i>

</div>

</div>

</div>

</div>

</div>



<div class="row">

<div class="col-lg-8">

<div class="card shadow-sm border-0 rounded-4">

<div class="card-header bg-danger text-white">

Pesanan Terbaru

</div>

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead>

<tr>

<th>Kode</th>

<th>Nama</th>

<th>Tipe</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php while($p=mysqli_fetch_assoc($pesanan)): ?>

<tr>

<td><?= $p['kode_pesanan']; ?></td>

<td><?= $p['nama_pelanggan']; ?></td>

<td><?= $p['tipe_pesanan']; ?></td>

<td>

<span class="badge bg-secondary">

<?= $p['status']; ?>

</span>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card shadow-sm border-0 rounded-4">

<div class="card-header bg-dark text-white">

Status Pesanan

</div>

<div class="card-body">

<p>🟡 Menunggu
<span class="float-end fw-bold">

<?= $status['Menunggu'] ?? 0; ?>

</span></p>

<p>🔵 Diproses
<span class="float-end fw-bold">

<?= $status['Diproses'] ?? 0; ?>

</span></p>

<p>🟢 Selesai
<span class="float-end fw-bold">

<?= $status['Selesai'] ?? 0; ?>

</span></p>

<p>🔴 Dibatalkan
<span class="float-end fw-bold">

<?= $status['Dibatalkan'] ?? 0; ?>

</span></p>

</div>

</div>

</div>

</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-4">

<label>Tanggal Awal</label>

<input
type="date"
name="tgl_awal"
class="form-control"
value="<?= $tgl_awal ?>">

</div>

<div class="col-md-4">

<label>Tanggal Akhir</label>

<input
type="date"
name="tgl_akhir"
class="form-control"
value="<?= $tgl_akhir ?>">

</div>

<div class="col-md-2 d-grid">

<label>&nbsp;</label>

<button class="btn btn-dark">

<i class="fa fa-search"></i>

Filter

</button>

</div>

<div class="col-md-2 d-grid">

<label>&nbsp;</label>

<a href="dashboard.php" class="btn btn-secondary">

Reset

</a>

</div>

</div>

</form>

</div>

</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">

<div class="card-header bg-danger text-white">

Grafik Pendapatan

</div>

<div class="card-body">

<canvas id="lineChart" height="90"></canvas>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('lineChart'),{

type:'line',

data:{

labels:<?= json_encode($label); ?>,

datasets:[{

label:'Pendapatan',

data:<?= json_encode($data); ?>,

borderColor:'#dc3545',

backgroundColor:'rgba(220,53,69,.15)',

fill:true,

tension:.4,

borderWidth:3,

pointRadius:5

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:false

}

},

scales:{

y:{

beginAtZero:true,

ticks:{

callback:function(value){

return 'Rp '+value.toLocaleString();

}

}

}

}

}

});

</script>

<?php include "template/footer.php"; ?>