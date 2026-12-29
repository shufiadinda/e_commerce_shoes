<?php
include '../db.php';

if (!isset($_GET['id'])) {
    die("ID pembayaran tidak ditemukan.");
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "
    SELECT
        pembayaran.invoice,
        pembayaran.tgl_bayar,
        user.username,
        produk.nama_produk,
        warna.nm_warna,
        ukuran.nm_ukuran,
        detail_pembayaran.harga_jual,
        detail_pembayaran.qty
    FROM pembayaran
    LEFT JOIN user
        ON pembayaran.kd_user = user.kd_user
    LEFT JOIN detail_pembayaran
        ON pembayaran.kd_pembayaran = detail_pembayaran.kd_pembayaran
    LEFT JOIN produk
        ON detail_pembayaran.kd_produk = produk.kd_produk
    LEFT JOIN warna
        ON detail_pembayaran.kd_warna = warna.kd_warna
    LEFT JOIN ukuran
        ON detail_pembayaran.kd_ukuran = ukuran.kd_ukuran
    WHERE pembayaran.kd_pembayaran = $id
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

$data_awal = mysqli_fetch_assoc($query);

if (!$data_awal) {
    die("Data pembayaran tidak ditemukan.");
}

$invoice = $data_awal['invoice'];
$tanggal = $data_awal['tgl_bayar'];
$username = $data_awal['username'];

mysqli_data_seek($query, 0);

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota <?= htmlspecialchars($invoice); ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }

        .nota {
            max-width: 750px;
            margin: auto;
            padding: 25px;
            border: 1px solid #ddd;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .total {
            text-align: right;
            font-weight: bold;
        }

        .print {
            margin-top: 20px;
            padding: 10px 20px;
            background: #198754;
            color: white;
            border: 0;
            cursor: pointer;
        }

        @media print {
            .print {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

<div class="nota">

    <h2>TOKO ONLINE SEPATU</h2>
    <p>NOTA PEMBELIAN</p>

    <hr>

    <p style="text-align:left">
        Invoice: <?= htmlspecialchars($invoice); ?><br>
        Tanggal: <?= htmlspecialchars($tanggal); ?><br>
        Pembeli: <?= htmlspecialchars($username ?? '-'); ?>
    </p>

    <table>
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Warna</th>
            <th>Ukuran</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        <?php
        $no = 1;

        while ($data = mysqli_fetch_assoc($query)) {
            $subtotal = (float)$data['harga_jual'] * (int)$data['qty'];
            $total += $subtotal;
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($data['nama_produk'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($data['nm_warna'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($data['nm_ukuran'] ?? '-'); ?></td>
            <td>Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?></td>
            <td><?= (int)$data['qty']; ?></td>
            <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
        </tr>

        <?php } ?>

        <tr>
            <td colspan="6" class="total">TOTAL</td>
            <td>
                Rp <?= number_format($total, 0, ',', '.'); ?>
            </td>
        </tr>
    </table>

    <p>Terima kasih telah berbelanja!</p>

    <center>
        <button class="print" onclick="window.print()">
            Cetak Nota
        </button>
    </center>

</div>

</body>
</html>