<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['kd_user'])) {
    die("Silakan login terlebih dahulu.");
}

$kd_user = (int) $_SESSION['kd_user'];
$kd_produk = (int) ($_POST['kd_produk'] ?? 0);
$kd_warna = (int) ($_POST['kd_warna'] ?? 0);
$kd_ukuran = (int) ($_POST['kd_ukuran'] ?? 0);
$qty = (int) ($_POST['qty'] ?? 0);

// Validasi input
if ($kd_produk <= 0 || $kd_warna <= 0 ||
    $kd_ukuran <= 0 || $qty <= 0) {
    die("Data produk, warna, ukuran, atau jumlah tidak valid.");
}

// Periksa produk dan stok
$stmt = mysqli_prepare($conn, "
    SELECT stok FROM produk
    WHERE kd_produk = ?
");

mysqli_stmt_bind_param($stmt, "i", $kd_produk);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$produk) {
    die("Produk tidak ditemukan.");
}

if ($qty > (int)$produk['stok']) {
    die("Jumlah pembelian melebihi stok.");
}

// Simpan ke keranjang
$stmt = mysqli_prepare($conn, "
    INSERT INTO keranjang_belanja
    (kd_user, kd_produk, kd_warna, kd_ukuran, qty)
    VALUES (?, ?, ?, ?, ?)
");

mysqli_stmt_bind_param(
    $stmt,
    "iiiii",
    $kd_user,
    $kd_produk,
    $kd_warna,
    $kd_ukuran,
    $qty
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    echo "<script>
        alert('Produk berhasil ditambahkan ke keranjang!');
        window.location='index.php';
    </script>";
    exit;
}

die("Gagal menambahkan produk: " . mysqli_stmt_error($stmt));
?>