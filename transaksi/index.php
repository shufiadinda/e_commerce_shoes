
<?php
session_start();

if (!isset($_SESSION['kd_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../db.php';

// Memproses perubahan status transaksi
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_status'])) {
    $id = (int) ($_POST['kd_pembayaran'] ?? 0);
    $status_pembayaran = $_POST['status_pembayaran'] ?? '';
    $status_pesanan = $_POST['status_pesanan'] ?? '';

    $daftar_pembayaran = [
        'Belum Dibayar',
        'Menunggu Konfirmasi',
        'Lunas',
        'Ditolak'
    ];

    $daftar_pesanan = [
        'Menunggu Diproses',
        'Diproses',
        'Dikirim',
        'Selesai',
        'Dibatalkan'
    ];

    if (
        $id > 0 &&
        in_array($status_pembayaran, $daftar_pembayaran, true) &&
        in_array($status_pesanan, $daftar_pesanan, true)
    ) {
        $stmt = mysqli_prepare($conn, "
            UPDATE pembayaran
            SET status_pembayaran = ?,
                status_pesanan = ?
            WHERE kd_pembayaran = ?
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "ssi",
            $status_pembayaran,
            $status_pesanan,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Status transaksi berhasil diperbarui.";
        } else {
            $pesan = "Gagal memperbarui status transaksi.";
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Data status transaksi tidak valid.";
    }
}

// Mengambil data transaksi
$query = mysqli_query($conn, "
    SELECT
        p.kd_pembayaran,
        p.invoice,
        p.tgl_bayar,
        p.metode_pembayaran,
        p.status_pembayaran,
        p.status_pesanan,
        u.username,
        COALESCE(t.total, 0) AS total
    FROM pembayaran p
    LEFT JOIN user u
        ON p.kd_user = u.kd_user
    LEFT JOIN (
        SELECT
            kd_pembayaran,
            SUM(harga_jual * qty) AS total
        FROM detail_pembayaran
        GROUP BY kd_pembayaran
    ) t ON p.kd_pembayaran = t.kd_pembayaran
    ORDER BY p.kd_pembayaran DESC
");

if (!$query) {
    die("Gagal mengambil transaksi: " . mysqli_error($conn));
}

function h($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

function warnaStatus($status) {
    if ($status == 'Lunas' || $status == 'Selesai') {
        return 'success';
    }

    if ($status == 'Ditolak' || $status == 'Dibatalkan') {
        return 'danger';
    }

    return 'warning';
}

// Statistik transaksi
$total_transaksi = mysqli_num_rows($query);
$total_nilai = 0;
$jumlah_lunas = 0;

mysqli_data_seek($query, 0);

while ($item = mysqli_fetch_assoc($query)) {
    $total_nilai += (float)$item['total'];

    if ($item['status_pembayaran'] === 'Lunas') {
        $jumlah_lunas++;
    }
}

mysqli_data_seek($query, 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Transaksi | SOLEVA SHOES</title>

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
            white-space: nowrap;
            vertical-align: middle;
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

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 11px;
            white-space: nowrap;
        }

        .status.success {
            background: #e4f1e5;
            color: #397044;
        }

        .status.warning {
            background: #fff1d9;
            color: #946a24;
        }

        .status.danger {
            background: #f9e3df;
            color: #a13d32;
        }

        .form-status {
            min-width: 165px;
            margin-bottom: 6px;
            font-size: 12px;
        }

        .btn-simpan {
            background: #795b48;
            color: white;
            font-size: 12px;
        }

        .btn-detail {
            background: #e9dfd4;
            color: #684b3a;
            font-size: 12px;
        }

        .btn-cetak {
            background: #dce9e2;
            color: #426b53;
            font-size: 12px;
        }

        .btn-simpan:hover,
        .btn-detail:hover,
        .btn-cetak:hover {
            opacity: .85;
        }

        .aksi {
            min-width: 190px;
        }

        .main-footer {
            background: #fff;
            color: #8c7564;
            border-top: 1px solid #eee5dc;
        }

        .alert-soleva {
            background: #f0e8dc;
            color: #684b3a;
            border: 1px solid #e5d7c8;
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
                    <?= h($_SESSION['username'] ?? 'Administrator'); ?>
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
                        <?= h($_SESSION['username'] ?? 'Administrator'); ?>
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
                        <a href="../pembayaran/index.php" class="nav-link">
                            <i class="nav-icon fas fa-credit-card"></i>
                            <p>Pembayaran</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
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
                    <i class="fas fa-receipt mr-2"></i>
                    Data Transaksi
                </h1>
                <p class="text-muted mb-0">
                    Kelola pesanan dan pembayaran pelanggan SOLEVA SHOES.
                </p>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <?php if ($pesan != ''): ?>
                    <div class="alert alert-soleva">
                        <i class="fas fa-info-circle mr-2"></i>
                        <?= h($pesan); ?>
                    </div>
                <?php endif; ?>

                <!-- Statistik -->
                <div class="row">

                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-receipt"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Transaksi</span>
                                <span class="info-box-number">
                                    <?= $total_transaksi; ?>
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
                                <span class="info-box-text">Total Nilai Transaksi</span>
                                <span class="info-box-number">
                                    Rp <?= number_format($total_nilai, 0, ',', '.'); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-check-circle"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Transaksi Lunas</span>
                                <span class="info-box-number">
                                    <?= $jumlah_lunas; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Tabel Transaksi -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list mr-2"></i>
                            Daftar Transaksi Pelanggan
                        </h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Pembeli</th>
                                    <th>Total</th>
                                    <th>Metode</th>
                                    <th>Status Pembayaran</th>
                                    <th>Status Pesanan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php if (mysqli_num_rows($query) > 0): ?>

                                <?php $no = 1; ?>

                                <?php while ($data = mysqli_fetch_assoc($query)): ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td class="invoice">
                                            <?= h($data['invoice']); ?>
                                        </td>

                                        <td>
                                            <?= h($data['tgl_bayar']); ?>
                                        </td>

                                        <td>
                                            <?= h($data['username'] ?? '-'); ?>
                                        </td>

                                        <td class="font-weight-bold">
                                            Rp <?= number_format(
                                                (float)$data['total'], 0, ',', '.'
                                            ); ?>
                                        </td>

                                        <td>
                                            <?= h($data['metode_pembayaran']); ?>
                                        </td>

                                        <td>
                                            <span class="status <?= warnaStatus($data['status_pembayaran']); ?>">
                                                <?= h($data['status_pembayaran']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="status <?= warnaStatus($data['status_pesanan']); ?>">
                                                <?= h($data['status_pesanan']); ?>
                                            </span>
                                        </td>

                                        <td class="aksi">

                                            <a class="btn btn-detail"
                                               href="detail.php?id=<?= (int)$data['kd_pembayaran']; ?>">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>

                                            <a class="btn btn-cetak"
                                               href="cetak.php?id=<?= (int)$data['kd_pembayaran']; ?>"
                                               target="_blank">
                                                <i class="fas fa-print"></i> Cetak
                                            </a>

                                            <hr>

                                            <form method="POST" action="index.php">

                                                <input type="hidden"
                                                       name="kd_pembayaran"
                                                       value="<?= (int)$data['kd_pembayaran']; ?>">

                                                <label class="small font-weight-bold">
                                                    Status Pembayaran
                                                </label>

                                                <select name="status_pembayaran"
                                                        class="form-control form-control-sm form-status">
                                                    <?php foreach ([
                                                        'Belum Dibayar',
                                                        'Menunggu Konfirmasi',
                                                        'Lunas',
                                                        'Ditolak'
                                                    ] as $status): ?>

                                                        <option value="<?= h($status); ?>"
                                                            <?= $data['status_pembayaran'] == $status ? 'selected' : ''; ?>>
                                                            <?= h($status); ?>
                                                        </option>

                                                    <?php endforeach; ?>
                                                </select>

                                                <label class="small font-weight-bold">
                                                    Status Pesanan
                                                </label>

                                                <select name="status_pesanan"
                                                        class="form-control form-control-sm form-status">
                                                    <?php foreach ([
                                                        'Menunggu Diproses',
                                                        'Diproses',
                                                        'Dikirim',
                                                        'Selesai',
                                                        'Dibatalkan'
                                                    ] as $status): ?>

                                                        <option value="<?= h($status); ?>"
                                                            <?= $data['status_pesanan'] == $status ? 'selected' : ''; ?>>
                                                            <?= h($status); ?>
                                                        </option>

                                                    <?php endforeach; ?>
                                                </select>

                                                <button type="submit"
                                                        name="simpan_status"
                                                        class="btn btn-simpan btn-sm">
                                                    <i class="fas fa-save"></i>
                                                    Simpan Status
                                                </button>

                                            </form>

                                        </td>
                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="text-center text-muted p-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <br>
                                        Belum ada transaksi.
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
