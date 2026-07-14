/* ==========================================
   GEPREK SIGMA
   CART SCRIPT
========================================== */

let cart = [];

const biayaLayanan = 2000;

const cartBody = document.getElementById("cartBody");
const subtotalEl = document.getElementById("subtotal");
const totalEl = document.getElementById("grandTotal");
const badgeCart = document.getElementById("badge-cart");

/* ==========================================
FORMAT RUPIAH
========================================== */

function rupiah(angka) {
  return "Rp " + angka.toLocaleString("id-ID");
}

/* ==========================================
UPDATE BADGE
========================================== */

function updateBadge() {
  let total = 0;

  cart.forEach((item) => {
    total += item.qty;
  });

  badgeCart.textContent = total;

  if (total <= 0) {
    badgeCart.style.display = "none";
  } else {
    badgeCart.style.display = "flex";

    badgeCart.classList.remove("badge-pop");

    void badgeCart.offsetWidth;

    badgeCart.classList.add("badge-pop");
  }
}

/* ==========================================
HITUNG TOTAL
========================================== */

function hitungTotal() {
  let subtotal = 0;

  cart.forEach((item) => {
    subtotal += item.harga * item.qty;
  });

  subtotalEl.innerHTML = rupiah(subtotal);

  totalEl.innerHTML = rupiah(subtotal + biayaLayanan);
}

/* ==========================================
RENDER CART
========================================== */

function renderCart() {
  if (cart.length == 0) {
    cartBody.innerHTML = `

        <div class="text-center py-5 text-secondary">

            <i class="fa-solid fa-cart-shopping fa-4x mb-3"></i>

            <h5>Keranjang Masih Kosong</h5>

            <p>Pilih menu terlebih dahulu.</p>

        </div>

        `;

    subtotalEl.innerHTML = "Rp 0";

    totalEl.innerHTML = rupiah(biayaLayanan);

    updateBadge();

    return;
  }

  let html = "";

  cart.forEach((item, index) => {
    html += `

<div class="card border-0 shadow-sm mb-3">

<div class="card-body">

<div class="d-flex">

<img

src="../assets/img/menu/${item.foto}"

onerror="this.src='../assets/img/default-menu.png'"

width="70"

height="70"

class="rounded me-3"

style="object-fit:cover;">

<div class="flex-grow-1">

<h6 class="fw-bold mb-1">

${item.nama}

</h6>

<small class="text-danger">

${rupiah(item.harga)}

</small>

<div class="d-flex align-items-center mt-2">

<button

class="btn btn-outline-danger btn-sm"

onclick="kurangQty(${index})">

<i class="fa-solid fa-minus"></i>

</button>

<span class="mx-3 fw-bold">

${item.qty}

</span>

<button

class="btn btn-danger btn-sm"

onclick="tambahQty(${index})">

<i class="fa-solid fa-plus"></i>

</button>

<button

class="btn btn-outline-secondary btn-sm ms-auto"

onclick="hapusItem(${index})">

<i class="fa-solid fa-trash"></i>

</button>

</div>

</div>

</div>

</div>

</div>

`;
  });

  cartBody.innerHTML = html;

  updateBadge();

  hitungTotal();
}

/* ==========================================
TAMBAH ITEM
========================================== */

document.querySelectorAll(".btn-add").forEach((btn) => {
  btn.addEventListener("click", function () {
    const id = this.dataset.id;

    const nama = this.dataset.nama;

    const harga = parseInt(this.dataset.harga);

    const foto = this.dataset.foto;

    const cek = cart.find((item) => item.id == id);

    if (cek) {
      cek.qty++;
    } else {
      cart.push({
        id: id,

        nama: nama,

        harga: harga,

        foto: foto,

        qty: 1,
      });
    }

    renderCart();
  });
});

/* ==========================================
TAMBAH QTY
========================================== */

function tambahQty(index) {
  cart[index].qty++;

  renderCart();
}

/* ==========================================
KURANG QTY
========================================== */

function kurangQty(index) {
  cart[index].qty--;

  if (cart[index].qty <= 0) {
    cart.splice(index, 1);
  }

  renderCart();
}

/* ==========================================
HAPUS
========================================== */

function hapusItem(index) {
  cart.splice(index, 1);

  renderCart();
}

/* ==========================================
SEARCH
========================================== */

const search = document.getElementById("searchMenu");

if (search) {
  search.addEventListener("keyup", function () {
    let keyword = this.value.toLowerCase();

    let menu = document.querySelectorAll(".menu-item");

    let ditemukan = 0;

    menu.forEach((item) => {
      let nama = item.dataset.nama;

      if (nama.includes(keyword)) {
        item.style.display = "block";

        ditemukan++;
      } else {
        item.style.display = "none";
      }
    });

    const kosong = document.getElementById("menuKosong");

    if (kosong) {
      if (ditemukan == 0) {
        kosong.classList.remove("d-none");
      } else {
        kosong.classList.add("d-none");
      }
    }
  });
}

/* ==========================================
FILTER KATEGORI
========================================== */

document.querySelectorAll(".kategori-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    document.querySelectorAll(".kategori-btn").forEach((x) => {
      x.classList.remove("active");

      x.classList.remove("btn-danger");

      x.classList.add("btn-outline-danger");
    });

    this.classList.add("active");

    this.classList.remove("btn-outline-danger");

    this.classList.add("btn-danger");

    const kategori = this.dataset.kategori;

    let ditemukan = 0;

    document.querySelectorAll(".menu-item").forEach((item) => {
      if (kategori == "all") {
        item.style.display = "block";

        ditemukan++;
      } else {
        if (item.dataset.kategori == kategori) {
          item.style.display = "block";

          ditemukan++;
        } else {
          item.style.display = "none";
        }
      }
    });

    const kosong = document.getElementById("menuKosong");

    if (kosong) {
      if (ditemukan == 0) {
        kosong.classList.remove("d-none");
      } else {
        kosong.classList.add("d-none");
      }
    }
  });
});

/* ==========================================
CHECKOUT
========================================== */

const checkout = document.getElementById("checkoutBtn");

if (checkout) {
  checkout.addEventListener("click", function () {
    if (cart.length == 0) {
      alert("Keranjang masih kosong.");

      return;
    }

    localStorage.setItem("cart", JSON.stringify(cart));

    window.location.href = "checkout.php";
  });
}

/* ==========================================
INIT
========================================== */

renderCart();
