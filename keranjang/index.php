
<?php
session_start();

if (
    !isset($_SESSION['kd_user']) ||
    !in_array($_SESSION['role'], ['admin', 'user'])
) {
    header("Location: ../login.php");
    exit;
}

include '../db.php';

$role = $_SESSION['role'];
$kd_user = (int) $_SESSION['kd_user'];

$sql = "
    SELECT
        kb.*,
        p.nama_produk,
        p.harga_jual,
        p.foto,
        w.nm_warna,
        u.nm_ukuran,
        us.username
    FROM keranjang_belanja kb
    LEFT JOIN produk p ON kb.kd_produk = p.kd_produk
    LEFT JOIN warna w ON kb.kd_warna = w.kd_warna
    LEFT JOIN ukuran u ON kb.kd_ukuran = u.kd_ukuran
    LEFT JOIN user us ON kb.kd_user = us.kd_user
";

if ($role === 'user') {
    $sql .= " WHERE kb.kd_user = $kd_user";
}

$sql .= " ORDER BY kb.kd_keranjang_belanja DESC";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

$total = 0;
$jumlahData = mysqli_num_rows($query);
?>

<?php if ($role === 'admin') { ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Keranjang | SOLEVA SHOES</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        body {
            background: #f8f5ef;
            font-family: Arial, sans-serif;
        }

        .main-sidebar {
            background: #49352c !important;
        }

        .brand-link {
            border-bottom: 1px solid rgba(255,255,255,.12) !important;
            text-align: center;
        }

        .brand-text {
            color: #fff !important;
            font-weight: bold !important;
            letter-spacing: 2px;
        }

        .sidebar .nav-link {
            color: #eee2d8 !important;
            margin: 3px 10px;
            border-radius: 6px;
        }

        .sidebar .nav-link.active {
            background: #b87558 !important;
            color: #fff !important;
        }

        .sidebar .nav-link:hover {
            background: rgba(255,255,255,.12);
        }

        .content-wrapper {
            background: #f8f5ef !important;
        }

        .content-header h1 {
            color: #49352c;
            font-weight: bold;
        }

        .card {
            border-radius: 10px;
            border-top: 3px solid #b87558;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .card-title {
            color: #49352c;
            font-weight: bold;
        }

        .info-box {
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .info-box-icon {
            background: #b87558 !important;
            color: white !important;
            border-radius: 10px 0 0 10px !important;
        }

        .table thead th {
            background: #49352c;
            color: white;
            border: none;
            vertical-align: middle;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
            font-size: 13px;
        }

        .foto-produk {
            width: 58px;
            height: 58px;
            object-fit: contain;
            padding: 4px;
            background: #f8f5ef;
            border-radius: 7px;
        }

        .harga {
            color: #a85e38;
            font-weight: bold;
        }

        .total-box {
            background: #faf7f2;
            border: 1px solid #eee5dc;
            border-radius: 9px;
            padding: 18px 22px;
            min-width: 260px;
        }

        .total-box p {
            color: #938479;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .total-box h4 {
            color: #a85e38;
            font-weight: bold;
            margin: 0;
        }

        .main-footer {
            background: white;
            border-top: 1px solid #eee5dc;
            color: #938479;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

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

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="../index.php" class="brand-link">
            <span class="brand-text">SOLEVA SHOES</span>
        </a>

        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="../index.php" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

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
                        <a href="index.php" class="nav-link active">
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
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <h1>Data Keranjang</h1>
                <p class="text-muted mb-0">
                    Daftar produk yang berada di keranjang seluruh pelanggan SOLEVA SHOES.
                </p>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon">
                                <i class="fas fa-shopping-basket"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Jumlah Item Keranjang</span>
                                <span class="info-box-number"><?= $jumlahData; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Semua Keranjang Pelanggan
                        </h3>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Pelanggan</th>
                                    <th>Produk</th>
                                    <th>Warna</th>
                                    <th>Ukuran</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php
                            $no = 1;

                            if ($jumlahData > 0) {
                                while ($data = mysqli_fetch_assoc($query)) {
                                    $harga = (float)($data['harga_jual'] ?? 0);
                                    $qty = (int)$data['qty'];
                                    $subtotal = $harga * $qty;
                                    $total += $subtotal;

                                    $foto = $data['foto'] ?? '';
                                    $fotoAda = !empty($foto) &&
                                        file_exists(__DIR__ . '/../uploads/' . $foto);
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($data['username'] ?? 'Tidak diketahui'); ?>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($fotoAda) { ?>
                                                <img
                                                    class="foto-produk mr-2"
                                                    src="../uploads/<?= htmlspecialchars($foto); ?>"
                                                    alt="Foto produk"
                                                >
                                            <?php } else { ?>
                                                <div class="foto-produk mr-2 d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-shoe-prints text-muted"></i>
                                                </div>
                                            <?php } ?>

                                            <strong>
                                                <?= htmlspecialchars($data['nama_produk'] ?? 'Produk tidak ditemukan'); ?>
                                            </strong>
                                        </div>
                                    </td>

                                    <td><?= htmlspecialchars($data['nm_warna'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($data['nm_ukuran'] ?? '-'); ?></td>

                                    <td class="harga">
                                        Rp <?= number_format($harga, 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <span class="badge badge-secondary">
                                            <?= $qty; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong>
                                            Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                                        </strong>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="8" class="text-center p-4 text-muted">
                                        <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                        <br>
                                        Belum ada produk di keranjang pelanggan.
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($total > 0) { ?>
                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                <div class="total-box">
                                    <p>Total Nilai Seluruh Keranjang</p>
                                    <h4>Rp <?= number_format($total, 0, ',', '.'); ?></h4>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </section>
    </div>

    <footer class="main-footer text-center">
        &copy; <?= date('Y'); ?> <strong>SOLEVA SHOES</strong>. All Rights Reserved.
    </footer>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>

<?php } else { ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang | Soleva Shoes</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: #faf7f2;
    color: #44372f;
}

header {
    background: #fff;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    box-shadow: 0 3px 18px rgba(76,52,35,.06);
}

.logo {
    font-family: 'Playfair Display', serif;
    font-size: 27px;
    font-weight: 700;
    color: #a85e38;
    letter-spacing: 1.5px;
}

.logo span {
    display: block;
    font-family: 'DM Sans', sans-serif;
    font-size: 9px;
    letter-spacing: 4px;
    color: #a18c7d;
    text-align: center;
}

.menu {
    display: flex;
    gap: 22px;
    flex-wrap: wrap;
}

.menu a {
    text-decoration: none;
    color: #66574d;
    font-size: 13px;
    font-weight: 600;
}

.menu a:hover,
.menu a.aktif {
    color: #b96b43;
}

.judul {
    text-align: center;
    padding: 50px 15px 30px;
}

.judul .label {
    display: inline-block;
    color: #a85e38;
    background: #f1e3d8;
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 15px;
}

.judul h1 {
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    color: #44352c;
    margin-bottom: 10px;
}

.judul p {
    color: #938479;
    font-size: 14px;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 15px 25px 65px;
}

.btn-kembali {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 9px;
    text-decoration: none;
    background: #a85e38;
    color: white;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
}

.card, .pembayaran {
    background: white;
    padding: 25px;
    border-radius: 17px;
    border: 1px solid #eee5dc;
    box-shadow: 0 5px 20px rgba(76,52,35,.05);
}

.card h2, .pembayaran h2 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    margin-bottom: 7px;
}

.subjudul, .deskripsi {
    color: #938479;
    font-size: 13px;
    margin: 8px 0 22px;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
}

th {
    padding: 15px 12px;
    background: #faf7f2;
    color: #806e60;
    font-size: 12px;
    text-align: left;
    border-bottom: 1px solid #eee5dc;
}

td {
    padding: 16px 12px;
    border-bottom: 1px solid #f0e9e1;
    font-size: 13px;
    vertical-align: middle;
}

.produk-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 190px;
}

.produk-info img {
    width: 65px;
    height: 65px;
    object-fit: contain;
    background: #f8f5f0;
    border-radius: 10px;
    padding: 5px;
}

.produk-info strong {
    color: #44372f;
    font-size: 13px;
}

.produk-info small {
    display: block;
    color: #a18c7d;
    margin-top: 4px;
    font-size: 11px;
}

.harga {
    color: #a85e38;
    font-weight: 700;
}

.qty {
    background: #f6f0e9;
    padding: 6px 12px;
    border-radius: 7px;
    display: inline-block;
    font-weight: 700;
}

.subtotal {
    font-weight: 700;
}

.kosong {
    text-align: center;
    padding: 45px 20px;
    color: #938479;
}

.kosong h3 {
    font-family: 'Playfair Display', serif;
    color: #44372f;
    font-size: 22px;
    margin-bottom: 8px;
}

.kosong a {
    display: inline-block;
    margin-top: 17px;
    background: #a85e38;
    color: white;
    padding: 11px 20px;
    text-decoration: none;
    border-radius: 8px;
    font-size: 13px;
}

.total-area {
    display: flex;
    justify-content: flex-end;
    margin-top: 25px;
}

.total-box {
    width: 320px;
    background: #faf7f2;
    border-radius: 12px;
    padding: 20px;
}

.total-box p {
    color: #938479;
    font-size: 13px;
    margin-bottom: 8px;
}

.total-box h3 {
    color: #a85e38;
    font-size: 24px;
}

.pembayaran {
    margin-top: 25px;
}

.metode {
    display: block;
    padding: 17px;
    margin-bottom: 12px;
    border: 1px solid #e9dfd5;
    border-radius: 11px;
    cursor: pointer;
}

.metode input {
    accent-color: #a85e38;
    margin-right: 9px;
}

.metode strong {
    color: #44372f;
    font-size: 14px;
}

.metode small {
    display: block;
    margin: 7px 0 0 25px;
    color: #938479;
    font-size: 12px;
}

.btn-checkout {
    width: 100%;
    padding: 15px;
    margin-top: 12px;
    border: none;
    border-radius: 10px;
    background: #a85e38;
    color: white;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

footer {
    background: white;
    padding: 25px 15px;
    text-align: center;
    border-top: 1px solid #eee5dc;
    color: #938479;
    font-size: 12px;
}

footer strong {
    color: #a85e38;
    letter-spacing: 1px;
}

@media(max-width:650px) {
    header {
        justify-content: center;
        padding: 17px 5%;
    }

    .menu {
        justify-content: center;
        gap: 14px;
    }

    .judul h1 {
        font-size: 29px;
    }

    .container {
        padding: 12px 14px 45px;
    }

    .card, .pembayaran {
        padding: 17px;
    }

    .total-box {
        width: 100%;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">
        SOLEVA
        <span>SHOES COLLECTION</span>
    </div>

    <nav class="menu">
        <a href="../beranda.php">Beranda</a>
        <a href="../katalog/index.php">Katalog</a>
        <a href="index.php" class="aktif">Keranjang</a>
        <a href="../pesanan.php">Pesanan Saya</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<section class="judul">
    <div class="label">YOUR SHOPPING BAG</div>
    <h1>Keranjang Belanja</h1>
    <p>Periksa kembali pilihanmu sebelum melanjutkan pembayaran.</p>
</section>

<div class="container">

    <a href="../katalog/index.php" class="btn-kembali">
        ← Lanjut Belanja
    </a>

    <div class="card">
        <h2>Produk Pilihanmu</h2>
        <p class="subjudul">
            Pastikan produk dan jumlah pesanan sudah sesuai.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Warna</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $no = 1;

                if ($jumlahData > 0) {
                    while ($data = mysqli_fetch_assoc($query)) {
                        $harga = (float)($data['harga_jual'] ?? 0);
                        $qty = (int)$data['qty'];
                        $subtotal = $harga * $qty;
                        $total += $subtotal;

                        $foto = $data['foto'] ?? '';
                        $fotoAda = !empty($foto) &&
                            file_exists(__DIR__ . '/../uploads/' . $foto);
                ?>
                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <div class="produk-info">
                                <?php if ($fotoAda) { ?>
                                    <img
                                        src="../uploads/<?= htmlspecialchars($foto); ?>"
                                        alt="<?= htmlspecialchars($data['nama_produk'] ?? 'Produk'); ?>"
                                    >
                                <?php } else { ?>
                                    <img
                                        src="https://placehold.co/100x100/f8f5f0/a85e38?text=Soleva"
                                        alt="Foto tidak tersedia"
                                    >
                                <?php } ?>

                                <div>
                                    <strong>
                                        <?= htmlspecialchars($data['nama_produk'] ?? 'Produk tidak ditemukan'); ?>
                                    </strong>
                                    <small>SOLEVA SHOES</small>
                                </div>
                            </div>
                        </td>

                        <td><?= htmlspecialchars($data['nm_warna'] ?? '-'); ?></td>
                        <td><?= htmlspecialchars($data['nm_ukuran'] ?? '-'); ?></td>

                        <td class="harga">
                            Rp <?= number_format($harga, 0, ',', '.'); ?>
                        </td>

                        <td><span class="qty"><?= $qty; ?></span></td>

                        <td class="subtotal">
                            Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="7">
                            <div class="kosong">
                                <h3>Keranjang Masih Kosong</h3>
                                <p>Yuk, temukan sepatu favoritmu di koleksi Soleva.</p>
                                <a href="../katalog/index.php">Lihat Katalog</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <?php if ($total > 0) { ?>
            <div class="total-area">
                <div class="total-box">
                    <p>Total Belanja</p>
                    <h3>Rp <?= number_format($total, 0, ',', '.'); ?></h3>
                </div>
            </div>
        <?php } ?>
    </div>

    <?php if ($total > 0) { ?>
        <div class="pembayaran">
            <h2>Metode Pembayaran</h2>
            <p class="deskripsi">
                Pilih metode pembayaran yang paling nyaman untukmu.
            </p>

            <form action="checkout.php"
                  method="POST"
                  onsubmit="return confirm('Apakah kamu yakin ingin melakukan checkout?')">

                <label class="metode">
                    <input type="radio"
                           name="metode_pembayaran"
                           value="Transfer Bank"
                           required>
                    <strong>Transfer Bank</strong>
                    <small>
                        Lakukan pembayaran melalui transfer bank dan unggah bukti pembayaran.
                    </small>
                </label>

                <label class="metode">
                    <input type="radio"
                           name="metode_pembayaran"
                           value="COD"
                           required>
                    <strong>COD (Bayar di Tempat)</strong>
                    <small>
                        Bayar pesanan ketika sepatu sudah diterima.
                    </small>
                </label>

                <button type="submit"
                        name="checkout"
                        class="btn-checkout">
                    Lanjutkan Checkout →
                </button>
            </form>
        </div>
    <?php } ?>

</div>

<footer>
    &copy; <?= date('Y'); ?> <strong>SOLEVA SHOES</strong>. All Rights Reserved.
</footer>

</body>
</html>

<?php } ?>
