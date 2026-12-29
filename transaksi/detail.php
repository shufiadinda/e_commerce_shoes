
<?php
include '../db.php';

// Ambil ID pembayaran
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID transaksi tidak valid!");
}

$id = (int) $_GET['id'];

// Ambil informasi transaksi
$query = mysqli_query($conn, "
    SELECT 
        pembayaran.*,
        user.username,
        SUM(detail_pembayaran.harga_jual * detail_pembayaran.qty) AS total
    FROM pembayaran
    LEFT JOIN user
        ON pembayaran.kd_user = user.kd_user
    LEFT JOIN detail_pembayaran
        ON pembayaran.kd_pembayaran = detail_pembayaran.kd_pembayaran
    WHERE pembayaran.kd_pembayaran = $id
    GROUP BY pembayaran.kd_pembayaran
");

if (!$query) {
    die("Query transaksi gagal: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data transaksi tidak ditemukan!");
}

// Ambil detail barang
$detail = mysqli_query($conn, "
    SELECT *
    FROM detail_pembayaran
    WHERE kd_pembayaran = $id
");

if (!$detail) {
    die("Query detail gagal: " . mysqli_error($conn));
}

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h2 {
            text-align: center;
            color: #263b59;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .info div {
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #263b59;
            color: white;
        }

        .total {
            text-align: right;
            font-size: 22px;
            font-weight: bold;
            color: #198754;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            margin-top: 15px;
        }

        .kembali {
            background: #6c757d;
        }

        .cetak {
            background: #198754;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>DETAIL TRANSAKSI PEMBELIAN</h2>

    <div class="card">

        <h3>Informasi Transaksi</h3>

        <div class="info">

            <div>
                <strong>Invoice:</strong><br>
                <?= htmlspecialchars($data['invoice']); ?>
            </div>

            <div>
                <strong>Tanggal Pembayaran:</strong><br>
                <?= htmlspecialchars($data['tgl_bayar']); ?>
            </div>

            <div>
                <strong>Nama Pembeli:</strong><br>
                <?= htmlspecialchars($data['username'] ?? '-'); ?>
            </div>

            <div>
                <strong>ID Pembayaran:</strong><br>
                <?= htmlspecialchars($data['kd_pembayaran']); ?>
            </div>

        </div>

    </div>

    <div class="card">

        <h3>Daftar Barang yang Dibeli</h3>

        <table>

            <tr>
                <th>No</th>
                <th>Harga Jual</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>

            <?php
            $no = 1;
            $total = 0;

            if (mysqli_num_rows($detail) > 0) {

                while ($barang = mysqli_fetch_assoc($detail)) {

                    $subtotal = $barang['harga_jual'] * $barang['qty'];
                    $total += $subtotal;
            ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <?= rupiah($barang['harga_jual']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($barang['qty']); ?>
                </td>

                <td>
                    <?= rupiah($subtotal); ?>
                </td>
            </tr>

            <?php
                }
            } else {
            ?>

            <tr>
                <td colspan="4">Belum ada detail barang.</td>
            </tr>

            <?php } ?>

        </table>

        <div class="total">
            Total Pembayaran: <?= rupiah($total); ?>
        </div>

    </div>

    <a href="index.php" class="btn kembali">
        Kembali
    </a>

    <a href="cetak.php?id=<?= $id; ?>"
       class="btn cetak"
       target="_blank">
        Cetak Nota
    </a>

</div>

</body>
</html>
