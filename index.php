<?php
include 'db.php';

function totalData($conn, $tabel) {
    $hasil = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $tabel");
    if (!$hasil) return 0;
    return mysqli_fetch_assoc($hasil)['total'];
}

$total_produk = totalData($conn, 'produk');
$total_kategori = totalData($conn, 'kategori');
$total_brand = totalData($conn, 'brand');
$total_distributor = totalData($conn, 'distributor');
$total_keranjang = totalData($conn, 'keranjang_belanja');
$total_pembayaran = totalData($conn, 'pembayaran');

$produk = mysqli_query($conn, "
    SELECT produk.*, kategori.nm_kategori
    FROM produk
    LEFT JOIN kategori
    ON produk.kd_kategori = kategori.kd_kategori
    ORDER BY produk.kd_produk DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shoes Store | Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f5f3ef;
    color: #252525;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: #191919;
    color: white;
    padding: 28px 18px;
}

.logo {
    font-size: 23px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.logo span {
    color: #f5a623;
}

.tagline {
    font-size: 11px;
    color: #999;
    margin-bottom: 38px;
}

.menu-title {
    color: #888;
    font-size: 11px;
    margin: 25px 10px 12px;
    letter-spacing: 1.5px;
}
.sidebar a {
    display: flex;
    flex-direction: row;
    align-items: center;
    width: 100%;
    box-sizing: border-box;
    gap: 12px;
    padding: 13px 14px;
    margin-bottom: 7px;
    color: #c9c9c9;
    text-decoration: none;
    border-radius: 9px;
    font-size: 14px;
    white-space: nowrap;
    transition: .2s;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: #191919;
    color: white;
    padding: 28px 18px;
    box-sizing: border-box;
    overflow-y: auto;
    overflow-x: hidden;
}
.sidebar a:hover,
.sidebar a.active {
    background: #f5a623;
    color: #191919;
    font-weight: 700;
}

.main {
    margin-left: 250px;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
}

.topbar h2 {
    font-size: 25px;
}

.topbar p {
    color: #888;
    font-size: 13px;
    margin-top: 5px;
}

.admin {
    background: white;
    padding: 10px 17px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
}

.hero {
    background: #242424;
    color: white;
    border-radius: 18px;
    padding: 35px;
    min-height: 220px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    position: relative;
}

.hero-content {
    max-width: 550px;
    z-index: 1;
}

.hero small {
    color: #f5a623;
    font-weight: bold;
    letter-spacing: 2px;
}

.hero h1 {
    font-size: 32px;
    margin: 15px 0;
}

.hero p {
    color: #c9c9c9;
    line-height: 1.7;
    font-size: 14px;
}

.hero-icon {
    font-size: 105px;
    transform: rotate(-18deg);
    margin-right: 30px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin: 25px 0;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 3px 12px rgba(0,0,0,.04);
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-icon {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: #fff0d5;
    font-size: 21px;
}

.stat-card p {
    color: #888;
    font-size: 13px;
    margin-top: 17px;
}

.stat-card h2 {
    font-size: 28px;
    margin-top: 5px;
}

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 30px 0 17px;
}

.section-title h3 {
    font-size: 19px;
}

.section-title a {
    color: #c47b0b;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.content-card {
    background: white;
    padding: 22px;
    border-radius: 15px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th {
    text-align: left;
    padding: 14px;
    color: #888;
    font-size: 12px;
    border-bottom: 1px solid #eee;
}

td {
    padding: 15px 14px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 13px;
}

.price {
    color: #b87914;
    font-weight: 700;
}

.badge-stock {
    background: #e8f6eb;
    color: #288344;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
}

.empty {
    text-align: center;
    color: #999;
    padding: 25px;
}

.footer {
    text-align: center;
    color: #999;
    font-size: 12px;
    margin-top: 35px;
}

@media(max-width: 950px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .sidebar a {
        display: inline-flex;
        padding: 10px;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .hero {
        padding: 25px;
    }

    .hero h1 {
        font-size: 24px;
    }

    .hero-icon {
        font-size: 60px;
        margin-right: 0;
    }

    .stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .stat-card {
        padding: 15px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">SHOES<span>.</span>STORE</div>
    <div class="tagline">PREMIUM FOOTWEAR COLLECTION</div>

    <div class="menu-title">MENU UTAMA</div>

    
<a href="index.php" class="active">🏠 Dashboard</a>
<a href="produk/index.php">👟 Data Produk</a>
<a href="katalog/index.php">🛍️ Lihat Katalog</a>
<a href="kategori/index.php">📂 Data Kategori</a>
<a href="brand/index.php">🏷️ Data Brand</a>
<a href="distributor/index.php">🏢 Distributor</a>


    <div class="menu-title">TRANSAKSI</div>

    <a href="keranjang/index.php">🛒 Keranjang</a>
    <a href="pembayaran/index.php">💳 Pembayaran</a>
    <a href="transaksi/index.php">🧾 Transaksi</a>

    <div class="menu-title">LAINNYA</div>

    <a href="laporan/index.php">📊 Laporan</a>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h2>Dashboard</h2>
            <p>Selamat datang di halaman pengelolaan Shoes Store.</p>
        </div>
        <div class="admin">👤 Administrator</div>
    </div>

    <section class="hero">
        <div class="hero-content">
            <small>WELCOME TO SHOES STORE</small>
            <h1>Step Into Your Style.</h1>
            <p>
                Kelola koleksi sepatu, produk, transaksi,
                dan aktivitas toko dengan mudah melalui
                satu dashboard.
            </p>
        </div>
        <div class="hero-icon">👟</div>
    </section>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-top">
                <span>📦</span>
                <div class="stat-icon">👟</div>
            </div>
            <p>Total Produk</p>
            <h2><?= $total_produk; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>📂</span>
                <div class="stat-icon">📁</div>
            </div>
            <p>Total Kategori</p>
            <h2><?= $total_kategori; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>🏷️</span>
                <div class="stat-icon">🏷️</div>
            </div>
            <p>Total Brand</p>
            <h2><?= $total_brand; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>🏢</span>
                <div class="stat-icon">🏢</div>
            </div>
            <p>Total Distributor</p>
            <h2><?= $total_distributor; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>🛒</span>
                <div class="stat-icon">🛒</div>
            </div>
            <p>Keranjang</p>
            <h2><?= $total_keranjang; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>💳</span>
                <div class="stat-icon">💳</div>
            </div>
            <p>Pembayaran</p>
            <h2><?= $total_pembayaran; ?></h2>
        </div>

    </section>

    <div class="section-title">
        <h3>Produk Terbaru</h3>
        <a href="produk/index.php">Lihat Semua →</a>
    </div>

    <div class="content-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($produk && mysqli_num_rows($produk) > 0) {
                    $no = 1;
                    while ($data = mysqli_fetch_assoc($produk)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['nama_produk']); ?></td>
                    <td><?= htmlspecialchars($data['nm_kategori'] ?? '-'); ?></td>
                    <td class="price">
                        Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?>
                    </td>
                    <td>
                        <span class="badge-stock">
                            <?= (int)$data['stok']; ?> tersedia
                        </span>
                    </td>
                </tr>
                <?php } } else { ?>
                <tr>
                    <td colspan="5" class="empty">Belum ada produk.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        © 2026 Shoes Store. All Rights Reserved.
    </div>

</main>

</body>
</html>