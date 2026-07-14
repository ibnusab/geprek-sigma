<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("../config/koneksi.php");

$search = trim($_GET['search'] ?? '');

$where = "";

if ($search != "") {
    $search = mysqli_real_escape_string($conn, $search);
    $where = "WHERE nama_kategori LIKE '%$search%'";
}

$query = mysqli_query($conn, "
SELECT *
FROM kategori
$where
ORDER BY id DESC
");

$page = "kategori";
include("template/header.php");
include("template/sidebar.php");
?>

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                <i class="fa-solid fa-layer-group text-danger me-2"></i>
                Data Kategori
            </h3>

            <small class="text-muted">
                Kelola kategori menu Geprek Sigma
            </small>

        </div>

        <button
            class="btn btn-danger rounded-pill px-4"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah">

            <i class="fa-solid fa-plus me-2"></i>

            Tambah Kategori

        </button>

    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <div class="row mb-4">

                <div class="col-lg-5">

                    <form method="GET">

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="fa fa-search"></i>

                            </span>

                            <input
                                type="text"
                                class="form-control"
                                name="search"
                                placeholder="Cari kategori..."
                                value="<?= htmlspecialchars($search) ?>">

                            <button class="btn btn-danger">

                                Cari

                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table align-middle table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">No</th>

                            <th>Nama Kategori</th>

                            <th width="180">Tanggal Dibuat</th>

                            <th width="180" class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $no = 1;

                    if(mysqli_num_rows($query)>0):

                    while($row=mysqli_fetch_assoc($query)):

                    ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td>

                            <strong>

                                <?= htmlspecialchars($row['nama_kategori']) ?>

                            </strong>

                        </td>

                        <td>

                            <?= date("d M Y",strtotime($row['created_at'])) ?>

                        </td>

                        <td class="text-center">

                            <button

                                class="btn btn-warning btn-sm btnEdit"

                                data-id="<?= $row['id'] ?>"

                                data-nama="<?= htmlspecialchars($row['nama_kategori']) ?>">

                                <i class="fa fa-edit"></i>

                            </button>

                            <a

                                href="proses_kategori.php?hapus=<?= $row['id'] ?>"

                                class="btn btn-danger btn-sm btnHapus">

                                <i class="fa fa-trash"></i>

                            </a>

                        </td>

                    </tr>

                    <?php

                    endwhile;

                    else:

                    ?>

                    <tr>

                        <td colspan="4" class="text-center py-5">

                            <img
                                src="../assets/img/logo.png"
                                width="70"
                                class="mb-3">

                            <h5>

                                Belum ada kategori

                            </h5>

                            <small class="text-muted">

                                Silakan tambahkan kategori baru.

                            </small>

                        </td>

                    </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
MODAL TAMBAH
========================================== -->

<div class="modal fade" id="modalTambah" tabindex="-1">

    <div class="modal-dialog">

        <form action="proses_kategori.php" method="POST">

            <div class="modal-content rounded-4 border-0">

                <div class="modal-header bg-danger text-white">

                    <h5 class="modal-title">

                        <i class="fa-solid fa-plus me-2"></i>

                        Tambah Kategori

                    </h5>

                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Kategori

                        </label>

                        <input
                            type="text"
                            name="nama_kategori"
                            class="form-control"
                            placeholder="Contoh : Minuman"
                            required>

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
                        name="tambah"
                        class="btn btn-danger">

                        <i class="fa fa-save me-1"></i>

                        Simpan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- ==========================================
MODAL EDIT
========================================== -->

<div class="modal fade" id="modalEdit" tabindex="-1">

    <div class="modal-dialog">

        <form action="proses_kategori.php" method="POST">

            <input
                type="hidden"
                name="id"
                id="edit_id">

            <div class="modal-content rounded-4 border-0">

                <div class="modal-header bg-warning">

                    <h5 class="modal-title">

                        <i class="fa fa-edit me-2"></i>

                        Edit Kategori

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Kategori

                        </label>

                        <input
                            type="text"
                            name="nama_kategori"
                            id="edit_nama"
                            class="form-control"
                            required>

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
                        name="edit"
                        class="btn btn-warning">

                        <i class="fa fa-save me-1"></i>

                        Update

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<?php include("template/footer.php"); ?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

/* ==========================================
   MODAL EDIT
========================================== */

document.querySelectorAll(".btnEdit").forEach(function(btn){

    btn.addEventListener("click", function(){

        document.getElementById("edit_id").value = this.dataset.id;

        document.getElementById("edit_nama").value = this.dataset.nama;

        const modal = new bootstrap.Modal(
            document.getElementById("modalEdit")
        );

        modal.show();

    });

});


/* ==========================================
   KONFIRMASI HAPUS
========================================== */

document.querySelectorAll(".btnHapus").forEach(function(btn){

    btn.addEventListener("click", function(e){

        e.preventDefault();

        const url = this.href;

        Swal.fire({

            title: "Hapus Kategori?",

            text: "Data yang dihapus tidak bisa dikembalikan.",

            icon: "warning",

            showCancelButton: true,

            confirmButtonColor: "#dc3545",

            cancelButtonColor: "#6c757d",

            confirmButtonText: "Ya, Hapus",

            cancelButtonText: "Batal"

        }).then((result)=>{

            if(result.isConfirmed){

                window.location.href = url;

            }

        });

    });

});

</script>

</body>
</html>