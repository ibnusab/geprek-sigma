<?php
session_start();
include "../config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Checkout | Geprek Sigma</title>

<link rel="icon" href="../assets/img/logo.png">

<!-- Bootstrap -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Font Awesome -->

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<!-- Bootstrap Icon -->

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<!-- CSS -->

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body style="background:#f7f7f7;">


<!-- ===========================
NAVBAR
=========================== -->

<nav class="navbar navbar-dark">

<div class="container">

<a
href="index.php"
class="navbar-brand d-flex align-items-center">

<img
src="../assets/img/logo.png"
width="55"
class="me-3">

<div>

<h5 class="mb-0 fw-bold">

Geprek Sigma

</h5>

<small>

Checkout Pesanan

</small>

</div>

</a>

<a
href="index.php"
class="btn btn-light rounded-pill">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

</div>

</nav>



<div class="container py-5">

<div class="row g-4">


<!-- ===========================
FORM
=========================== -->

<div class="col-lg-7">

<div class="card border-0 shadow-sm rounded-4">

<div class="card-header bg-danger text-white py-3">

<h4 class="mb-0">

<i class="fa-solid fa-user"></i>

Data Pelanggan

</h4>

</div>

<div class="card-body p-4">

<form

id="checkoutForm"

action="proses_checkout.php"

method="POST">


<!-- hidden cart -->

<input
type="hidden"
name="cart"
id="cartData">

<!-- hidden total -->

<input
type="hidden"
name="total"
id="totalData">


<div class="mb-3">

<label class="form-label">

Nama Pelanggan

</label>

<input

type="text"

class="form-control"

name="nama"

required

placeholder="Masukkan nama lengkap">

</div>


<div class="mb-3">

<label class="form-label">

Nomor HP

</label>

<input

type="text"

class="form-control"

name="no_hp"

placeholder="08xxxxxxxxxx"

required>

</div>



<div class="mb-3">

<label class="form-label">

Jenis Pesanan

</label>

<select

class="form-select"

name="tipe"

id="tipePesanan"

required>

<option value="">

Pilih

</option>

<option value="Dine In">

Dine In

</option>

<option value="Take Away">

Take Away

</option>

<option value="Delivery">

Delivery

</option>

</select>

</div>


<div class="mb-3 d-none" id="mejaBox">

    <label class="form-label">
        Nomor Meja
    </label>

    <select
        class="form-select"
        name="meja"
        id="inputMeja">

        <option value="">
            -- Pilih Nomor Meja --
        </option>

        <optgroup label="Area A">
            <option value="A1">Meja A1</option>
            <option value="A2">Meja A2</option>
            <option value="A3">Meja A3</option>
            <option value="A4">Meja A4</option>
            <option value="A5">Meja A5</option>
        </optgroup>

        <optgroup label="Area B">
            <option value="B1">Meja B1</option>
            <option value="B2">Meja B2</option>
            <option value="B3">Meja B3</option>
            <option value="B4">Meja B4</option>
            <option value="B5">Meja B5</option>
        </optgroup>

        <optgroup label="Outdoor">
            <option value="O1">Outdoor 1</option>
            <option value="O2">Outdoor 2</option>
            <option value="O3">Outdoor 3</option>
            <option value="O4">Outdoor 4</option>
            <option value="O4">Outdoor 5</option>
        </optgroup>

        <optgroup label="VIP">
            <option value="V1">VIP 1</option>
            <option value="V2">VIP 2</option>
            <option value="V3">VIP 3</option>
            <option value="V4">VIP 4</option>
        </optgroup>

    </select>

</div>


<div
class="mb-3"
id="alamatBox">

<label class="form-label">

Alamat

</label>

<textarea

class="form-control"

rows="4"

name="alamat"

placeholder="Masukkan alamat lengkap"></textarea>

</div>


<div class="mb-3">

<label class="form-label">

Catatan

</label>

<textarea

class="form-control"

rows="3"

name="catatan"

placeholder="Contoh : Sambal dipisah"></textarea>


