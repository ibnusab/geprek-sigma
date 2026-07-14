<p align="center">
  <img src="assets/img/logo.png" alt="Logo Geprek Sigma" width="170">
</p>

<h1 align="center">🍗 Geprek Sigma</h1>

<p align="center">
  <strong>Website Pemesanan Makanan UMKM Berbasis PHP Native</strong>
</p>

<p align="center">
  Project Mata Kuliah Pengembangan Aplikasi Web
</p>

---

## 📖 Deskripsi

**Geprek Sigma** merupakan aplikasi pemesanan makanan berbasis web yang dirancang untuk membantu UMKM dalam mengelola penjualan secara digital.

Pelanggan dapat melihat menu, memesan makanan, melakukan checkout, dan melihat status pesanan. Admin dapat mengelola menu, kategori, pesanan, serta mencetak laporan menggunakan **Dompdf**.

---

# ✨ Fitur Utama

## 👥 Pelanggan

- 🍗 Melihat daftar menu
- 🛒 Keranjang Belanja
- ➕ Tambah & Kurangi Jumlah Pesanan
- 💰 Checkout
- 📍 Input Data Pemesan
- 📱 Nomor WhatsApp
- 📝 Catatan Pesanan
- 📦 Detail Pesanan
- 📄 Riwayat Pesanan

---

## 👨‍💼 Admin

- 🔐 Login Admin
- 📊 Dashboard
- 🍗 CRUD Menu
- 📂 CRUD Kategori
- 📦 Kelola Pesanan
- 🔄 Update Status Pesanan
- 👀 Detail Pesanan
- 🧾 Cetak Struk
- 📄 Cetak Laporan PDF

---

# 🛠️ Teknologi

- PHP Native
- MySQL
- Bootstrap 5
- HTML5
- CSS3
- JavaScript
- Font Awesome
- Bootstrap Icons
- Dompdf
- Composer
- XAMPP

---

# 📁 Struktur Folder

```text
geprek-sigma/
│
├── admin/
│   ├── dashboard.php
│   ├── menu.php
│   ├── kategori.php
│   ├── pesanan.php
│   ├── laporan.php
│   ├── detail_pesanan.php
│   ├── cetak_struk.php
│   ├── cetak_laporan.php
│   └── login.php
│
├── assets/
│   ├── css/
│   ├── js/
│   ├── img/
│   └── upload/
│
├── config/
│   └── koneksi.php
│
├── customer/
│   ├── index.php
│   ├── checkout.php
│   ├── detail_pesanan.php
│   └── proses_checkout.php
│
├── vendor/
│
├── composer.json
├── composer.lock
├── geprek_sigma.sql
└── README.md
```

---

# 📷 Tampilan Aplikasi

## 🏠 Halaman Pelanggan

> Tambahkan screenshot halaman customer.

---

## 🛒 Checkout

> Tambahkan screenshot checkout.

---

## 📊 Dashboard Admin

> Tambahkan screenshot dashboard admin.

---

## 📦 Data Pesanan

> Tambahkan screenshot halaman pesanan.

---

## 📄 Cetak Laporan

> Tambahkan screenshot laporan PDF.

---

# ⚙️ Instalasi

## Clone Repository

```bash
git clone https://github.com/ibnusab/geprek-sigma.git
```

## Masuk Folder

```bash
cd geprek-sigma
```

## Install Dependency

```bash
composer install
```

## Import Database

Import file:

```
geprek_sigma.sql
```

menggunakan **phpMyAdmin**.

## Jalankan XAMPP

Aktifkan:

- Apache
- MySQL

## Akses Website

Pelanggan

```
http://localhost/geprek-sigma/customer
```

Admin

```
http://localhost/geprek-sigma/admin
```

---

# 📄 Laporan PDF

Project ini menggunakan **Dompdf** untuk mencetak:

- Laporan Penjualan
- Struk Pembelian

---

# 📌 Fitur yang Dikembangkan

- ✅ Dashboard Admin
- ✅ Manajemen Menu
- ✅ Manajemen Kategori
- ✅ Keranjang Belanja
- ✅ Checkout
- ✅ Detail Pesanan
- ✅ Status Pesanan
- ✅ Cetak Struk
- ✅ Laporan PDF
- ✅ Responsive Bootstrap 5

---

# 🗄️ Database

Database menggunakan **MySQL** dengan file:

```
geprek_sigma.sql
```

---

# 👨‍💻 Pengembang

**Ibnu Sabrian**

Project ini dibuat sebagai media pembelajaran dan portofolio pengembangan aplikasi web menggunakan PHP Native.

---

# 📜 Lisensi

Project ini dibuat untuk keperluan pembelajaran dan pengembangan portofolio.
