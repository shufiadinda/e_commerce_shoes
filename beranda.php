
<?php
session_start();

if (!isset($_SESSION['kd_user']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

include 'db.php';

$username = $_SESSION['username'] ?? 'Pelanggan';

// Mengambil produk terbaru
$query = mysqli_query($conn, "
    SELECT * FROM produk
    ORDER BY kd_produk DESC
    LIMIT 4
");

if (!$query) {
    die("Gagal mengambil produk: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Soleva Shoes | Beranda</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>
:root {
    --cream: #f8f5ef;
    --white: #ffffff;
    --brown: #49352c;
    --brown-light: #80604c;
    --terracotta: #b87558;
    --gold: #d5a36b;
    --text: #3d342e;
    --muted: #948980;
    --line: #eee8e0;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    color: var(--text);
}

/* NAVBAR */
header {
    background: rgba(255,255,255,.96);
    padding: 17px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 18px rgba(73,53,44,.05);
    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    font-family: 'Playfair Display', serif;
    font-size: 27px;
    font-weight: 700;
    color: var(--brown);
    letter-spacing: 1px;
    text-decoration: none;
}

.logo span {
    color: var(--terracotta);
}

.menu {
    display: flex;
    align-items: center;
    gap: 25px;
}

.menu a {
    text-decoration: none;
    color: #65564d;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

.menu a:hover,
.menu a.active {
    color: var(--terracotta);
}

.menu .logout {
    background: var(--brown);
    color: white;
    padding: 11px 19px;
    border-radius: 25px;
}

.menu .logout:hover {
    background: var(--terracotta);
    color: white;
}

/* HERO */
.hero {
    width: 86%;
    min-height: 410px;
    margin: 35px auto;
    padding: 55px 7%;
    border-radius: 23px;
    background: linear-gradient(115deg, #f0dfce, #f9eee3);
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    position: relative;
}

.hero::after {
    content: "";
    width: 320px;
    height: 320px;
    border: 1px solid rgba(184,117,88,.16);
    border-radius: 50%;
    position: absolute;
    right: 70px;
    top: -100px;
}

.hero-text {
    max-width: 550px;
    z-index: 1;
}

.hero-text small {
    color: var(--terracotta);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.hero-text h1 {
    font-family: 'Playfair Display', serif;
    font-size: 48px;
    line-height: 1.2;
    margin: 18px 0;
    color: var(--brown);
}

.hero-text h1 span {
    color: var(--terracotta);
}

.hero-text p {
    color: #75665b;
    font-size: 13px;
    line-height: 1.9;
    max-width: 460px;
    margin-bottom: 28px;
}

.btn-belanja {
    display: inline-block;
    background: var(--brown);
    color: white;
    padding: 14px 27px;
    border-radius: 30px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: .25s;
}

.btn-belanja:hover {
    background: var(--terracotta);
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(184,117,88,.2);
}

.hero-image {
    font-size: 150px;
    transform: rotate(-17deg);
    margin-right: 25px;
    z-index: 1;
    filter: drop-shadow(0 20px 15px rgba(73,53,44,.16));
}

/* WELCOME */
.welcome {
    width: 86%;
    margin: 30px auto 0;
    font-size: 13px;
    color: var(--muted);
}

.welcome strong {
    color: var(--brown);
}

/* KEUNGGULAN */
.keunggulan {
    width: 86%;
    margin: 35px auto 55px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.keunggulan-item {
    background: white;
    padding: 23px;
    border: 1px solid var(--line);
    border-radius: 15px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 5px 18px rgba(73,53,44,.035);
    transition: .25s;
}

.keunggulan-item:hover {
    transform: translateY(-4px);
}

.keunggulan-item .icon {
    width: 47px;
    height: 47px;
    display: grid;
    place-items: center;
    background: #f5ebe1;
    border-radius: 13px;
    font-size: 23px;
    flex-shrink: 0;
}

.keunggulan-item h3 {
    font-size: 13px;
    margin-bottom: 6px;
    color: var(--brown);
}

.keunggulan-item p {
    color: var(--muted);
    font-size: 11px;
}

/* PRODUK */
.produk-section {
    width: 86%;
    margin: 60px auto;
}

.judul-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.judul-section small {
    color: var(--terracotta);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.judul-section h2 {
    font-family: 'Playfair Display', serif;
    font-size: 29px;
    color: var(--brown);
    margin-top: 7px;
}

.judul-section a {
    color: var(--terracotta);
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
}

.judul-section a:hover {
    color: var(--brown);
}

.produk-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.produk-card {
    background: white;
    padding: 13px;
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: 0 5px 18px rgba(73,53,44,.04);
    transition: .25s;
}

.produk-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(73,53,44,.09);
}

.produk-foto {
    height: 195px;
    background: #f7f3ed;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

.produk-foto img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: .3s;
}

.produk-card:hover .produk-foto img {
    transform: scale(1.05);
}

.foto-kosong {
    color: var(--muted);
    font-size: 12px;
}

.produk-card h3 {
    font-size: 13px;
    margin: 15px 0 8px;
    color: var(--brown);
    min-height: 34px;
}

.harga {
    color: var(--terracotta);
    font-size: 17px;
    font-weight: 800;
}

.stok {
    color: var(--muted);
    font-size: 11px;
    margin-top: 7px;
}

.btn-detail {
    display: block;
    text-align: center;
    background: #f5ebe1;
    color: var(--brown);
    text-decoration: none;
    padding: 11px;
    border-radius: 9px;
    margin-top: 14px;
    font-weight: 800;
    font-size: 11px;
    transition: .2s;
}

.btn-detail:hover {
    background: var(--brown);
    color: white;
}

.kosong {
    grid-column: 1 / -1;
    background: white;
    padding: 40px;
    text-align: center;
    border-radius: 15px;
    color: var(--muted);
}

/* FOOTER */
footer {
    margin-top: 75px;
    background: var(--brown);
    color: white;
    text-align: center;
    padding: 35px 20px;
}

footer h3 {
    font-family: 'Playfair Display', serif;
    font-size: 23px;
}

footer p {
    color: #d5c5b9;
    font-size: 11px;
    margin-top: 9px;
}

.footer-copy {
    margin-top: 22px;
    padding-top: 17px;
    border-top: 1px solid rgba(255,255,255,.13);
    font-size: 10px;
}

/* RESPONSIVE */
@media(max-width: 950px) {
    .hero {
        min-height: 350px;
    }

    .hero-text h1 {
        font-size: 38px;
    }

    .hero-image {
        font-size: 110px;
        margin-right: 0;
    }

    .produk-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .keunggulan {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 650px) {
    header {
        flex-direction: column;
        gap: 15px;
        padding: 17px 15px;
    }

    .logo {
        font-size: 24px;
    }

    .menu {
        gap: 13px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .menu a {
        font-size: 11px;
    }

    .hero,
    .produk-section,
    .keunggulan,
    .welcome {
        width: 92%;
    }

    .hero {
        flex-direction: column;
        text-align: center;
        padding: 35px 23px;
        gap: 25px;
    }

    .hero-text h1 {
        font-size: 34px;
    }

    .hero-text p {
        font-size: 12px;
    }

    .hero-image {
        font-size: 90px;
    }

    .produk-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .produk-foto {
        height: 145px;
    }

    .produk-card {
        padding: 10px;
    }

    .produk-card h3 {
        font-size: 12px;
    }

    .harga {
        font-size: 14px;
    }

    .judul-section h2 {
        font-size: 23px;
    }
}

@media(max-width: 380px) {
    .produk-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<header>

    <a href="beranda.php" class="logo">
        SOLEVA<span>.</span>
    </a>

    <nav class="menu">
        <a href="beranda.php" class="active">Beranda</a>
        <a href="katalog/index.php">Katalog</a>
        <a href="keranjang/index.php">Keranjang</a>
        <a href="pesanan.php">Pesanan Saya</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>

</header>

<div class="welcome">
    Selamat datang kembali, <strong><?= htmlspecialchars($username); ?></strong> 🤎
</div>

<section class="hero">

    <div class="hero-text">

        <small>WELCOME TO SOLEVA SHOES</small>

        <h1>
            Step Into<br>
            <span>Your Style.</span>
        </h1>

        <p>
            Lengkapi penampilanmu dengan koleksi sepatu pilihan.
            Temukan gaya favoritmu, nikmati kenyamanan di setiap
            langkah, dan tampil percaya diri setiap hari.
        </p>

        <a href="katalog/index.php" class="btn-belanja">
            Belanja Sekarang →
        </a>

    </div>

    <div class="hero-image">
        👟
    </div>

</section>

<section class="keunggulan">

    <div class="keunggulan-item">
        <div class="icon">🚚</div>
        <div>
            <h3>Belanja Praktis</h3>
            <p>Pesan sepatu dengan mudah dari rumah.</p>
        </div>
    </div>

    <div class="keunggulan-item">
        <div class="icon">✨</div>
        <div>
            <h3>Produk Berkualitas</h3>
            <p>Temukan koleksi sepatu pilihan.</p>
        </div>
    </div>

    <div class="keunggulan-item">
        <div class="icon">🤎</div>
        <div>
            <h3>Gaya Setiap Hari</h3>
            <p>Lengkapi penampilan dengan gaya terbaikmu.</p>
        </div>
    </div>

</section>

<section class="produk-section">

    <div class="judul-section">
        <div>
            <small>OUR COLLECTION</small>
            <h2>Produk Terbaru</h2>
        </div>

        <a href="katalog/index.php">Lihat Semua →</a>
    </div>

    <div class="produk-grid">

        <?php if (mysqli_num_rows($query) > 0) { ?>

            <?php while ($data = mysqli_fetch_assoc($query)) { ?>

                <div class="produk-card">

                    <div class="produk-foto">

                        <?php
                        $foto = $data['foto'] ?? '';

                        if (
                            !empty($foto) &&
                            file_exists(__DIR__ . '/uploads/' . $foto)
                        ) {
                        ?>

                            <img
                                src="uploads/<?= htmlspecialchars($foto); ?>"
                                alt="<?= htmlspecialchars($data['nama_produk']); ?>"
                            >

                        <?php } else { ?>

                            <span class="foto-kosong">
                                👟 Foto belum tersedia
                            </span>

                        <?php } ?>

                    </div>

                    <h3>
                        <?= htmlspecialchars($data['nama_produk']); ?>
                    </h3>

                    <div class="harga">
                        Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?>
                    </div>

                    <p class="stok">
                        Stok: <?= (int)$data['stok']; ?> tersedia
                    </p>

                    <a href="katalog/index.php" class="btn-detail">
                        Lihat Produk →
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="kosong">
                <h3>Belum Ada Produk</h3>
                <p>Produk akan tampil setelah ditambahkan oleh admin.</p>
            </div>

        <?php } ?>

    </div>

</section>

<footer>

    <h3>SOLEVA SHOES</h3>

    <p>Step Into Your Style. Find Your Perfect Shoes.</p>

    <div class="footer-copy">
        © 2026 Soleva Shoes. All Rights Reserved.
    </div>

</footer>

</body>
</html>
