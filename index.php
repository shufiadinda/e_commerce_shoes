
<?php
session_start();

if (!isset($_SESSION['kd_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'db.php';

function totalData($conn, $tabel) {
    $tabelDiizinkan = [
        'produk', 'kategori', 'brand',
        'distributor', 'keranjang_belanja', 'pembayaran'
    ];

    if (!in_array($tabel, $tabelDiizinkan)) {
        return 0;
    }

    $hasil = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$tabel`");

    if (!$hasil) {
        return 0;
    }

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

$namaAdmin = $_SESSION['username'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SOLEVA SHOES | Dashboard Admin</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AdminLTE 3 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
        }

        .brand-link {
            text-align: center;
            background: #49352c;
        }

        .brand-text {
            font-weight: bold !important;
            letter-spacing: 2px;
            color: #f2d5ae;
        }

        .main-sidebar {
            background: #49352c;
        }

        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
            background-color: #b87558;
            color: white;
        }

        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link {
            color: #eee4dc;
        }

        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link:hover {
            background: #735344;
            color: white;
        }

        .nav-header {
            color: #d5a36b !important;
            font-weight: bold;
        }

        .content-wrapper {
            background: #f8f5ef;
        }

        .content-header h1 {
            color: #49352c;
            font-weight: 600;
        }

        .small-box {
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,.07);
        }

        .small-box .inner h3 {
            font-weight: bold;
        }

        .bg-soleva {
            background: #b87558 !important;
            color: white !important;
        }

        .bg-brown {
            background: #49352c !important;
            color: white !important;
        }

        .bg-gold {
            background: #d5a36b !important;
            color: white !important;
        }

        .bg-soft {
            background: #8c7564 !important;
            color: white !important;
        }

        .card {
            border-radius: 8px;
            border-top: 3px solid #b87558;
        }

        .card-title {
            font-weight: 600;
            color: #49352c;
        }

        .table thead th {
            background: #f5eee6;
            color: #49352c;
        }

        .main-footer {
            background: white;
            color: #8b8179;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="nav-link">
                    <i class="fas fa-user-circle"></i>
                    <?= htmlspecialchars($namaAdmin); ?>
                </span>
            </li>

            <li class="nav-item">
                <a href="logout.php" class="nav-link text-danger"
                   onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>

    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="index.php" class="brand-link">
            <span class="brand-text">SOLEVA SHOES</span>
        </a>

        <div class="sidebar">

            <!-- ADMIN PROFILE -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-light"></i>
                </div>

                <div class="info">
                    <a href="#" class="d-block">
                        <?= htmlspecialchars($namaAdmin); ?>
                    </a>
                    <small class="text-light">Administrator</small>
                </div>
            </div>

            <!-- MENU -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview" role="menu">

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="produk/index.php" class="nav-link">
                            <i class="nav-icon fas fa-shoe-prints"></i>
                            <p>Data Produk</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="katalog/index.php" class="nav-link">
                            <i class="nav-icon fas fa-store"></i>
                            <p>Lihat Katalog</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="kategori/index.php" class="nav-link">
                            <i class="nav-icon fas fa-list"></i>
                            <p>Data Kategori</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="brand/index.php" class="nav-link">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Data Brand</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="distributor/index.php" class="nav-link">
                            <i class="nav-icon fas fa-truck"></i>
                            <p>Distributor</p>
                        </a>
                    </li>

                    <li class="nav-header">TRANSAKSI</li>

                    <li class="nav-item">
                        <a href="keranjang/index.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Keranjang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pembayaran/index.php" class="nav-link">
                            <i class="nav-icon fas fa-credit-card"></i>
                            <p>Pembayaran</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="transaksi/index.php" class="nav-link">
                            <i class="nav-icon fas fa-receipt"></i>
                            <p>Transaksi</p>
                        </a>
                    </li>

                    <li class="nav-header">LAINNYA</li>

                    <li class="nav-item">
                        <a href="laporan/index.php" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Laporan</p>
                        </a>
                    </li>

                </ul>
            </nav>

        </div>
    </aside>

    <!-- CONTENT -->
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Dashboard Admin</h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item active">
                                Dashboard
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <!-- WELCOME -->
                <div class="card">
                    <div class="card-body">
                        <h4 style="color:#49352c;font-weight:bold;">
                            Selamat Datang di SOLEVA SHOES!
                        </h4>

                        <p class="mb-0 text-muted">
                            Kelola produk, kategori, pelanggan, pembayaran,
                            dan transaksi toko melalui halaman administrasi.
                        </p>
                    </div>
                </div>

                <!-- STATISTIK -->
                <div class="row">

                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-soleva">
                            <div class="inner">
                                <h3><?= $total_produk; ?></h3>
                                <p>Total Produk</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-shoe-prints"></i>
                            </div>
                            <a href="produk/index.php" class="small-box-footer">
                                Kelola Produk <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-brown">
                            <div class="inner">
                                <h3><?= $total_kategori; ?></h3>
                                <p>Total Kategori</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-list"></i>
                            </div>
                            <a href="kategori/index.php" class="small-box-footer">
                                Kelola Kategori <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-gold">
                            <div class="inner">
                                <h3><?= $total_brand; ?></h3>
                                <p>Total Brand</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-tags"></i>
                            </div>
                            <a href="brand/index.php" class="small-box-footer">
                                Kelola Brand <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-soft">
                            <div class="inner">
                                <h3><?= $total_distributor; ?></h3>
                                <p>Total Distributor</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <a href="distributor/index.php" class="small-box-footer">
                                Kelola Distributor <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-soleva">
                            <div class="inner">
                                <h3><?= $total_keranjang; ?></h3>
                                <p>Total Keranjang</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <a href="keranjang/index.php" class="small-box-footer">
                                Lihat Keranjang <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-6">
                        <div class="small-box bg-brown">
                            <div class="inner">
                                <h3><?= $total_pembayaran; ?></h3>
                                <p>Total Pembayaran</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <a href="pembayaran/index.php" class="small-box-footer">
                                Lihat Pembayaran <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- PRODUK TERBARU -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-shoe-prints mr-2"></i>
                            Produk Terbaru
                        </h3>

                        <div class="card-tools">
                            <a href="produk/index.php"
                               class="btn btn-sm text-white"
                               style="background:#b87558;">
                                Lihat Semua
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap">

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
                                <?php if ($produk && mysqli_num_rows($produk) > 0): ?>
                                    <?php $no = 1; ?>

                                    <?php while ($data = mysqli_fetch_assoc($produk)): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= htmlspecialchars($data['nama_produk']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($data['nm_kategori'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <span class="badge badge-success">
                                                    <?= (int)$data['stok']; ?> tersedia
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center p-4">
                                            Belum ada produk.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>
        </section>

    </div>

    <!-- FOOTER -->
    <footer class="main-footer text-sm">
        <strong>Copyright &copy; 2026 SOLEVA SHOES.</strong>
        All rights reserved.
        <div class="float-right d-none d-sm-inline-block">
            Admin Panel
        </div>
    </footer>

</div>

<!-- JAVASCRIPT ADMINLTE -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
