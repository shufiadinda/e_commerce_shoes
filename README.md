# 👟 SOLEVA SHOES — E-Commerce Website

## 📌 Deskripsi Project

SOLEVA SHOES merupakan aplikasi e-commerce berbasis website untuk penjualan sepatu. Aplikasi ini dibuat menggunakan PHP Native dan MySQL dengan XAMPP sebagai server lokal.

Website memiliki dua jenis pengguna, yaitu Admin dan Pelanggan. Admin dapat mengelola data toko melalui panel AdminLTE 3.2, sedangkan pelanggan dapat melihat katalog, memasukkan produk ke keranjang, melakukan checkout, dan melihat pesanan.

## ✨ Fitur Aplikasi

### Admin
- Login dan Logout Admin.
- Dashboard Admin.
- Manajemen Produk (CRUD).
- Manajemen Kategori (CRUD).
- Manajemen Brand (CRUD).
- Manajemen Distributor (CRUD).
- Melihat Katalog Produk.
- Melihat Keranjang Pelanggan.
- Mengelola Pembayaran.
- Mengelola Transaksi.
- Melihat Detail Transaksi.
- Mengubah Status Pesanan.
- Laporan Penjualan.
- Filter Laporan berdasarkan Tanggal.
- Grafik Penjualan Bulanan.
- Cetak Laporan.
- Cetak Nota Transaksi.

### Pelanggan
- Login dan Logout Pelanggan.
- Melihat Katalog Sepatu.
- Memilih Produk.
- Memilih Warna dan Ukuran.
- Menambahkan Produk ke Keranjang.
- Checkout Pesanan.
- Pembayaran Transfer Bank dan COD.
- Melihat Pesanan Saya.
- Melihat Status Pesanan.

## 🛠️ Teknologi

- PHP Native
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap
- AdminLTE 3.2
- Chart.js
- Font Awesome
- XAMPP
- Git dan GitHub

## 🗄️ Database

Nama database: `toko_online`

Tabel utama yang digunakan dalam aplikasi:

| No. | Nama Tabel |
|---|---|
| 1 | user |
| 2 | produk |
| 3 | kategori |
| 4 | brand |
| 5 | distributor |
| 6 | keranjang_belanja |
| 7 | pembayaran |
| 8 | detail_pembayaran |
| 9 | warna |
| 10 | ukuran |

*Pastikan daftar tabel disesuaikan dengan struktur database yang digunakan.*

## 📂 Struktur Folder

```text
e_commerce_shoes/
│
├── brand/
├── distributor/
├── katalog/
├── kategori/
├── keranjang/
├── laporan/
├── pembayaran/
├── produk/
├── transaksi/
├── uploads/
│
├── db.php
├── index.php
├── login.php
├── logout.php
└── README.md
```

## 🚀 Cara Menjalankan Aplikasi

1. Install XAMPP.
2. Jalankan Apache dan MySQL.
3. Letakkan folder `e_commerce_shoes` di dalam `htdocs`.
4. Buka phpMyAdmin.
5. Buat database dengan nama `toko_online`.
6. Import file database SQL proyek ke database tersebut.
7. Periksa konfigurasi koneksi database pada `db.php`.
8. Pastikan komputer terhubung ke internet agar CDN AdminLTE dapat dimuat.
9. Buka browser dan akses:

   `http://localhost/e_commerce_shoes/`

## 🎨 Tampilan Admin

Panel Admin menggunakan AdminLTE 3.2 dengan tema warna cokelat khas SOLEVA SHOES.

## 👥 Anggota Kelompok

| No. | Nama Lengkap | NIM |
|---|---|---|
| 1 | Nabila Safitri Rangkuti | 2522105076 |
| 2 | Shufi Adinda Nauli | 2522105078 |
| 3 | Nabila Safitra Rangkkuti | 2522105079 |

## 🌐 Repository GitHub

https://github.com/shufiadinda/e_commerce_shoes.git

---

**SOLEVA SHOES — Step Into Your Style.**