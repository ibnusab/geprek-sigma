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
   VALIDASI ID
========================================== */

if (!isset($_GET['id'])) {

    header("Location: menu.php?pesan=gagal");
    exit;

}

$id = (int) $_GET['id'];

if ($id <= 0) {

    header("Location: menu.php?pesan=gagal");
    exit;

}

/* ==========================================
   AMBIL DATA MENU
========================================== */

$query = mysqli_query($conn,"
    SELECT foto
    FROM menu
    WHERE id='$id'
    LIMIT 1
");

if (!$query || mysqli_num_rows($query) == 0) {

    header("Location: menu.php?pesan=tidakada");
    exit;

}

$data = mysqli_fetch_assoc($query);

/* ==========================================
   HAPUS FOTO
========================================== */

if (!empty($data['foto'])) {

    $path = "../assets/img/menu/" . $data['foto'];

    if (file_exists($path)) {

        unlink($path);

    }

}

/* ==========================================
   HAPUS DATABASE
========================================== */

$stmt = mysqli_prepare($conn,"
    DELETE FROM menu
    WHERE id=?
");

mysqli_stmt_bind_param($stmt,"i",$id);

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

    header("Location: menu.php?pesan=hapus");
    exit;

} else {

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

    header("Location: menu.php?pesan=gagal");
    exit;

}