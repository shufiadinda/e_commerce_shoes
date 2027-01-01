
<?php
session_start();

if (!isset($_SESSION['kd_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../db.php';

$query = mysqli_query($conn, "
    SELECT
        pembayaran.kd_pembayaran,
        pembayaran.invoice,
        pembayaran.tgl_bayar,
        pembayaran.kd_user,
        COUNT(detail_pembayaran.kd_detail_pembayaran) AS jumlah_item,
        COALESCE(
            SUM(detail_pembayaran.harga_jual * detail_pembayaran.qty), 0
        ) AS total_bayar
    FROM pembayaran
    LEFT JOIN detail_pembayaran
        ON pembayaran.kd_pembayaran = detail_pembayaran.kd_pembayaran
    GROUP BY
        pembayaran.kd_pembayaran,
        pembayaran.invoice,
        pembayaran.tgl_bayar,
        pembayaran.kd_user
    ORDER BY pembayaran.kd_pembayaran DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

$total_pembayaran = 0;
$total_invoice = mysqli_num_rows($query);
$total_item = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pembayaran | SOLEVA SHOES</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        body {
            background: #f8f5ef;
            font-family: Arial, sans-serif;
        }

        .main-sidebar {
            background: #49352c;
        }

        .brand-link {
            background: #49352c;
            border-bottom: 1px solid rgba(255,255,255,.1);
            text-align: center;
        }

        .brand-text {
            color: #fff !important;
            font-weight: bold !important;
            letter-spacing: 2px;
        }

        .user-panel {
            border-bottom: 1px solid rgba(255,255,255,.1) !important;
        }

        .user-panel .info a {
            color: #fff;
        }

        .nav-sidebar .nav-link {
            color: #eee2d9;
        }

        .nav-sidebar .nav-link.active {
            background: #b87558 !important;
            color: #fff !important;
        }

        .nav-sidebar .nav-link:hover {
            background: rgba(255,255,255,.1);
            color: #fff;
        }

        .content-wrapper {
            background: #f8f5ef;
        }

        .content-header h1 {
            color: #49352c;
            font-weight: 600;
        }

        .card {
            border-radius: 10px;
            border-top: 3px solid #b87558;
            box-shadow: 0 3px 12px rgba(73,53,44,.06);
        }

        .card-title {
            color: #49352c;
            font-weight: 600;
        }

        .info-box {
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(73,53,44,.06);
        }

        .info-box-icon {
            background: #b87558 !important;
            color: white !important;
            border-radius: 8px;
        }

        .table thead th {
            background: #49352c;
            color: white;
            border: none;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #faf3eb;
        }

        .invoice {
            color: #a85e38;
            font-weight: 600;
        }

        .badge-pembayaran {
            background: #f1e3d8;
            color: #8b5137;
            padding: 6px 10px;
            border-radius: 5px;
        }

        .main-footer {
            background: #fff;
            color: #8c7564;
            border-top: 1px solid #eee5dc;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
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
                    <i class="fas fa-user-circle mr-1"></i>
                    <?= htmlspecialchars($_SESSION['username'] ?? 'Administrator'); ?>
                </span>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar elevation-4">

        <a href="../index.php" class="brand-link">
            <span class="brand-text">SOLEVA SHOES</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-light"></i>
                </div>
                <div class="info">
                    <a href="#" class="d-block">
                        <?= htmlspecialchars($_SESSION['username'] ?? 'Administrator'); ?>
                    </a>
                    <small class="text-light">Administrator</small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                    <li class="nav-item">
                        <a href="../index.php" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="../produk/index.php" class="nav-link">
                            <i class="nav-icon fas fa-shoe-prints"></i>
                            <p>Data Produk</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../katalog/index.php" class="nav-link">
                            <i class="nav-icon fas fa-store"></i>
                            <p>Lihat Katalog</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../kategori/index.php" class="nav-link">
                            <i class="nav-icon fas fa-list"></i>
                            <p>Data Kategori</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../brand/index.php" class="nav-link">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Data Brand</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../distributor/index.php" class="nav-link">
                            <i class="nav-icon fas fa-truck"></i>
                            <p>Distributor</p>
                        </a>
                    </li>

                    <li class="nav-header">TRANSAKSI</li>

                    <li class="nav-item">
                        <a href="../keranjang/index.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>Keranjang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
                            <i class="nav-icon fas fa-credit-card"></i>
                            <p>Pembayaran</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../transaksi/index.php" class="nav-link">
                            <i class="nav-icon fas fa-receipt"></i>
                            <p>Transaksi</p>
                        </a>
                    </li>

                    <li class="nav-header">LAINNYA</li>

                    <li class="nav-item">
                        <a href="../laporan/index.php" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Laporan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <h1>
                    <i class="fas fa-credit-card mr-2"></i>
                    Data Pembayaran
                </h1>
                <p class="text-muted mb-0">
                    Daftar invoice dan total pembayaran pelanggan SOLEVA SHOES.
                </p>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <!-- Statistik -->
                <div class="row">

                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-file-invoice"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Invoice</span>
                                <span class="info-box-number">
                                    <?= $total_invoice; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Pembayaran</span>
                                <span class="info-box-number">
                                    Rp <?= number_format(
                                        (float)array_sum(array_column(
                                            mysqli_fetch_all($query, MYSQLI_ASSOC),
                                            'total_bayar'
                                        )), 0, ',', '.'
                                    ); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-box"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Jumlah Item</span>
                                <span class="info-box-number">
                                    <?php
                                    mysqli_data_seek($query, 0);
                                    $jumlah_semua_item = 0;
                                    while ($item = mysqli_fetch_assoc($query)) {
                                        $jumlah_semua_item += (int)$item['jumlah_item'];
                                    }
                                    echo $jumlah_semua_item;
                                    mysqli_data_seek($query, 0);
                                    ?>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Tabel Pembayaran -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list mr-2"></i>
                            Daftar Pembayaran
                        </h3>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Invoice</th>
                                    <th>Tanggal Bayar</th>
                                    <th>ID User</th>
                                    <th>Jumlah Item</th>
                                    <th>Total Pembayaran</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $no = 1;

                                if (mysqli_num_rows($query) > 0) {
                                    while ($data = mysqli_fetch_assoc($query)) {
                                        $total_pembayaran += (float)$data['total_bayar'];
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td class="invoice">
                                            <?= htmlspecialchars($data['invoice']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['tgl_bayar']); ?>
                                        </td>

                                        <td>
                                            <?= (int)$data['kd_user']; ?>
                                        </td>

                                        <td>
                                            <span class="badge-pembayaran">
                                                <?= (int)$data['jumlah_item']; ?> Item
                                            </span>
                                        </td>

                                        <td class="font-weight-bold">
                                            Rp <?= number_format(
                                                (float)$data['total_bayar'], 0, ',', '.'
                                            ); ?>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted p-4">
                                            <i class="fas fa-inbox fa-2x mb-2"></i>
                                            <br>
                                            Belum ada data pembayaran.
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </section>
    </div>

    <footer class="main-footer text-center">
        <strong>SOLEVA SHOES</strong> &copy; <?= date('Y'); ?>.
        All Rights Reserved.
    </footer>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
