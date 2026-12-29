<?php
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Produk - Shoes Store</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f5f7;
    padding: 30px;
    color: #222;
}

.container {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #ddd;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.header h2 {
    margin-bottom: 8px;
}

.header p {
    color: #888;
}

.info {
    background: #fff4e9;
    padding: 18px;
    border-radius: 8px;
    margin-bottom: 20px;
    width: 220px;
}

.info h3 {
    color: #ff8c32;
    font-size: 26px;
}

.info p {
    color: #777;
    margin-top: 5px;
}

.tambah {
    background: #ff8c32;
    color: white;
    padding: 12px 17px;
    text-decoration: none;
    border-radius: 7px;
}

.search {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.search input {
    padding: 11px;
    border: 1px solid #ddd;
    border-radius: 6px;
    width: 280px;
}

.search button {
    background: #222;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 6px;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

.table-box {
    overflow-x: auto;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #eee;
    text-align: left;
    font-size: 13px;
}

th {
    background: #222;
    color: white;
}

tr:hover {
    background: #fff7f0;
}

.foto-produk {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.stok {
    background: #e5f7e9;
    color: #258443;
    padding: 6px 10px;
    border-radius: 5px;
}

.edit {
    background: #e6b85c;
    color: black;
    padding: 7px 10px;
    text-decoration: none;
    border-radius: 5px;
}

.hapus {
    background: #d9534f;
    color: white;
    padding: 7px 10px;
    text-decoration: none;
    border-radius: 5px;
}

.kembali {
    display: inline-block;
    margin-top: 20px;
    color: #ff8c32;
    text-decoration: none;
}

.kosong {
    text-align: center;
    padding: 25px;
    color: #888;
}

@media(max-width: 600px) {
    body {
        padding: 12px;
    }

    .container {
        padding: 15px;
    }

    .search input {
        width: 100%;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2>👟 Data Produk</h2>
            <p>Kelola seluruh produk Shoes Store</p>
        </div>

        <a href="tambah.php" class="tambah">
            + Tambah Produk
        </a>
    </div>

    <div class="info">
        <h3><?= $total; ?></h3>
        <p>Produk ditemukan</p>
    </div>

    <form method="GET" class="search">
        <input
            type="text"
            name="cari"
            placeholder="Cari nama produk, kategori..."
            value="<?= htmlspecialchars($cari); ?>"
        >

        <button type="submit">Cari</button>
    </form>

    <div class="table-box">
    <table>

        <tr>
            <th>No</th>
            <th>foto</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Distributor</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if ($total > 0) {
            while ($data = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>

<td>
    <?php if (!empty($data['foto']) &&
        file_exists('../uploads/' . $data['foto'])) { ?>

        <img
            src="../uploads/<?= htmlspecialchars($data['foto']); ?>"
            class="foto-produk"
            alt="Foto Sepatu"
        >

    <?php } else { ?>

        Belum ada foto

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
                <span class="stok">
                    <?= $data['stok']; ?>
                </span>
            </td>

            <td>
                <a class="edit"
                   href="edit.php?id=<?= $data['kd_produk']; ?>">
                   Edit
                </a>

                <a class="hapus"
                   href="hapus.php?id=<?= $data['kd_produk']; ?>"
                   onclick="return confirm('Yakin ingin menghapus produk ini?')">
                   Hapus
                </a>
            </td>
        </tr>

        <?php
            }
        } else {
        ?>

        <tr>
            <td colspan="9" class="kosong">
                Produk tidak ditemukan.
            </td>
        </tr>

        <?php } ?>

    </table>
    </div>

    <a href="../index.php" class="kembali">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>