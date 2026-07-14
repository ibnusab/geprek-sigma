<?php
session_start();
include("../config/koneksi.php");

/* =========================
   CEK LOGIN ADMIN
========================= */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

/* =========================
   CEK PARAMETER
========================= */
if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: pesanan.php?error=invalid");
    exit;
}

$id = (int) $_GET['id'];
$status = trim($_GET['status']);

/* =========================
   VALIDASI STATUS
========================= */
$allowedStatus = ["Menunggu", "Diproses", "Selesai"];

if (!in_array($status, $allowedStatus)) {
    header("Location: pesanan.php?error=status_invalid");
    exit;
}

/* =========================
   CEK DATA PESANAN
========================= */
$q = mysqli_query($conn,"
SELECT id 
FROM pesanan 
WHERE id='$id'
LIMIT 1
");

if (mysqli_num_rows($q) == 0) {
    header("Location: pesanan.php?error=not_found");
    exit;
}

/* =========================
   UPDATE STATUS
========================= */
$update = mysqli_query($conn,"
UPDATE pesanan 
SET status='$status'
WHERE id='$id'
");

if ($update) {

    header("Location: pesanan.php?success=status");

} else {

    header("Location: pesanan.php?error=failed");

}

exit;
?>