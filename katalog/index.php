<?php
session_start();

if (!isset($_SESSION['kd_user']) ||
    !in_array($_SESSION['role'], ['admin', 'user'])) {
    header("Location: ../login.php");
    exit;
}

include '../db.php';

$role = $_SESSION['role'];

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

<title>Katalog | Soleva Shoes</title>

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

/* NAVBAR */
header {
    background: #fff;
    padding: 19px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    box-shadow: 0 3px 18px rgba(76, 52, 35, 0.06);
    position: sticky;
    top: 0;
    z-index: 10;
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
    margin-top: -3px;
}

.menu {
    display: flex;
    gap: 25px;
    align-items: center;
    flex-wrap: wrap;
}

.menu a {
    color: #66574d;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .3s;
}

.menu a:hover,
.menu a.aktif {
    color: #b96b43;
}

/* HERO KATALOG */
.judul {
    text-align: center;
    padding: 65px 15px 38px;
}

.judul .label {
    display: inline-block;
    color: #a85e38;
    background: #f1e3d8;
    padding: 8px 19px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 18px;
}

.judul h1 {
    font-family: 'Playfair Display', serif;
    color: #44352c;
    font-size: 39px;
    margin-bottom: 12px;
}

.judul p {
    color: #938479;
    font-size: 14px;
}

/* CONTAINER */
.container {
    max-width: 1250px;
    margin: auto;
    padding: 20px 25px 65px;
}

.katalog {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(235px, 1fr));
    gap: 27px;
}

/* KARTU PRODUK */
.produk {
    background: #fff;
    padding: 16px;
    border-radius: 17px;
    border: 1px solid #eee5dc;
    box-shadow: 0 5px 20px rgba(76, 52, 35, .045);
    transition: .3s;
}

.produk:hover {
    transform: translateY(-5px);
    box-shadow: 0 13px 30px rgba(76, 52, 35, .11);
}

.gambar {
    width: 100%;
    height: 220px;
    background: #f8f5f0;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 18px;
}

.gambar img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: .4s;
}

.produk:hover .gambar img {
    transform: scale(1.06);
}

.gambar span {
    color: #a99b90;
    font-size: 12px;
}

.produk h3 {
    color: #44372f;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 10px;
    min-height: 22px;
}

.harga {
    color: #b96b43;
    font-weight: 700;
    font-size: 20px;
    margin-bottom: 8px;
}

.stok {
    color: #938479;
    font-size: 12px;
    margin-bottom: 15px;
}

/* FORM */
.produk label {
    display: block;
    margin-top: 12px;
    margin-bottom: 7px;
    font-size: 12px;
    font-weight: 700;
    color: #65564b;
}

.produk select,
.produk input {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #e9dfd5;
    border-radius: 9px;
    background: #fffdfa;
    color: #44372f;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    outline: none;
    transition: .2s;
}

.produk select:focus,
.produk input:focus {
    border-color: #b96b43;
    box-shadow: 0 0 0 3px rgba(185, 107, 67, .09);
}

/* TOMBOL */
.produk button {
    width: 100%;
    margin-top: 20px;
    background: #a85e38;
    color: white;
    border: none;
    padding: 13px;
    border-radius: 9px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.produk button:hover {
    background: #854629;
    transform: translateY(-1px);
}

.produk button:disabled {
    background: #c9c1b9;
    cursor: not-allowed;
    transform: none;
}

/* KOSONG */
.kosong {
    grid-column: 1 / -1;
    text-align: center;
    padding: 65px 20px;
    color: #938479;
    background: white;
    border-radius: 16px;
    border: 1px solid #eee5dc;
}

.kosong h3 {
    font-family: 'Playfair Display', serif;
    color: #44372f;
    margin-bottom: 10px;
    font-size: 23px;
}

/* FOOTER */
footer {
    padding: 28px 15px;
    text-align: center;
    background: #fff;
    color: #938479;
    border-top: 1px solid #eee6dd;
    font-size: 12px;
}

footer strong {
    color: #a85e38;
    letter-spacing: 1px;
}

/* RESPONSIVE */
@media(max-width: 650px) {
    header {
        padding: 16px 5%;
        justify-content: center;
    }

    .menu {
        justify-content: center;
        gap: 15px;
    }

    .menu a {
        font-size: 12px;
    }

    .judul {
        padding-top: 42px;
    }

    .judul h1 {
        font-size: 30px;
    }

    .container {
        padding: 15px 16px 45px;
    }

    .katalog {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 14px;
    }

    .produk {
        padding: 11px;
    }

    .gambar {
        height: 155px;
    }

    .produk h3 {
        font-size: 14px;
    }

    .harga {
        font-size: 17px;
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

    <<nav class="menu">

    <?php if ($role === 'admin') { ?>

        <a href="../index.php">Dashboard Admin</a>
        <a href="index.php" class="aktif">Katalog</a>
        <a href="../keranjang/index.php">Keranjang</a>
        <a href="../pembayaran/index.php">Pembayaran</a>
        <a href="../transaksi/index.php">Transaksi</a>
        <a href="../laporan/index.php">Laporan</a>
        <a href="../logout.php">Logout</a>

    <?php } else { ?>

        <a href="../beranda.php">Beranda</a>
        <a href="index.php" class="aktif">Katalog</a>
        <a href="../keranjang/index.php">Keranjang</a>
        <a href="../pesanan.php">Pesanan Saya</a>
        <a href="../logout.php">Logout</a>

    <?php } ?>

</nav>
</header>

<section class="judul">
    <div class="label">SOLEVA COLLECTION</div>
    <h1>Temukan Sepatu Favoritmu</h1>
    <p>Pilihan sepatu terbaik untuk melengkapi setiap langkahmu.</p>
</section>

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
<?php if ($role === 'user') { ?>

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
            <?= (int)$data['stok'] <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang'; ?>
        </button>

    </form>

<?php } else { ?>

    <p style="background:#f5ebe1; color:#a85e38; padding:12px;
              border-radius:9px; text-align:center; font-size:12px;">
        Mode Admin — Melihat Katalog
    </p>

<?php } ?>

        </div>

        <?php } ?>

    <?php } else { ?>

        <div class="kosong">
            <h3>Produk Belum Tersedia</h3>
            <p>Silakan kunjungi kembali nanti untuk melihat koleksi kami.</p>
        </div>

    <?php } ?>

    </div>
</div>

<footer>
    &copy; <?= date('Y'); ?> <strong>SOLEVA SHOES</strong>. All Rights Reserved.
</footer>

</body>
</html>
```