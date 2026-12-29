<?php
include '../db.php';

$query = mysqli_query($conn, "
    SELECT 
        keranjang_belanja.*,
        produk.nama_produk,
        produk.harga_jual
    FROM keranjang_belanja
    LEFT JOIN produk
        ON keranjang_belanja.kd_produk = produk.kd_produk
    ORDER BY keranjang_belanja.kd_keranjang_belanja DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Belanja</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f3ef;
    padding: 30px;
    color: #252525;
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
    min-width: 750px;
}
th, td {
    padding: 14px;
    border-bottom: 1px solid #eee;
    text-align: left;
    font-size: 13px;
}
th { color: #888; }
.btn {
    display: inline-block;
    padding: 11px 16px;
    border-radius: 7px;
    text-decoration: none;
    background: #252525;
    color: white;
    margin-bottom: 20px;
}
</style>
</head>

<body>
<div class="container">

    <h2>🛒 Keranjang Belanja</h2>
    <p>Daftar produk yang dimasukkan ke keranjang.</p>

    <a href="../index.php" class="btn">Kembali ke Dashboard</a>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>ID User</th>
                    <th>ID Warna</th>
                    <th>ID Ukuran</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $no = 1;
            $total = 0;

            if (mysqli_num_rows($query) > 0) {
                while ($data = mysqli_fetch_assoc($query)) {
                    $subtotal = (float)$data['harga_jual'] * (int)$data['qty'];
                    $total += $subtotal;
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['nama_produk'] ?? 'Produk tidak ditemukan'); ?></td>
                    <td><?= (int)$data['kd_user']; ?></td>
                    <td><?= (int)$data['kd_warna']; ?></td>
                    <td><?= (int)$data['kd_ukuran']; ?></td>
                    <td>Rp <?= number_format((float)$data['harga_jual'], 0, ',', '.'); ?></td>
                    <td><?= (int)$data['qty']; ?></td>
                    <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="8" style="text-align:center">
                        Keranjang masih kosong.
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

        <h3>Total Keranjang: Rp <?= number_format($total, 0, ',', '.'); ?></h3>
    </div>

<h3>
            Total Keranjang: Rp
            <?= number_format($total, 0, ',', '.'); ?>
        </h3>

        <form action="checkout.php" method="POST"
              onsubmit="return confirm('Apakah kamu yakin ingin checkout?')">

            <button type="submit" name="checkout"
                    style="background:#f5a623;
                           padding:12px 20px;
                           border:0;
                           border-radius:7px;
                           font-weight:bold;
                           cursor:pointer;">
                Checkout Sekarang
            </button>

        </form>

    </div>

</div>
</body>
</html>