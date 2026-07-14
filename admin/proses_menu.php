<?php
session_start();

include("../config/koneksi.php");

/* ==========================================
   VALIDASI LOGIN
========================================== */

if (!isset($_SESSION['admin'])) {

    header("Location: login.php");
    exit;

}

/* ==========================================
   VALIDASI REQUEST
========================================== */

if ($_SERVER['REQUEST_METHOD'] != "POST") {

    header("Location: menu.php");
    exit;

}

/* ==========================================
   FOLDER UPLOAD
========================================== */

$uploadDir = "../assets/img/menu/";

/* ==========================================
   FUNGSI UPLOAD FOTO
========================================== */

function uploadFoto($file, $uploadDir)
{

    if (!isset($file) || $file['error'] == 4) {

        return [
            "status" => false,
            "message" => "Silakan pilih foto menu."
        ];

    }

    /* ==========================
       VALIDASI EXTENSION
    ========================== */

    $allowed = [
        "jpg",
        "jpeg",
        "png",
        "webp"
    ];

    $namaFile = $file['name'];

    $tmpFile = $file['tmp_name'];

    $ukuran = $file['size'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {

        return [

            "status" => false,

            "message" => "Format gambar harus JPG, JPEG, PNG atau WEBP."

        ];

    }

    /* ==========================
       VALIDASI UKURAN
    ========================== */

    if ($ukuran > 2 * 1024 * 1024) {

        return [

            "status" => false,

            "message" => "Ukuran gambar maksimal 2 MB."

        ];

    }

    /* ==========================
       RENAME FILE
    ========================== */

    $namaBaru = "menu_" .
        date("YmdHis") .
        "_" .
        mt_rand(1000,9999) .
        "." .
        $ext;

    /* ==========================
       PINDAHKAN FILE
    ========================== */

    if (!move_uploaded_file($tmpFile, $uploadDir . $namaBaru)) {

        return [

            "status" => false,

            "message" => "Upload gambar gagal."

        ];

    }

    return [

        "status" => true,

        "file" => $namaBaru

    ];

}

/* ==========================================
   AMBIL DATA FORM
========================================== */

$aksi = $_POST['aksi'] ?? "";

$nama_menu   = trim($_POST['nama_menu'] ?? "");
$kategori_id = (int)($_POST['kategori_id'] ?? 0);
$harga       = (int)($_POST['harga'] ?? 0);
$stok        = (int)($_POST['stok'] ?? 0);
$status      = trim($_POST['status'] ?? "");
$deskripsi   = trim($_POST['deskripsi'] ?? "");

/* ==========================================
   VALIDASI INPUT
========================================== */

if ($nama_menu == "") {

    header("Location: menu.php?error=" . urlencode("Nama menu wajib diisi."));
    exit;

}

if ($kategori_id <= 0) {

    header("Location: menu.php?error=" . urlencode("Kategori belum dipilih."));
    exit;

}

if ($harga < 0) {

    header("Location: menu.php?error=" . urlencode("Harga tidak valid."));
    exit;

}

if ($stok < 0) {

    header("Location: menu.php?error=" . urlencode("Stok tidak valid."));
    exit;

}

if (!in_array($status, ["Tersedia", "Habis"])) {

    header("Location: menu.php?error=" . urlencode("Status tidak valid."));
    exit;

}

/* ==========================================
   PROSES TAMBAH MENU
========================================== */

if ($aksi == "tambah") {

    /* Upload Foto */

    $upload = uploadFoto($_FILES['foto'], $uploadDir);

    if (!$upload['status']) {

        header("Location: menu.php?error=" . urlencode($upload['message']));
        exit;

    }

    $foto = $upload['file'];

    /* Simpan Database */

    $stmt = mysqli_prepare($conn, "
        INSERT INTO menu
        (
            kategori_id,
            nama_menu,
            harga,
            stok,
            foto,
            deskripsi,
            status
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?
        )
    ");

    mysqli_stmt_bind_param(

        $stmt,

        "isiisss",

        $kategori_id,
        $nama_menu,
        $harga,
        $stok,
        $foto,
        $deskripsi,
        $status

    );

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        header("Location: menu.php?success=tambah");
        exit;

    } else {

        /* Jika gagal, hapus foto yang sudah terupload */

        if (file_exists($uploadDir . $foto)) {

            unlink($uploadDir . $foto);

        }

        mysqli_stmt_close($stmt);

        header("Location: menu.php?error=" . urlencode("Gagal menambahkan menu."));
        exit;

    }

}

/* ==========================================================
   PROSES EDIT MENU
========================================================== */

/* ==========================================
   PROSES EDIT MENU
========================================== */

if ($aksi == "edit") {

    $id = (int)$_POST['id'];
    $foto = $_POST['foto_lama'];

    // Upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

        $upload = uploadFoto($_FILES['foto'], $uploadDir);

        if (!$upload['status']) {

            header("Location: menu.php?error=" . urlencode($upload['message']));
            exit;

        }

        // hapus foto lama
        if ($foto != "" && file_exists($uploadDir . $foto)) {

            unlink($uploadDir . $foto);

        }

        $foto = $upload['file'];
    }

    $stmt = mysqli_prepare($conn,"
        UPDATE menu
        SET
            kategori_id=?,
            nama_menu=?,
            harga=?,
            stok=?,
            foto=?,
            deskripsi=?,
            status=?
        WHERE id=?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "isiisssi",
        $kategori_id,
        $nama_menu,
        $harga,
        $stok,
        $foto,
        $deskripsi,
        $status,
        $id
    );

    if(mysqli_stmt_execute($stmt)){

        header("Location: menu.php?success=edit");

    }else{

        header("Location: menu.php?error=".urlencode("Gagal mengupdate menu."));

    }

    exit;
}

    /* ===========================
       Ambil Foto Lama
    =========================== */

    $q = mysqli_query($conn,"
        SELECT foto
        FROM menu
        WHERE id='$id'
        LIMIT 1
    ");

    if(mysqli_num_rows($q)==0){

        header("Location: menu.php?pesan=gagal");
        exit;

    }

    $old = mysqli_fetch_assoc($q);

    $foto = $old['foto'];

    /* ===========================
       Upload Foto Baru (Jika Ada)
    =========================== */

    if(isset($_FILES['foto']) && $_FILES['foto']['error']==0){

        $upload = uploadGambar($_FILES['foto']);

        if($upload===false){

            header("Location: menu.php?pesan=format");
            exit;

        }

        $foto = $upload;

        /* ===========================
           Hapus Foto Lama
        =========================== */

        if(
            $old['foto'] != "" &&
            file_exists("../assets/img/menu/".$old['foto'])
        ){

            unlink("../assets/img/menu/".$old['foto']);

        }

    }

    /* ===========================
       Update Database
    =========================== */

    $stmt = mysqli_prepare($conn,"
        UPDATE menu
        SET
            kategori_id=?,
            nama_menu=?,
            harga=?,
            stok=?,
            status=?,
            deskripsi=?,
            foto=?
        WHERE id=?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "isiisssi",
        $kategori_id,
        $nama_menu,
        $harga,
        $stok,
        $status,
        $deskripsi,
        $foto,
        $id
    );

    if(mysqli_stmt_execute($stmt)){

        mysqli_stmt_close($stmt);

        header("Location: menu.php?pesan=edit");

        exit;

    }else{

        mysqli_stmt_close($stmt);

        header("Location: menu.php?pesan=gagal");

        exit;

    }




/* ==========================================================
   TUTUP KONEKSI
========================================================== */

mysqli_close($conn);