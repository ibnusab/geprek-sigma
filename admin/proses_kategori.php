<?php
session_start();
include("../config/koneksi.php");

/* ==========================================
   TAMBAH KATEGORI
========================================== */

if (isset($_POST['tambah'])) {

    $nama = trim($_POST['nama_kategori']);

    if ($nama == "") {

        $_SESSION['notif'] = [
            "icon" => "error",
            "judul" => "Gagal",
            "pesan" => "Nama kategori wajib diisi."
        ];

        header("Location: kategori.php");
        exit;
    }

    $nama = mysqli_real_escape_string($conn, $nama);

    $cek = mysqli_query($conn,"
        SELECT id
        FROM kategori
        WHERE nama_kategori='$nama'
        LIMIT 1
    ");

    if(mysqli_num_rows($cek)>0){

        $_SESSION['notif']=[
            "icon"=>"warning",
            "judul"=>"Kategori Sudah Ada",
            "pesan"=>"Silakan gunakan nama kategori lain."
        ];

        header("Location:kategori.php");
        exit;
    }

    mysqli_query($conn,"
        INSERT INTO kategori(nama_kategori)
        VALUES('$nama')
    ");

    $_SESSION['notif']=[
        "icon"=>"success",
        "judul"=>"Berhasil",
        "pesan"=>"Kategori berhasil ditambahkan."
    ];

    header("Location:kategori.php");
    exit;
}


/* ==========================================
   EDIT KATEGORI
========================================== */

if(isset($_POST['edit'])){

    $id=(int)$_POST['id'];

    $nama=trim($_POST['nama_kategori']);

    if($nama==""){

        $_SESSION['notif']=[
            "icon"=>"error",
            "judul"=>"Gagal",
            "pesan"=>"Nama kategori wajib diisi."
        ];

        header("Location:kategori.php");
        exit;

    }

    $nama=mysqli_real_escape_string($conn,$nama);

    $cek=mysqli_query($conn,"
        SELECT id
        FROM kategori
        WHERE nama_kategori='$nama'
        AND id!='$id'
        LIMIT 1
    ");

    if(mysqli_num_rows($cek)>0){

        $_SESSION['notif']=[
            "icon"=>"warning",
            "judul"=>"Kategori Sudah Ada",
            "pesan"=>"Nama kategori sudah digunakan."
        ];

        header("Location:kategori.php");
        exit;

    }

    mysqli_query($conn,"
        UPDATE kategori
        SET nama_kategori='$nama'
        WHERE id='$id'
    ");

    $_SESSION['notif']=[
        "icon"=>"success",
        "judul"=>"Berhasil",
        "pesan"=>"Kategori berhasil diperbarui."
    ];

    header("Location:kategori.php");
    exit;

}


/* ==========================================
   HAPUS KATEGORI
========================================== */

if(isset($_GET['hapus'])){

    $id=(int)$_GET['hapus'];

    $cekMenu=mysqli_query($conn,"
        SELECT id
        FROM menu
        WHERE kategori_id='$id'
        LIMIT 1
    ");

    if(mysqli_num_rows($cekMenu)>0){

        $_SESSION['notif']=[
            "icon"=>"error",
            "judul"=>"Tidak Bisa Dihapus",
            "pesan"=>"Kategori masih digunakan oleh menu."
        ];

        header("Location:kategori.php");
        exit;

    }

    mysqli_query($conn,"
        DELETE FROM kategori
        WHERE id='$id'
    ");

    $_SESSION['notif']=[
        "icon"=>"success",
        "judul"=>"Berhasil",
        "pesan"=>"Kategori berhasil dihapus."
    ];

    header("Location:kategori.php");
    exit;

}

header("Location:kategori.php");
exit;