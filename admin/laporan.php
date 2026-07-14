<?php
session_start();
include("../config/koneksi.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$page = "laporan";

/* ==========================================
   FILTER TANGGAL
========================================== */

$tanggal_awal = $_GET['awal'] ?? date("Y-m-01");
$tanggal_akhir = $_GET['akhir'] ?? date("Y-m-d");

/* ==========================================
   QUERY LAPORAN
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
   TOTAL OMZET
========================================== */

$omzet = 0;
$total_transaksi = 0;

$rows = [];

while ($r = mysqli_fetch_assoc($query)) {

    $omzet += $r['total_harga'];

    $rows[] = $r;

    $total_transaksi++;

}

$rata_transaksi = $total_transaksi > 0
    ? $omzet / $total_transaksi
    : 0;

include("template/header.php");
include("template/sidebar.php");
?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="card border-0 shadow-sm mb-4 overflow-hidden">

    <div class="card-body p-4 text-white"
         style="background:linear-gradient(135deg,#dc3545,#ff6b6b);">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h2 class="fw-bold mb-2">
                    <i class="fa fa-chart-line me-2"></i>
                    Laporan Penjualan
                </h2>

                <p class="mb-0 opacity-75">
                    Rekap transaksi Ayam Geprek Sigma
                </p>

            </div>

            <a href="cetak_laporan.php?awal=<?= $tanggal_awal ?>&akhir=<?= $tanggal_akhir ?>"
               target="_blank"
               class="btn btn-light rounded-pill px-4">

                <i class="fa fa-print me-2"></i>
                Cetak PDF

            </a>

        </div>

    </div>

</div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm mb-4">

<div class="card-header bg-white fw-bold">

<i class="fa fa-filter me-2"></i>

Filter Laporan

</div>

<div class="card-body">

<form method="GET">

<div class="row g-3">

<div class="col-md-4">

<label class="form-label">

Tanggal Awal

</label>

<input type="date"

name="awal"

value="<?= $tanggal_awal ?>"

class="form-control">

</div>

<div class="col-md-4">

<label class="form-label">

Tanggal Akhir

</label>

<input type="date"

name="akhir"

value="<?= $tanggal_akhir ?>"

class="form-control">

</div>

<div class="col-md-4 d-flex align-items-end gap-2">

<button class="btn btn-danger w-100">

<i class="fa fa-search me-2"></i>

Tampilkan

</button>

<a href="laporan.php"

class="btn btn-outline-secondary w-100">

Reset

</a>

</div>

</div>

</form>

</div>

</div>

    <!-- CARD OMZET -->
    <div class="row g-4 mb-4">

    <div class="col-lg-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <small class="text-muted">
                    Total Omzet
                </small>

                <h3 class="fw-bold text-danger mt-2">

                    Rp <?= number_format($omzet,0,',','.') ?>

                </h3>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <small class="text-muted">

                    Total Transaksi

                </small>

                <h3 class="fw-bold mt-2">

                    <?= $total_transaksi ?>

                </h3>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <small class="text-muted">

                    Rata-rata / Transaksi

                </small>

                <h3 class="fw-bold text-primary mt-2">

                    Rp <?= number_format($rata_transaksi,0,',','.') ?>

                </h3>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <small class="text-muted">

                    Periode

                </small>

                <h6 class="fw-bold mt-3">

                    <?= date('d M Y',strtotime($tanggal_awal)) ?>

                    <br>

                    s/d

                    <br>

                    <?= date('d M Y',strtotime($tanggal_akhir)) ?>

                </h6>

            </div>

        </div>

    </div>

</div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead class="table-danger">

<tr>

<th width="50">No</th>

<th>Kode</th>

<th>Pelanggan</th>

<th>Pembayaran</th>

<th>Tanggal</th>

<th>Total</th>

<th>Status</th>

<th width="100">Aksi</th>

</tr>

</thead>

                <tbody>

                <?php if (count($rows) == 0): ?>

<tr>

    <td colspan="8" class="text-center py-5">

        <i class="fa fa-file-invoice fa-4x text-secondary mb-3"></i>

        <h5>Belum Ada Laporan</h5>

        <p class="text-muted mb-0">
            Tidak ditemukan transaksi pada periode ini.
        </p>

    </td>

</tr>

<?php else: ?>

                    <?php $no = 1; ?>

<?php foreach ($rows as $r): ?>

<tr>

    <td><?= $no++ ?></td>

    <td>
        <span class="fw-bold">
            <?= $r['kode_pesanan'] ?>
        </span>
    </td>

    <td>
        <?= htmlspecialchars($r['nama_pelanggan']) ?>
    </td>

    <td>
        <span class="badge bg-primary">
            <?= $r['metode_pembayaran'] ?>
        </span>
    </td>

    <td>
        <?= date("d M Y", strtotime($r['tanggal'])) ?>
        <br>
        <small class="text-muted">
            <?= date("H:i", strtotime($r['tanggal'])) ?>
        </small>
    </td>

    <td class="fw-bold text-danger">
        Rp <?= number_format($r['total_harga'],0,',','.') ?>
    </td>

    <td>
        <span class="badge rounded-pill bg-success px-3">
            <i class="fa fa-check me-1"></i>
            Selesai
        </span>
    </td>

    <td>
        <a href="detail_pesanan.php?kode=<?= $r['kode_pesanan'] ?>"
           class="btn btn-sm btn-outline-dark">
            <i class="fa fa-eye"></i>
        </a>
    </td>

</tr>

<?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

<?php include("template/footer.php"); ?>