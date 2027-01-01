
<?php
include '../db.php';

// Membaca ID transaksi
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("ID transaksi tidak valid!");
}

// Ambil informasi transaksi
$sql = "
    SELECT
        p.*,
        u.username,
        COALESCE(
            (
                SELECT SUM(d.harga_jual * d.qty)
                FROM detail_pembayaran d
                WHERE d.kd_pembayaran = p.kd_pembayaran
            ), 0
        ) AS total
    FROM pembayaran p
    LEFT JOIN user u ON p.kd_user = u.kd_user
    WHERE p.kd_pembayaran = $id
";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Query transaksi gagal: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Transaksi dengan ID $id tidak ditemukan di database.");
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

$metode = $data['metode_pembayaran'] ?? '-';
$bukti = $data['bukti_transfer'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Transaksi - Shoes Store</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f8f3ed;
    color: #49382d;
    padding: 25px;
    margin: 0;
}

.container {
    max-width: 1050px;
    margin: auto;
}

h2 {
    text-align: center;
    color: #704b37;
    margin-bottom: 25px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    margin-bottom: 22px;
    box-shadow: 0 3px 12px rgba(70,45,30,.07);
}

h3 {
    color: #79563f;
    margin-top: 0;
}

.info {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.info div {
    background: #faf6f1;
    padding: 14px;
    border-radius: 8px;
    line-height: 1.7;
}

.status {
    display: inline-block;
    background: #f3e8d9;
    color: #79563f;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 13px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #eadfd4;
    padding: 13px;
    text-align: center;
}

th {
    background: #79563f;
    color: white;
}

.total {
    text-align: right;
    font-size: 21px;
    font-weight: bold;
    color: #79563f;
    margin-top: 20px;
}

.bukti {
    background: #faf6f1;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

.bukti img {
    max-width: 100%;
    max-height: 500px;
    object-fit: contain;
    border-radius: 10px;
    margin-top: 15px;
}

.btn {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    margin: 5px;
}

.kembali {
    background: #8b776b;
}

.cetak {
    background: #79563f;
}

@media(max-width:650px) {
    body {
        padding: 12px;
    }

    .info {
        grid-template-columns: 1fr;
    }

    .card {
        overflow-x: auto;
        padding: 16px;
    }

    table {
        min-width: 450px;
    }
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
            <strong>Tanggal:</strong><br>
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

        <div>
            <strong>Metode Pembayaran:</strong><br>
            <?= htmlspecialchars($metode); ?>
        </div>

        <div>
            <strong>Status Pembayaran:</strong><br>
            <span class="status">
                <?= htmlspecialchars($data['status_pembayaran'] ?? '-'); ?>
            </span>
        </div>

        <div>
            <strong>Status Pesanan:</strong><br>
            <span class="status">
                <?= htmlspecialchars($data['status_pesanan'] ?? '-'); ?>
            </span>
        </div>
    </div>
</div>

<div class="card">
    <h3>Bukti Transfer</h3>

    <div class="bukti">

    <?php if ($metode === 'COD') { ?>

        <p>Pesanan menggunakan pembayaran COD.</p>
        <p>Bukti transfer tidak diperlukan.</p>

    <?php } elseif (!empty($bukti)) {

        $path = '../' . ltrim($bukti, '/\\');
        $fileServer = __DIR__ . '/../' . ltrim($bukti, '/\\');

        if (file_exists($fileServer)) {
    ?>

        <p>Bukti transfer berhasil diunggah pelanggan.</p>

        <a href="<?= htmlspecialchars($path); ?>" target="_blank">
            <img src="<?= htmlspecialchars($path); ?>"
                 alt="Bukti Transfer">
        </a>

    <?php } else { ?>

        <p>File bukti transfer tidak ditemukan di folder uploads.</p>

    <?php } ?>

    <?php } else { ?>

        <p>Pelanggan belum mengunggah bukti transfer.</p>

    <?php } ?>

    </div>
</div>

<div class="card">
    <h3>Daftar Barang yang Dibeli</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Harga Jual</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $no = 1;
        $total = 0;

        while ($barang = mysqli_fetch_assoc($detail)) {
            $subtotal = $barang['harga_jual'] * $barang['qty'];
            $total += $subtotal;
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= rupiah($barang['harga_jual']); ?></td>
                <td><?= htmlspecialchars($barang['qty']); ?></td>
                <td><?= rupiah($subtotal); ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="total">
        Total Pembayaran: <?= rupiah($total); ?>
    </div>
</div>

<a href="index.php" class="btn kembali">Kembali</a>

<a href="cetak.php?id=<?= $id; ?>"
   class="btn cetak"
   target="_blank">
    Cetak Nota
</a>

</div>

</body>
</html>