</div>
<div class="mb-3">
    <label class="form-label fw-bold">
        Metode Pembayaran
    </label>

    <select
        name="metode_pembayaran"
        class="form-select"
        required>

        <option value="Cash">Cash</option>
        <option value="QRIS">QRIS</option>
        <option value="Transfer">Transfer</option>

    </select>
</div>

</div>

</div>

</div>




<!-- ===========================
RINGKASAN
=========================== -->

<div class="col-lg-5">

<div class="card border-0 shadow-sm rounded-4">

<div class="card-header bg-danger text-white py-3">

<h4 class="mb-0">

<i class="fa-solid fa-receipt"></i>

Ringkasan Pesanan

</h4>

</div>

<div class="card-body">


<div
id="checkoutCart">

<!-- nanti diisi javascript -->

</div>


<hr>


<div class="d-flex justify-content-between">

<span>

Subtotal

</span>

<strong id="subtotal">

Rp 0

</strong>

</div>


<div class="d-flex justify-content-between mt-2">

<span>

Biaya Layanan

</span>

<strong>

Rp 2.000

</strong>

</div>


<hr>


<div class="d-flex justify-content-between">

<h5>

Total

</h5>

<h4
class="text-danger"
id="grandTotal">

Rp 0

</h4>

</div>


<button

type="submit"

class="btn btn-danger w-100 mt-4 py-3 rounded-pill">

<i class="fa-solid fa-paper-plane"></i>

Buat Pesanan

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<!-- ==========================================
CHECKOUT DATA
========================================== -->

<input
type="hidden"
id="biayaLayanan"
value="2000">

<!-- ==========================================
MODAL KERANJANG KOSONG
========================================== -->

<div
class="modal fade"
id="cartKosong"
tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content border-0 rounded-4">

<div class="modal-body text-center p-5">

<i class="fa-solid fa-cart-shopping
fa-4x text-danger mb-4"></i>

<h4 class="fw-bold">

Keranjang Masih Kosong

</h4>

<p class="text-muted">

Silakan kembali ke halaman menu
untuk memilih makanan.

</p>

<a
href="index.php"
class="btn btn-danger rounded-pill px-4">

<i class="fa-solid fa-arrow-left"></i>

Kembali ke Menu

</a>

</div>

</div>

</div>

</div>

<!-- ==========================================
LOADING
========================================== -->

<div
class="loading d-none"
id="loadingCheckout">

</div>

<!-- ==========================================
BOOTSTRAP
========================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

const checkoutCart=document.getElementById("checkoutCart");

const subtotalEl=document.getElementById("subtotal");

const grandTotal=document.getElementById("grandTotal");

const cartData=document.getElementById("cartData");

const totalData=document.getElementById("totalData");

const biayaLayanan=2000;

/* ==========================================
   AMBIL CART DARI LOCAL STORAGE
========================================== */

let cart = JSON.parse(localStorage.getItem("cart")) || [];


/* ==========================================
   FORMAT RUPIAH
========================================== */

function rupiah(angka){

    return "Rp " + angka.toLocaleString("id-ID");

}


/* ==========================================
   RENDER CHECKOUT
========================================== */

function renderCheckout() {

    // Keranjang kosong
    if (cart.length === 0) {

        const modal = new bootstrap.Modal(
            document.getElementById("cartKosong")
        );

        modal.show();

        setTimeout(() => {
            window.location.href = "index.php";
        }, 2000);

        return;
    }

    let html = "";
    let subtotal = 0;
    let totalQty = 0;

    cart.forEach((item) => {

        const qty = parseInt(item.qty);
        const harga = parseInt(item.harga);

        const totalItem = qty * harga;

        subtotal += totalItem;
        totalQty += qty;

        html += `
        <div class="checkout-item">

            <img
                src="../assets/img/menu/${item.foto}"
                alt="${item.nama}"
                onerror="this.src='../assets/img/default-menu.png'">

            <div class="flex-grow-1">

                <h6 class="mb-1 fw-bold">
                    ${item.nama}
                </h6>

                <small class="text-danger">
                    ${rupiah(harga)}
                </small>

                <div class="d-flex justify-content-between align-items-center mt-2">

                    <span class="badge bg-danger">
                        ${qty} x
                    </span>

                    <strong class="text-dark">
                        ${rupiah(totalItem)}
                    </strong>

                </div>

            </div>

        </div>
        `;

    });

    // Tampilkan info total menu
    checkoutCart.innerHTML = `
        <div class="alert alert-light border mb-3">

            <div class="d-flex justify-content-between">

                <span>Total Menu</span>

                <strong>${totalQty} Item</strong>

            </div>

        </div>

        ${html}
    `;

    // Hitung subtotal & grand total
    subtotalEl.textContent = rupiah(subtotal);

    const grand = subtotal + biayaLayanan;

    grandTotal.textContent = rupiah(grand);

    totalData.value = grand;

    // Simpan JSON cart ke hidden input
    cartData.value = JSON.stringify(cart);

}


