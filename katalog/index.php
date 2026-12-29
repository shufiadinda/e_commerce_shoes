
<?php
include '../db.php';

// Mengambil data produk
$query = mysqli_query($conn, "
    SELECT * FROM produk
    ORDER BY kd_produk DESC
");

if (!$query) {
    die("Gagal mengambil produk: " . mysqli_error($conn));
}

// Mengambil data warna
$queryWarna = mysqli_query($conn, "SELECT * FROM warna");
$daftarWarna = [];

while ($w = mysqli_fetch_assoc($queryWarna)) {
    $daftarWarna[] = $w;
}

// Mengambil data ukuran
$queryUkuran = mysqli_query($conn, "SELECT * FROM ukuran");
$daftarUkuran = [];

while ($u = mysqli_fetch_assoc($queryUkuran)) {
    $daftarUkuran[] = $u;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Katalog Shoes Store</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f5f7;
    margin: 0;
    padding: 0;
}

header {
    background: #191919;
    color: white;
    padding: 25px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

header h2 {
    margin: 0;
    color: #ffa51f;
}

header a {
    color: white;
    text-decoration: none;
    background: #ffa51f;
    padding: 11px 18px;
    border-radius: 6px;
    font-weight: bold;
}

.judul {
    text-align: center;
    padding: 30px 15px 10px;
}

.judul h1 {
    color: #222;
    margin-bottom: 10px;
}

.judul p {
    color: #777;
}

.container {
    max-width: 1250px;
    margin: auto;
    padding: 20px;
}

.katalog {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 25px;
}

.produk {
    background: white;
    padding: 18px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #ddd;
    transition: 0.3s;
}

.produk:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px #ccc;
}

.gambar {
    width: 100%;
    height: 190px;
    background: #f5f5f5;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.gambar img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.produk h3 {
    color: #222;
    margin-bottom: 8px;
}

.harga {
    color: #ff8c32;
    font-weight: bold;
    font-size: 20px;
}

.stok {
    color: #666;
    font-size: 14px;
}

.produk label {
    display: block;
    margin-top: 12px;
    margin-bottom: 5px;
    font-size: 14px;
    font-weight: bold;
}

.produk select,
.produk input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
}

.produk button {
    width: 100%;
    margin-top: 18px;
    background: #ffa51f;
    color: #222;
    border: none;
    padding: 12px;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
}

.produk button:hover {
    background: #ed9410;
}

.produk button:disabled {
    background: #aaa;
    cursor: not-allowed;
}

.kosong {
    text-align: center;
    padding: 50px;
    color: #777;
    background: white;
    border-radius: 10px;
}

footer {
    margin-top: 40px;
    padding: 20px;
    text-align: center;
    background: #191919;
    color: white;
}

@media(max-width: 600px) {
    header {
        padding: 20px;
    }

    .container {
        padding: 12px;
    }
}
</style>
</head>

<body>

<header>
    <h2>👟 SHOES.STORE</h2>

    <a href="../index.php">Kembali ke Dashboard</a>
</header>

<div class="judul">
    <h1>KATALOG SHOES STORE</h1>
    <p>Temukan sepatu favoritmu dan pilih gaya terbaikmu!</p>
</div>

<div class="container">

<div class="katalog">

<?php if (mysqli_num_rows($query) > 0) { ?>

    <?php while ($data = mysqli_fetch_assoc($query)) { ?>

    <div class="produk">

        <div class="gambar">

        <?php
        $foto = $data['foto'] ?? '';

        if (
            !empty($foto) &&
            file_exists(__DIR__ . '/../uploads/' . $foto)
        ) {
        ?>

            <img
                src="../uploads/<?= htmlspecialchars($foto); ?>"
                alt="<?= htmlspecialchars($data['nama_produk']); ?>"
            >

        <?php } else { ?>

            <span>Foto belum tersedia</span>

        <?php } ?>

        </div>

        <h3>
            <?= htmlspecialchars($data['nama_produk']); ?>
        </h3>

        <p class="harga">
            Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?>
        </p>

        <p class="stok">
            Stok tersedia: <?= (int)$data['stok']; ?>
        </p>

        <form action="../keranjang/tambah.php" method="POST">

            <input type="hidden"
                   name="kd_produk"
                   value="<?= (int)$data['kd_produk']; ?>">

            <label>Pilih Warna</label>

            <select name="kd_warna" required>
                <option value="">-- Pilih Warna --</option>

                <?php foreach ($daftarWarna as $w) { ?>

                    <option value="<?= (int)$w['kd_warna']; ?>">
                        <?= htmlspecialchars($w['nm_warna']); ?>
                    </option>

                <?php } ?>

            </select>

            <label>Pilih Ukuran</label>

            <select name="kd_ukuran" required>
                <option value="">-- Pilih Ukuran --</option>

                <?php foreach ($daftarUkuran as $u) { ?>

                    <option value="<?= (int)$u['kd_ukuran']; ?>">
                        <?= htmlspecialchars($u['nm_ukuran']); ?>
                    </option>

                <?php } ?>

            </select>

            <label>Jumlah</label>

            <input type="number"
                   name="qty"
                   value="1"
                   min="1"
                   max="<?= (int)$data['stok']; ?>"
                   required
                   <?= (int)$data['stok'] <= 0 ? 'disabled' : ''; ?>>

            <button type="submit"
                    <?= (int)$data['stok'] <= 0 ? 'disabled' : ''; ?>>

                <?= (int)$data['stok'] <= 0
                    ? 'Stok Habis'
                    : 'Tambah ke Keranjang'; ?>

            </button>

        </form>

    </div>

    <?php } ?>

<?php } else { ?>

    <div class="kosong">
        <h3>Produk belum tersedia</h3>
        <p>Silakan tambahkan produk terlebih dahulu.</p>
    </div>

<?php } ?>

</div>
</div>

<footer>
    &copy; 2026 Shoes Store. All Rights Reserved.
</footer>

</body>
</html>
