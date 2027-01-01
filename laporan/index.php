
<?php
session_start();

if (!isset($_SESSION['kd_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../db.php';

// Mengambil filter tanggal
$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

// Validasi format tanggal
if ($tanggal_awal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_awal)) {
    $tanggal_awal = '';
}

if ($tanggal_akhir !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_akhir)) {
    $tanggal_akhir = '';
}

// Query laporan transaksi
$sql = "
    SELECT
        p.kd_pembayaran,
        p.invoice,
        p.tgl_bayar,
        u.username,
        COALESCE(SUM(d.harga_jual * d.qty), 0) AS total
    FROM pembayaran p
    LEFT JOIN user u ON p.kd_user = u.kd_user
    LEFT JOIN detail_pembayaran d
        ON p.kd_pembayaran = d.kd_pembayaran
";

$filter = [];

if ($tanggal_awal !== '') {
    $awal = mysqli_real_escape_string($conn, $tanggal_awal);
    $filter[] = "p.tgl_bayar >= '$awal'";
}

if ($tanggal_akhir !== '') {
    $akhir = mysqli_real_escape_string($conn, $tanggal_akhir);
    $filter[] = "p.tgl_bayar < DATE_ADD('$akhir', INTERVAL 1 DAY)";
}

if (!empty($filter)) {
    $sql .= " WHERE " . implode(" AND ", $filter);
}

$sql .= "
    GROUP BY
        p.kd_pembayaran,
        p.invoice,
        p.tgl_bayar,
        u.username
    ORDER BY p.tgl_bayar DESC, p.kd_pembayaran DESC
";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Gagal mengambil laporan: " . mysqli_error($conn));
}

$data_laporan = [];
$total_pendapatan = 0;

while ($row = mysqli_fetch_assoc($query)) {
    $data_laporan[] = $row;
    $total_pendapatan += (float)$row['total'];
}

// Tahun grafik
$tahun_grafik = isset($_GET['tahun'])
    ? (int)$_GET['tahun']
    : (int)date('Y');

if ($tahun_grafik < 2000 || $tahun_grafik > 2100) {
    $tahun_grafik = (int)date('Y');
}

// Nama bulan
$nama_bulan = [
    'Januari', 'Februari', 'Maret',
    'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September',
    'Oktober', 'November', 'Desember'
];

$pendapatan_bulanan = array_fill(0, 12, 0);

