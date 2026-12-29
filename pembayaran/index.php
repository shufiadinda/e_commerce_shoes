<?php
include '../db.php';

$query = mysqli_query($conn, "
    SELECT
        pembayaran.kd_pembayaran,
        pembayaran.invoice,
        pembayaran.tgl_bayar,
        pembayaran.kd_user,
        COUNT(detail_pembayaran.kd_detail_pembayaran) AS jumlah_item,
        COALESCE(SUM(detail_pembayaran.harga_jual * detail_pembayaran.qty), 0) AS total_bayar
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pembayaran</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f3ef;
    padding: 30px;
}
.container {
    max-width: 1100px;
    margin: auto;
}
.card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}
th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}
th { color: #888; }
.btn {
    display: inline-block;
    padding: 11px 16px;
    border-radius: 7px;
    background: #252525;
    color: white;
    text-decoration: none;
    margin-bottom: 20px;
}
</style>
</head>

<body>
<div class="container">

    <h2>💳 Data Pembayaran</h2>
    <p>Daftar invoice dan total pembayaran pelanggan.</p>

    <a href="../index.php" class="btn">Kembali ke Dashboard</a>

    <div class="card">
        <table>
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
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['invoice']); ?></td>
                    <td><?= htmlspecialchars($data['tgl_bayar']); ?></td>
                    <td><?= (int)$data['kd_user']; ?></td>
                    <td><?= (int)$data['jumlah_item']; ?></td>
                    <td>Rp <?= number_format((float)$data['total_bayar'], 0, ',', '.'); ?></td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="6" style="text-align:center">
                        Belum ada data pembayaran.
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>