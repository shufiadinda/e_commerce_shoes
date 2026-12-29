<?php
include '../db.php';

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
    GROUP BY pembayaran.kd_pembayaran
    ORDER BY pembayaran.kd_pembayaran DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
        }

        h2 {
            text-align: center;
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

        .cetak {
            background: #198754;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2>DATA TRANSAKSI PEMBELIAN</h2>

<table>
    <tr>
        <th>No</th>
        <th>Invoice</th>
        <th>Tanggal</th>
        <th>Pembeli</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($query)) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($data['invoice']); ?></td>
        <td><?= htmlspecialchars($data['tgl_bayar']); ?></td>
        <td><?= htmlspecialchars($data['username'] ?? '-'); ?></td>
        <td>
            Rp <?= number_format((float)$data['total'], 0, ',', '.'); ?>
        </td>
        <td>
    <a href="detail.php?id=<?= $data['kd_pembayaran']; ?>"
       style="background:#0d6efd;color:white;padding:8px 12px;
       text-decoration:none;border-radius:5px;">
       Detail
    </a>

    <a class="cetak"
       href="cetak.php?id=<?= $data['kd_pembayaran']; ?>">
       Cetak
    </a>
</td>
    </tr>
    <?php } ?>

</table>

</body>
</html>