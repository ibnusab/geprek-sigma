<?php
if(session_status()==PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

include("../config/koneksi.php");
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin | Geprek Sigma</title>

<link rel="icon" href="../assets/img/logo.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="../assets/css/style.css">

<style>

body{
background:#f5f6fa;

}

.main-content{
margin-left:25px;
padding:25px;
padding-left:0;
}

.topbar{
height:70px;
background:#fff;
border-bottom:1px solid #eee;
display:flex;
align-items:center;
justify-content:space-between;
padding:0 25px;
margin:-25px -25px 25px;
}

@media(max-width:992px){

.main-content{
margin-left:0;
}

}

</style>

</head>

<body>