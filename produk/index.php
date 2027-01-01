```php
<?php
session_start();

if (!isset($_SESSION['kd_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../db.php';

// Pencarian produk
$cari = isset($_GET['cari'])
    ? mysqli_real_escape_string($conn, $_GET['cari'])
    : '';

$sql = "
    SELECT
        produk.*,
        kategori.nm_kategori,
        distributor.nm_distributor
    FROM produk
    LEFT JOIN kategori
        ON produk.kd_kategori = kategori.kd_kategori
    LEFT JOIN distributor
        ON produk.kd_distributor = distributor.kd_distributor
";

if ($cari != '') {
    $sql .= " WHERE
        produk.nama_produk LIKE '%$cari%'
        OR kategori.nm_kategori LIKE '%$cari%'
        OR distributor.nm_distributor LIKE '%$cari%'";
}

$sql .= " ORDER BY produk.kd_produk DESC";

$query = mysqli_query($conn, $sql);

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

    <title>Data Produk | SOLEVA SHOES</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: #f8f5ef;
        }

        .main-sidebar {
            background: #49352c;
        }

        .brand-link {
            background: #49352c;
            color: #fff !important;
            border-bottom: 1px solid rgba(255,255,255,.1);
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
            background: #fff;
            border-bottom: 1px solid #eee;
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
            color: #fff;
        }

        .btn-hapus {
            background: #b85c50;
            color: #fff;
        }

        .btn-edit:hover,
        .btn-hapus:hover {
            color: white;
            opacity: .85;
        }

        .info-box {
            border-radius: 8px;
            background: white;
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

        .foto-produk {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .badge-stok {
            background: #e5f7e9;
            color: #258443;
            padding: 6px 10px;
            border-radius: 5px;
        }

        .main-footer {
            background: white;
            border-top: 1px solid #eee;
        }

        .table-responsive {
            overflow-x: auto;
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

        <a href="../index.php" class="brand-link text-center">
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
                        <a href="index.php" class="nav-link active">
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
                    <i class="fas fa-shoe-prints mr-2"></i>
                    Data Produk
                </h1>
                <p class="text-muted mb-0">
                    Kelola seluruh produk SOLEVA SHOES
                </p>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <!-- JUMLAH PRODUK -->
                <div class="row">
                    <div class="col-md-4 col-sm-6">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-shoe-prints"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">Produk Ditemukan</span>
                                <span class="info-box-number">
                                    <?= $total; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABEL PRODUK -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title mt-2">
                            <i class="fas fa-box mr-1"></i>
                            Daftar Produk
                        </h3>

                        <div class="card-tools">
                            <a href="tambah.php" class="btn btn-tambah btn-sm">
                                <i class="fas fa-plus mr-1"></i>
                                Tambah Produk
                            </a>
                        </div>
                    </div>

                    <div class="card-body">

                        <!-- PENCARIAN -->
                        <form method="GET" class="mb-3">
                            <div class="input-group" style="max-width: 400px;">
                                <input
                                    type="text"
                                    name="cari"
                                    class="form-control"
                                    placeholder="Cari nama produk, kategori..."
                                    value="<?= htmlspecialchars($cari); ?>"
                                >

                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-dark">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>Nama Produk</th>
                                        <th>Kategori</th>
                                        <th>Distributor</th>
                                        <th>Harga Beli</th>
                                        <th>Harga Jual</th>
                                        <th>Stok</th>
                                        <th style="min-width: 125px;">Aksi</th>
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
                                            <?php if (
                                                !empty($data['foto']) &&
                                                file_exists('../uploads/' . $data['foto'])
                                            ) { ?>
                                                <img
                                                    src="../uploads/<?= htmlspecialchars($data['foto']); ?>"
                                                    class="foto-produk"
                                                    alt="Foto Sepatu"
                                                >
                                            <?php } else { ?>
                                                <span class="text-muted">Belum ada foto</span>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['nama_produk']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['nm_kategori'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['nm_distributor'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($data['harga_beli'], 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <span class="badge-stok">
                                                <?= $data['stok']; ?>
                                            </span>
                                        </td>

                                        <td>
                                            <a
                                                href="edit.php?id=<?= $data['kd_produk']; ?>"
                                                class="btn btn-edit btn-sm mb-1"
                                            >
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            <a
                                                href="hapus.php?id=<?= $data['kd_produk']; ?>"
                                                class="btn btn-hapus btn-sm mb-1"
                                                onclick="return confirm('Yakin ingin menghapus produk ini?')"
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
                                        <td colspan="9" class="text-center text-muted p-4">
                                            <i class="fas fa-box-open fa-2x mb-2"></i>
                                            <br>
                                            Produk tidak ditemukan.
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>

                            </table>
                        </div>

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
