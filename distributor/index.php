```php
<?php
session_start();

if (!isset($_SESSION['kd_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../db.php';

$query = mysqli_query($conn, "
    SELECT * FROM distributor
    ORDER BY kd_distributor DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

$total = mysqli_num_rows($query);
$namaAdmin = $_SESSION['username'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Distributor | SOLEVA SHOES</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: #f8f5ef;
        }

        .main-sidebar,
        .brand-link {
            background: #49352c;
        }

        .brand-link {
            color: white !important;
            border-bottom: 1px solid rgba(255,255,255,.1);
            text-align: center;
        }

        .brand-text {
            font-weight: 600 !important;
            letter-spacing: 1px;
        }

        .nav-sidebar .nav-link {
            color: #eee !important;
        }

        .nav-sidebar .nav-link.active {
            background: #b87558 !important;
            color: white !important;
        }

        .nav-sidebar .nav-link:hover {
            background: rgba(255,255,255,.12);
        }

        .content-wrapper {
            background: #f8f5ef;
        }

        .content-header h1 {
            color: #49352c;
            font-weight: 600;
        }

        .card {
            border-radius: 8px;
            border-top: 3px solid #b87558;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .card-header {
            background: white;
        }

        .card-title {
            color: #49352c;
            font-weight: 600;
        }

        .btn-tambah {
            background: #b87558;
            color: white;
        }

        .btn-tambah:hover {
            background: #a46549;
            color: white;
        }

        .btn-edit {
            background: #d5a36b;
            color: white;
        }

        .btn-hapus {
            background: #b85c50;
            color: white;
        }

        .btn-edit:hover,
        .btn-hapus:hover {
            color: white;
            opacity: .85;
        }

        .info-box {
            background: white;
            border-radius: 8px;
        }

        .info-box-icon {
            background: #b87558;
            color: white;
        }

        .table thead th {
            background: #49352c;
            color: white;
            border: none;
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #fff7f0;
        }

        .main-footer {
            background: white;
            border-top: 1px solid #eee;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="nav-link">
                    <i class="fas fa-user-circle mr-1"></i>
                    <?= htmlspecialchars($namaAdmin); ?>
                </span>
            </li>
        </ul>
    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="../index.php" class="brand-link">
            <span class="brand-text">SOLEVA SHOES</span>
        </a>

        <div class="sidebar">

            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>

                <div class="info">
                    <a href="#" class="d-block">
                        <?= htmlspecialchars($namaAdmin); ?>
                    </a>
                    <small class="text-light">Administrator</small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview" role="menu">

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
                        <a href="index.php" class="nav-link active">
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
                        <a href="../pembayaran/index.php" class="nav-link">
                            <i class="nav-icon fas fa-money-bill"></i>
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
                        <a href="../logout.php" class="nav-link"
                           onclick="return confirm('Yakin ingin logout?')">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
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
                <h1>
                    <i class="fas fa-truck mr-2"></i>
                    Data Distributor
                </h1>

                <p class="text-muted mb-0">
                    Kelola data pemasok sepatu SOLEVA SHOES
                </p>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <!-- TOTAL DISTRIBUTOR -->
                <div class="row">
                    <div class="col-md-4 col-sm-6">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-truck"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Total Distributor</span>
                                <span class="info-box-number">
                                    <?= $total; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DAFTAR DISTRIBUTOR -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title mt-2">
                            <i class="fas fa-building mr-1"></i>
                            Daftar Distributor
                        </h3>

                        <div class="card-tools">
                            <a href="tambah.php" class="btn btn-tambah btn-sm">
                                <i class="fas fa-plus mr-1"></i>
                                Tambah Distributor
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover">

                            <thead>
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Distributor</th>
                                    <th>Alamat</th>
                                    <th>No. HP</th>
                                    <th>Email</th>
                                    <th>Nama Sales</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php
                            $no = 1;

                            if ($total > 0) {
                                while ($data = mysqli_fetch_assoc($query)) {
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($data['nm_distributor']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['alamat'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['no_hp'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['email'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['nm_sales'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <a
                                            class="btn btn-edit btn-sm mb-1"
                                            href="edit.php?id=<?= $data['kd_distributor']; ?>"
                                        >
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <a
                                            class="btn btn-hapus btn-sm mb-1"
                                            href="hapus.php?id=<?= $data['kd_distributor']; ?>"
                                            onclick="return confirm('Yakin ingin menghapus distributor ini?')"
                                        >
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted p-4">
                                        <i class="fas fa-truck fa-2x mb-2"></i>
                                        <br>
                                        Belum ada data distributor.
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
        <strong>Copyright &copy; 2026 SOLEVA SHOES.</strong>
        All rights reserved.
    </footer>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
```