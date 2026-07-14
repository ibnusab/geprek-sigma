<?php
session_start();
include("../config/koneksi.php");

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username == "" || $password == "") {

        $error = "Username dan Password wajib diisi.";

    } else {

        $stmt = mysqli_prepare($conn,"
            SELECT *
            FROM admin
            WHERE username=?
            LIMIT 1
        ");

        mysqli_stmt_bind_param($stmt,"s",$username);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result)==1){

            $admin=mysqli_fetch_assoc($result);

            if($password == $admin['password']){

                $_SESSION['admin']=$admin['id'];
                $_SESSION['nama_admin']=$admin['nama'];

                header("Location: dashboard.php");
                exit;

            }else{

                $error="Password salah.";

            }

        }else{

            $error="Username tidak ditemukan.";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login Admin | Geprek Sigma</title>

<link rel="icon" href="../assets/img/logo.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

body{

background:linear-gradient(135deg,#dc3545,#8b0000);

height:100vh;

display:flex;

justify-content:center;

align-items:center;

font-family:Segoe UI,sans-serif;

}

.card{

border:none;

border-radius:20px;

box-shadow:0 20px 40px rgba(0,0,0,.2);

}

.logo{

width:90px;

}

.form-control{

height:50px;

border-radius:12px;

}

.btn-login{

height:50px;

border-radius:12px;

font-weight:bold;

}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5 col-lg-4">

<div class="card">

<div class="card-body p-5">

<div class="text-center mb-4">

<img src="../assets/img/logo.png" class="logo mb-3">

<h3 class="fw-bold">

Admin Geprek Sigma

</h3>

<p class="text-muted">

Silakan login

</p>

</div>

<?php if($error!=""): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Username

</label>

<div class="input-group">

<span class="input-group-text">

<i class="fa fa-user"></i>

</span>

<input
type="text"
name="username"
class="form-control"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Password

</label>

<div class="input-group">

<span class="input-group-text">

<i class="fa fa-lock"></i>

</span>

<input
type="password"
name="password"
class="form-control"
required>

</div>

</div>

<button class="btn btn-danger w-100 btn-login">

<i class="fa fa-right-to-bracket me-2"></i>

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>