/* ==========================================
   HITUNG TOTAL ITEM
========================================== */

function totalItem(){

    let total=0;

    cart.forEach(item=>{

        total+=item.qty;

    });

    return total;

}


/* ==========================================
   INFO JUMLAH MENU
========================================== */

const info=document.createElement("div");

info.className="alert alert-light border mb-3";

info.innerHTML=`

<div class="d-flex justify-content-between">

<span>Total Menu</span>

<strong>

${totalItem()} Item

</strong>

</div>

`;

checkoutCart.before(info);


/* ==========================================
   SIMPAN JSON
========================================== */

cartData.value=JSON.stringify(cart);


/* ==========================================
   JALANKAN
========================================== */

renderCheckout();

/* ==========================================
   ELEMEN FORM
========================================== */

const form = document.getElementById("checkoutForm");

const tipePesanan = document.getElementById("tipePesanan");

const mejaBox = document.getElementById("mejaBox");

const alamatBox = document.getElementById("alamatBox");

const loading = document.getElementById("loadingCheckout");

const inputMeja = document.getElementById("inputMeja");

const inputAlamat = document.querySelector("textarea[name='alamat']");


/* ==========================================
   TAMPILKAN INPUT SESUAI TIPE PESANAN
========================================== */

function updateJenisPesanan(){

    const tipe = tipePesanan.value;

    mejaBox.classList.add("d-none");
    alamatBox.classList.add("d-none");

    inputMeja.required = false;
    inputAlamat.required = false;

    inputMeja.value = "";

    if(tipe === "Dine In"){

        mejaBox.classList.remove("d-none");

        inputMeja.required = true;

    }

    else if(tipe === "Delivery"){

        alamatBox.classList.remove("d-none");

        inputAlamat.required = true;

    }

    else if(tipe === "Take Away"){

        // tidak perlu alamat dan meja

    }

}


/* ==========================================
   EVENT PILIH TIPE PESANAN
========================================== */

tipePesanan.addEventListener("change",function(){

    updateJenisPesanan();

});


/* ==========================================
   VALIDASI CART
========================================== */

function validasiCart(){

    if(cart.length===0){

        alert("Keranjang masih kosong.");

        return false;

    }

    return true;

}


/* ==========================================
   VALIDASI FORM
========================================== */

function validasiForm(){

    if(!form.checkValidity()){

        form.reportValidity();

        return false;

    }

    return true;

}


/* ==========================================
   HITUNG GRAND TOTAL
========================================== */

function grandTotalValue(){

    let subtotal = 0;

    cart.forEach(item=>{

        subtotal += item.harga * item.qty;

    });

    return subtotal + biayaLayanan;

}


/* ==========================================
   SUBMIT FORM
========================================== */

form.addEventListener("submit", function(e){

    e.preventDefault();

    console.log("Submit jalan");

    cartData.value = JSON.stringify(cart);
    totalData.value = grandTotalValue();

    // langsung submit tanpa loading
    form.submit();

});


/* ==========================================
   INISIALISASI
========================================== */

updateJenisPesanan();




/* ==========================================
   CEK LOCAL STORAGE
========================================== */

window.addEventListener("load", function(){

    if(!localStorage.getItem("cart")){

        console.warn("Cart kosong.");

    }

});


/* ==========================================
   DEBUG
========================================== */

console.log("Checkout Loaded");

console.log(cart);



</script>

</body>

</html>