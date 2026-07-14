<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("../config/koneksi.php");

$page = "pesanan";

/* =========================
   SEARCH
========================= */
$search = $_GET['search'] ?? "";
$search = mysqli_real_escape_string($conn, $search);

/* =========================
   FILTER STATUS
========================= */
$status = $_GET['status'] ?? "";

/* =========================
   QUERY PESANAN
========================= */

$where = "WHERE 1=1";

if ($search != "") {
    $where .= " AND (kode_pesanan LIKE '%$search%' OR nama_pelanggan LIKE '%$search%')";
}

if ($status != "") {
    $where .= " AND status='$status'";
}

$query = mysqli_query($conn,"
SELECT *
FROM pesanan
$where
ORDER BY id DESC
");
?>

<?php include("template/header.php"); ?>
<?php include("template/sidebar.php"); ?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

    <div>
        <h3 class="fw-bold mb-1">Pesanan</h3>
        <small class="text-muted">Kelola semua pesanan masuk</small>
    </div>

</div>

<!-- SEARCH + FILTER -->
<div class="card shadow-sm border-0 mb-4">
<div class="card-body">

<form method="GET">
<div class="row g-2">

<div class="col-md-6">
<input type="text" name="search" class="form-control"
placeholder="Cari kode / nama pelanggan..."
value="<?= htmlspecialchars($search); ?>">
</div>

<div class="col-md-3">
<select name="status" class="form-select">
    <option value="">Semua Status</option>
    <option value="Menunggu">Menunggu</option>
    <option value="Diproses">Diproses</option>
    <option value="Selesai">Selesai</option>
</select>
</div>

<div class="col-md-3 d-grid">
<button class="btn btn-dark">
<i class="fa fa-search"></i> Filter
</button>
</div>

</div>
</form>

</div>
</div>

<div class="card shadow-sm border-0">
<div class="card-body table-responsive">

<table class="table table-hover align-middle">
<thead class="table-dark">
<tr>
    <th>Kode</th>
    <th>Pelanggan</th>
    <th>Tipe</th>
    <th>Total</th>
    <th>Status</th>
    <th>Waktu</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($query)): ?>

<?php
$statusClass =
$row['status']=="Menunggu" ? "warning" :
($row['status']=="Diproses" ? "primary" :
($row['status']=="Selesai" ? "success" : "danger"));
?>

<tr>

<td class="fw-bold"><?= $row['kode_pesanan']; ?></td>

<td>
<?= htmlspecialchars($row['nama_pelanggan']); ?><br>
<small class="text-muted"><?= $row['no_hp']; ?></small>
</td>

<td><?= $row['tipe_pesanan']; ?></td>

<td class="fw-bold text-danger">
Rp <?= number_format($row['total_harga'],0,',','.'); ?>
</td>

<td>
<span class="badge bg-<?= $statusClass; ?>">
<?= $row['status']; ?>
</span>
</td>

<td>
<?= date("d M H:i", strtotime($row['tanggal'])); ?>
</td>

<td>

<!-- DETAIL -->
<a href="detail_pesanan.php?kode=<?= $row['kode_pesanan']; ?>"
                               class="btn btn-info btn-sm">
                                <i class="fa fa-eye"></i>
                            </a>

<!-- PRINT -->
<a href="cetak_struk.php?kode=<?= $row['kode_pesanan']; ?>"
target="_blank"
class="btn btn-dark btn-sm">
<i class="fa fa-print"></i>
</a>

<!-- STATUS -->
<div class="btn-group">

<a href="update_status.php?id=<?= $row['id']; ?>&status=Diproses"
class="btn btn-primary btn-sm">Proses</a>

<a href="update_status.php?id=<?= $row['id']; ?>&status=Selesai"
class="btn btn-success btn-sm">Selesai</a>

</div>

</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

<div class="modal fade" id="modalDetail">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header bg-dark text-white">
<h5>Detail Pesanan</h5>
</div>

<div class="modal-body" id="detailContent">
Loading...
</div>

</div>
</div>
</div>

<?php include("template/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

/* =========================
   AUTO REFRESH (REALTIME FAKE)
========================= */
setInterval(() => {
    location.reload();
}, 10000);


/* =========================
   LOAD DETAIL PESANAN
========================= */
document.querySelectorAll(".btnDetail").forEach(btn => {
    btn.addEventListener("click", function() {

        const id = this.dataset.id;

        fetch("detail_pesanan_ajax.php?id=" + id)
        .then(res => res.text())
        .then(data => {
            document.getElementById("detailContent").innerHTML = data;
        });

    });
});

</script>