<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("../config/koneksi.php");

$page = "menu";

/* ==========================================
   SEARCH
========================================== */

$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));
}

/* ==========================================
   PAGINATION
========================================== */

$limit = 10;

$halaman = isset($_GET['page_no'])
    ? (int)$_GET['page_no']
    : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$offset = ($halaman - 1) * $limit;

/* ==========================================
   TOTAL DATA
========================================== */

$where = "";

if ($search != "") {

    $where = "
    WHERE
        menu.nama_menu LIKE '%$search%'
        OR kategori.nama_kategori LIKE '%$search%'
    ";

}

$qTotal = mysqli_query($conn, "
SELECT COUNT(menu.id) AS total
FROM menu
LEFT JOIN kategori
ON kategori.id = menu.kategori_id
$where
");

$totalData = mysqli_fetch_assoc($qTotal)['total'];

$totalHalaman = ceil($totalData / $limit);

/* ==========================================
   DATA MENU
========================================== */

$query = mysqli_query($conn, "
SELECT
    menu.*,
    kategori.nama_kategori
FROM menu
LEFT JOIN kategori
ON kategori.id = menu.kategori_id
$where
ORDER BY menu.id DESC
LIMIT $offset,$limit
");

/* ==========================================
   DATA KATEGORI
========================================== */

$kategori = mysqli_query($conn,"
SELECT *
FROM kategori
ORDER BY nama_kategori ASC
");

include("template/header.php");
include("template/sidebar.php");
?>

<div class="container-fluid">

    <!-- ==========================
         HEADER
    ========================== -->

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h3 class="fw-bold mb-1">

                Menu Makanan

            </h3>

            <small class="text-muted">

                Kelola seluruh menu Geprek Sigma

            </small>

        </div>

        <button
            class="btn btn-danger rounded-pill px-4"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah">

            <i class="fa-solid fa-plus me-2"></i>

            Tambah Menu

        </button>

    </div>

    <!-- ==========================
         SEARCH
    ========================== -->

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="row g-2">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama menu atau kategori..."
                            value="<?= htmlspecialchars($search); ?>">

                    </div>

                    <div class="col-md-2 d-grid">

                        <button class="btn btn-dark">

                            <i class="fa fa-search me-1"></i>

                            Cari

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- ==========================
         TABLE
    ========================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th width="70">
                            Foto
                        </th>

                        <th>
                            Nama Menu
                        </th>

                        <th width="180">
                            Kategori
                        </th>

                        <th width="150">
                            Harga
                        </th>

                        <th width="90">
                            Stok
                        </th>

                        <th width="120">
                            Status
                        </th>

                        <th width="170" class="text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

<?php
if(mysqli_num_rows($query)==0){
?>

<tr>

<td colspan="7" class="text-center py-5">

<i class="fa-solid fa-box-open fa-3x text-secondary mb-3"></i>

<h5>

Menu belum tersedia

</h5>

</td>

</tr>

<?php
}else{

while($row=mysqli_fetch_assoc($query)){

$statusBadge =
($row['status']=="Tersedia")
? "success"
: "danger";
?>

<tr>

    <td>

        <img
            src="../assets/img/menu/<?= !empty($row['foto']) ? htmlspecialchars($row['foto']) : 'default-menu.png'; ?>"
            class="rounded border"
            width="60"
            height="60"
            style="object-fit:cover;"
            onerror="this.src='../assets/img/default-menu.png'">

    </td>

    <td>

        <h6 class="mb-1 fw-bold">

            <?= htmlspecialchars($row['nama_menu']); ?>

        </h6>

        <?php if(!empty($row['deskripsi'])): ?>

            <small class="text-muted">

                <?= htmlspecialchars(substr($row['deskripsi'],0,60)); ?>

                <?= strlen($row['deskripsi'])>60 ? "..." : ""; ?>

            </small>

        <?php endif; ?>

    </td>

    <td>

        <span class="badge bg-primary">

            <?= htmlspecialchars($row['nama_kategori']); ?>

        </span>

    </td>

    <td>

        <strong>

            Rp <?= number_format($row['harga'],0,",","."); ?>

        </strong>

    </td>

    <td>

        <span class="badge bg-secondary">

            <?= $row['stok']; ?>

        </span>

    </td>

    <td>

        <span class="badge bg-<?= $statusBadge; ?>">

            <?= htmlspecialchars($row['status']); ?>

        </span>

    </td>

    <td class="text-center">

        <button
            class="btn btn-warning btn-sm btnEdit"

            data-id="<?= $row['id']; ?>"

            data-kategori="<?= $row['kategori_id']; ?>"

            data-nama="<?= htmlspecialchars($row['nama_menu']); ?>"

            data-harga="<?= $row['harga']; ?>"

            data-stok="<?= $row['stok']; ?>"

            data-status="<?= $row['status']; ?>"

            data-deskripsi="<?= htmlspecialchars($row['deskripsi']); ?>"

            data-foto="<?= htmlspecialchars($row['foto']); ?>">

            <i class="fa-solid fa-pen"></i>

        </button>

        <a
            href="hapus_menu.php?id=<?= $row['id']; ?>"
            class="btn btn-danger btn-sm btnHapus">

            <i class="fa-solid fa-trash"></i>

        </a>

    </td>

</tr>

<?php
}
}
?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- ==========================
         PAGINATION
    ========================== -->

    <?php if($totalHalaman > 1): ?>

    <nav class="mt-4">

        <ul class="pagination justify-content-center">

            <li class="page-item <?= ($halaman<=1)?'disabled':''; ?>">

                <a
                    class="page-link"

                    href="?page_no=<?= $halaman-1; ?>&search=<?= urlencode($search); ?>">

                    &laquo;

                </a>

            </li>

            <?php for($i=1;$i<=$totalHalaman;$i++): ?>

            <li class="page-item <?= ($i==$halaman)?'active':''; ?>">

                <a
                    class="page-link"

                    href="?page_no=<?= $i; ?>&search=<?= urlencode($search); ?>">

                    <?= $i; ?>

                </a>

            </li>

            <?php endfor; ?>

            <li class="page-item <?= ($halaman>=$totalHalaman)?'disabled':''; ?>">

                <a
                    class="page-link"

                    href="?page_no=<?= $halaman+1; ?>&search=<?= urlencode($search); ?>">

                    &raquo;

                </a>

            </li>

        </ul>

    </nav>

    <?php endif; ?>

</div>

<?php
// Modal Tambah & Modal Edit akan ditempatkan di bawah sini (Bagian 2)
?>

<!-- ==========================================
     MODAL TAMBAH MENU
========================================== -->

<div
class="modal fade"
id="modalTambah"
tabindex="-1">

<div class="modal-dialog modal-lg modal-dialog-scrollable">

<div class="modal-content border-0 shadow">

<form
action="proses_menu.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="aksi"
value="tambah">

<div class="modal-header bg-danger text-white">

<h5 class="modal-title">

<i class="fa-solid fa-plus me-2"></i>

Tambah Menu

</h5>

<button
type="button"
class="btn-close btn-close-white"
data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<div class="row">

<!-- ================= FOTO ================= -->

<div class="col-md-4">

<div class="text-center">

<img

id="previewTambah"

src="../assets/img/default-menu.png"

class="img-thumbnail mb-3"

style="width:220px;height:220px;object-fit:cover;">

</div>

<label class="form-label">

Foto Menu

</label>

<input

type="file"

class="form-control"

name="foto"

id="fotoTambah"

accept=".jpg,.jpeg,.png,.webp"

required>

<small class="text-muted">

Maksimal 2 MB

</small>

</div>

<!-- ================= FORM ================= -->

<div class="col-md-8">

<div class="mb-3">

<label class="form-label">

Nama Menu

</label>

<input

type="text"

name="nama_menu"

class="form-control"

required>

</div>

<div class="mb-3">

<label class="form-label">

Kategori

</label>

<select

name="kategori_id"

class="form-select"

required>

<option value="">

Pilih Kategori

</option>

<?php
mysqli_data_seek($kategori,0);

while($k=mysqli_fetch_assoc($kategori)){
?>

<option value="<?= $k['id']; ?>">

<?= htmlspecialchars($k['nama_kategori']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">

Harga

</label>

<input

type="number"

name="harga"

class="form-control"

min="0"

required>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">

Stok

</label>

<input

type="number"

name="stok"

class="form-control"

min="0"

required>

</div>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Status

</label>

<select name="status" class="form-select">
    <option value="Tersedia">Tersedia</option>
    <option value="Habis">Habis</option>
</select>

</div>

<div class="mb-3">

<label class="form-label">

Deskripsi

</label>

<textarea

name="deskripsi"

rows="5"

class="form-control"

placeholder="Masukkan deskripsi menu..."></textarea>

</div>

</div>

</div>

</div>

<div class="modal-footer">

<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Batal

</button>

<button
type="submit"
class="btn btn-danger">

<i class="fa-solid fa-floppy-disk me-1"></i>

Simpan Menu

</button>

</div>

</form>

</div>

</div>

</div>
<!-- ==========================================
     MODAL EDIT MENU
========================================== -->

<div
class="modal fade"
id="modalEdit"
tabindex="-1">

<div class="modal-dialog modal-lg modal-dialog-scrollable">

<div class="modal-content border-0 shadow">

<form
action="proses_menu.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="aksi"
value="edit">

<input
type="hidden"
name="id"
id="edit_id">

<input
type="hidden"
name="foto_lama"
id="edit_foto_lama">

<div class="modal-header bg-warning">

<h5 class="modal-title fw-bold">

<i class="fa-solid fa-pen-to-square me-2"></i>

Edit Menu

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<div class="row">

<!-- FOTO -->

<div class="col-md-4">

<div class="text-center">

<img

id="previewEdit"

src="../assets/img/default-menu.png"

class="img-thumbnail mb-3"

style="width:220px;height:220px;object-fit:cover;">

</div>

<label class="form-label">

Ganti Foto

</label>

<input

type="file"

class="form-control"

name="foto"

id="fotoEdit"

accept=".jpg,.jpeg,.png,.webp">

<small class="text-muted">

Kosongkan jika tidak ingin mengganti foto.

</small>

</div>

<!-- FORM -->

<div class="col-md-8">

<div class="mb-3">

<label class="form-label">

Nama Menu

</label>

<input

type="text"

name="nama_menu"

id="edit_nama"

class="form-control"

required>

</div>

<div class="mb-3">

<label class="form-label">

Kategori

</label>

<select

name="kategori_id"

id="edit_kategori"

class="form-select"

required>

<option value="">

Pilih Kategori

</option>

<?php
mysqli_data_seek($kategori,0);

while($k=mysqli_fetch_assoc($kategori)){
?>

<option value="<?= $k['id']; ?>">

<?= htmlspecialchars($k['nama_kategori']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">

Harga

</label>

<input

type="number"

name="harga"

id="edit_harga"

class="form-control"

required>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">

Stok

</label>

<input

type="number"

name="stok"

id="edit_stok"

class="form-control"

required>

</div>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Status

</label>

<select
name="status"
id="edit_status"
class="form-select">

    <option value="Tersedia">Tersedia</option>
    <option value="Habis">Habis</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Deskripsi

</label>

<textarea

name="deskripsi"

id="edit_deskripsi"

rows="5"

class="form-control"></textarea>

</div>

</div>

</div>

</div>

<div class="modal-footer">

<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Batal

</button>

<button
type="submit"
class="btn btn-warning">

<i class="fa-solid fa-floppy-disk me-1"></i>

Update Menu

</button>

</div>

</form>

</div>

</div>

</div>

<?php include("template/footer.php"); ?>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

/* =====================================================
   PREVIEW FOTO TAMBAH
===================================================== */

const fotoTambah = document.getElementById("fotoTambah");
const previewTambah = document.getElementById("previewTambah");

if(fotoTambah){

    fotoTambah.addEventListener("change",function(){

        if(this.files.length>0){

            const reader = new FileReader();

            reader.onload = function(e){

                previewTambah.src = e.target.result;

            }

            reader.readAsDataURL(this.files[0]);

        }

    });

}


/* =====================================================
   PREVIEW FOTO EDIT
===================================================== */

const fotoEdit = document.getElementById("fotoEdit");
const previewEdit = document.getElementById("previewEdit");

if(fotoEdit){

    fotoEdit.addEventListener("change",function(){

        if(this.files.length>0){

            const reader = new FileReader();

            reader.onload=function(e){

                previewEdit.src=e.target.result;

            }

            reader.readAsDataURL(this.files[0]);

        }

    });

}


/* =====================================================
   AUTO FILL MODAL EDIT
===================================================== */

document.querySelectorAll(".btnEdit").forEach(function(btn){

    btn.addEventListener("click",function(){

        document.getElementById("edit_id").value=this.dataset.id;

        document.getElementById("edit_nama").value=this.dataset.nama;

        document.getElementById("edit_kategori").value=this.dataset.kategori;

        document.getElementById("edit_harga").value=this.dataset.harga;

        document.getElementById("edit_stok").value=this.dataset.stok;

        document.getElementById("edit_status").value=this.dataset.status;

        document.getElementById("edit_deskripsi").value=this.dataset.deskripsi;

        document.getElementById("edit_foto_lama").value=this.dataset.foto;

        if(this.dataset.foto!=""){

            previewEdit.src="../assets/img/menu/"+this.dataset.foto;

        }else{

            previewEdit.src="../assets/img/default-menu.png";

        }

        new bootstrap.Modal(
            document.getElementById("modalEdit")
        ).show();

    });

});


/* =====================================================
   RESET MODAL TAMBAH
===================================================== */

const modalTambah=document.getElementById("modalTambah");

modalTambah.addEventListener("hidden.bs.modal",function(){

    modalTambah.querySelector("form").reset();

    previewTambah.src="../assets/img/default-menu.png";

});


/* =====================================================
   RESET MODAL EDIT
===================================================== */

const modalEdit=document.getElementById("modalEdit");

modalEdit.addEventListener("hidden.bs.modal",function(){

    modalEdit.querySelector("form").reset();

    previewEdit.src="../assets/img/default-menu.png";

});


/* =====================================================
   SWEET ALERT HAPUS
===================================================== */

document.querySelectorAll(".btnHapus").forEach(function(btn){

    btn.addEventListener("click",function(e){

        e.preventDefault();

        let url=this.href;

        Swal.fire({

            title:"Hapus Menu?",

            text:"Data dan foto menu akan dihapus.",

            icon:"warning",

            showCancelButton:true,

            confirmButtonColor:"#dc3545",

            cancelButtonColor:"#6c757d",

            confirmButtonText:"Ya, Hapus",

            cancelButtonText:"Batal"

        }).then((result)=>{

            if(result.isConfirmed){

                window.location=url;

            }

        });

    });

});


/* =====================================================
   SWEET ALERT SUCCESS
===================================================== */

const params=new URLSearchParams(window.location.search);

if(params.get("success")=="tambah"){

    Swal.fire({

        icon:"success",

        title:"Berhasil",

        text:"Menu berhasil ditambahkan.",

        timer:1800,

        showConfirmButton:false

    });

}

if(params.get("success")=="edit"){

    Swal.fire({

        icon:"success",

        title:"Berhasil",

        text:"Menu berhasil diperbarui.",

        timer:1800,

        showConfirmButton:false

    });

}

if(params.get("success")=="hapus"){

    Swal.fire({

        icon:"success",

        title:"Berhasil",

        text:"Menu berhasil dihapus.",

        timer:1800,

        showConfirmButton:false

    });

}


/* =====================================================
   SWEET ALERT ERROR
===================================================== */

if(params.get("error")){

    Swal.fire({

        icon:"error",

        title:"Oops...",

        text:params.get("error")

    });

}

</script>