// Query grafik
$query_grafik = mysqli_query($conn, "
    SELECT
        MONTH(p.tgl_bayar) AS bulan,
        SUM(d.harga_jual * d.qty) AS total
    FROM pembayaran p
    LEFT JOIN detail_pembayaran d
        ON p.kd_pembayaran = d.kd_pembayaran
    WHERE YEAR(p.tgl_bayar) = $tahun_grafik
    GROUP BY MONTH(p.tgl_bayar)
    ORDER BY MONTH(p.tgl_bayar)
");

if (!$query_grafik) {
    die("Grafik gagal dimuat: " . mysqli_error($conn));
}

while ($grafik = mysqli_fetch_assoc($query_grafik)) {
    $index = (int)$grafik['bulan'] - 1;

    if ($index >= 0 && $index < 12) {
        $pendapatan_bulanan[$index] = (float)$grafik['total'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan | SOLEVA SHOES</title>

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

        .form-control:focus {
            border-color: #b87558;
            box-shadow: 0 0 0 .1rem rgba(184,117,88,.2);
        }

        .btn-soleva {
            background: #795b46;
            color: white;
        }

        .btn-soleva:hover {
            background: #49352c;
            color: white;
        }

        .btn-reset {
            background: #e9dfd5;
            color: #684b38;
        }

        .btn-print {
            background: #dce9e2;
            color: #426b53;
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

        .nominal {
            color: #684b38;
            font-weight: bold;
            white-space: nowrap;
        }

        .grafik-area {
            height: 330px;
            position: relative;
        }

        .main-footer {
            background: #fff;
            color: #8c7564;
            border-top: 1px solid #eee5dc;
        }

        .report-print-heading {
            display: none;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 15mm;
            }

            body {
                background: white !important;
                padding: 0 !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .main-sidebar,
            .main-header,
            .main-footer,
            .content-header,
            .no-print {
                display: none !important;
            }

            .content-wrapper {
                margin: 0 !important;
                background: white !important;
            }

            .content {
                padding: 0 !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                break-inside: avoid;
                margin-bottom: 15px;
            }

            .report-print-heading {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #795b46;
                padding-bottom: 12px;
            }

            .summary {
                display: flex;
            }

            .summary .col-md-6 {
                width: 50%;
            }

            .grafik-area {
                height: 250px;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table {
                width: 100% !important;
                font-size: 10px;
            }

            th, td {
                padding: 8px !important;
                font-size: 10px !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }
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
                    <?= e($_SESSION['username'] ?? 'Administrator'); ?>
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
                        <?= e($_SESSION['username'] ?? 'Administrator'); ?>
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
                        <a href="../transaksi/index.php" class="nav-link">
                            <i class="nav-icon fas fa-receipt"></i>
                            <p>Transaksi</p>
                        </a>
                    </li>

                    <li class="nav-header">LAINNYA</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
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
                    <i class="fas fa-chart-bar mr-2"></i>
                    Laporan Transaksi
                </h1>
                <p class="text-muted mb-0">
                    Rekapitulasi penjualan dan pembayaran SOLEVA SHOES.
                </p>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <div class="report-print-heading">
                    <h2>SOLEVA SHOES</h2>
                    <p>Laporan Transaksi Penjualan</p>
                </div>

                <!-- Filter -->
                <div class="card no-print">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-filter mr-2"></i>
                            Filter Periode Laporan
                        </h3>
                    </div>

                    <div class="card-body">
                        <form method="GET" class="form-row align-items-end">

                            <div class="form-group col-md-3">
                                <label>Tanggal Awal</label>
                                <input
                                    type="date"
                                    name="tanggal_awal"
                                    class="form-control"
                                    value="<?= e($tanggal_awal); ?>"
                                >
                            </div>

                            <div class="form-group col-md-3">
                                <label>Tanggal Akhir</label>
                                <input
                                    type="date"
                                    name="tanggal_akhir"
                                    class="form-control"
                                    value="<?= e($tanggal_akhir); ?>"
                                >
                            </div>

                            <input
                                type="hidden"
                                name="tahun"
                                value="<?= $tahun_grafik; ?>"
                            >

                            <div class="form-group col-md-6">
                                <button type="submit" class="btn btn-soleva mr-2">
                                    <i class="fas fa-search mr-1"></i>
                                    Tampilkan Laporan
                                </button>

                                <a href="index.php" class="btn btn-reset">
                                    <i class="fas fa-sync-alt mr-1"></i>
                                    Reset
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Ringkasan -->
                <div class="row summary">

                    <div class="col-md-6">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Pendapatan</span>
                                <span class="info-box-number">
                                    Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?>
                                </span>
                                <small class="text-muted">
                                    Berdasarkan periode laporan
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-receipt"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Jumlah Transaksi</span>
                                <span class="info-box-number">
                                    <?= count($data_laporan); ?>
                                </span>
                                <small class="text-muted">
                                    Transaksi tercatat
                                </small>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Grafik -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-column mr-2"></i>
                            Grafik Penjualan Bulanan
                        </h3>

                        <div class="card-tools no-print">
                            <form method="GET">
                                <input
                                    type="hidden"
                                    name="tanggal_awal"
                                    value="<?= e($tanggal_awal); ?>"
                                >

                                <input
                                    type="hidden"
                                    name="tanggal_akhir"
                                    value="<?= e($tanggal_akhir); ?>"
                                >

                                <select
                                    name="tahun"
                                    class="form-control form-control-sm"
                                    onchange="this.form.submit()"
                                >
                                    <?php
                                    for (
                                        $t = (int)date('Y') - 5;
                                        $t <= (int)date('Y') + 1;
                                        $t++
                                    ):
                                    ?>
                                        <option
                                            value="<?= $t; ?>"
                                            <?= $tahun_grafik == $t ? 'selected' : ''; ?>
                                        >
                                            Tahun <?= $t; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </form>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="grafik-area">
                            <canvas id="grafikPenjualan"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Tabel -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-table mr-2"></i>
                            Daftar Transaksi
                        </h3>

                        <div class="card-tools no-print">
                            <button
                                type="button"
                                class="btn btn-print btn-sm"
                                onclick="cetakLaporan()"
                            >
                                <i class="fas fa-print mr-1"></i>
                                Cetak Laporan
                            </button>
                        </div>
                    </div>

                    <div class="card-body table-responsive">

                        <?php if ($tanggal_awal || $tanggal_akhir): ?>
                            <p class="text-muted small">
                                Periode:
                                <?= $tanggal_awal ? e($tanggal_awal) : 'Semua tanggal'; ?>
                                sampai
                                <?= $tanggal_akhir ? e($tanggal_akhir) : 'Semua tanggal'; ?>
                            </p>
                        <?php endif; ?>

                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Total Pembayaran</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (count($data_laporan) > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data_laporan as $data): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td class="invoice">
                                                <?= e($data['invoice'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?= e($data['tgl_bayar'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?= e($data['username'] ?? '-'); ?>
                                            </td>

                                            <td class="nominal">
                                                Rp <?= number_format(
                                                    (float)$data['total'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" class="text-center text-muted p-4">
                                            <i class="fas fa-inbox fa-2x mb-2"></i>
                                            <br>
                                            Tidak ada transaksi pada periode tersebut.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                            <?php if (count($data_laporan) > 0): ?>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-right">
                                            Total Pendapatan
                                        </th>
                                        <th class="nominal">
                                            Rp <?= number_format(
                                                $total_pendapatan,
                                                0,
                                                ',',
                                                '.'
                                            ); ?>
                                        </th>
                                    </tr>
                                </tfoot>
                            <?php endif; ?>

                        </table>
                    </div>
                </div>

                <div class="text-right text-muted small mb-3">
                    Dicetak pada: <?= date('d-m-Y H:i'); ?>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const bulan = <?= json_encode($nama_bulan); ?>;
const pendapatan = <?= json_encode($pendapatan_bulanan); ?>;

const ctx = document.getElementById('grafikPenjualan');

const grafik = new Chart(ctx, {
    type: 'bar',

    data: {
        labels: bulan,

        datasets: [{
            label: 'Pendapatan (Rp)',
            data: pendapatan,
            backgroundColor: '#b58a68',
            hoverBackgroundColor: '#795b46',
            borderRadius: 7,
            maxBarThickness: 45
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                labels: {
                    color: '#684b38'
                }
            },

            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.raw.toLocaleString('id-ID');
                    }
                }
            }
        },

        scales: {
            x: {
                ticks: {
                    color: '#795b46'
                },
                grid: {
                    display: false
                }
            },

            y: {
                beginAtZero: true,
                ticks: {
                    color: '#795b46',
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                },
                grid: {
                    color: '#eee7df'
                }
            }
        }
    }
});

function cetakLaporan() {
    grafik.resize();
    grafik.update('none');

    setTimeout(function() {
        window.print();
    }, 300);
}

window.addEventListener('afterprint', function() {
    grafik.resize();
});
</script>

</body>
</html>
