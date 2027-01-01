```php
<?php
session_start();
include 'db.php';

// Pastikan pelanggan sudah login
if (!isset($_SESSION['kd_user']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$kd_user = (int) $_SESSION['kd_user'];

// ======================================
// PROSES UPLOAD BUKTI TRANSFER
// ======================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_bukti'])) {

    $kd_pembayaran = (int) ($_POST['kd_pembayaran'] ?? 0);

    $cek = mysqli_prepare($conn, "
        SELECT kd_pembayaran, status_pembayaran, bukti_transfer
        FROM pembayaran
        WHERE kd_pembayaran = ?
          AND kd_user = ?
          AND metode_pembayaran = 'Transfer Bank'
    ");

    mysqli_stmt_bind_param($cek, "ii", $kd_pembayaran, $kd_user);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);
    $pesananCek = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($cek);

    if (!$pesananCek) {
        die("Pesanan tidak ditemukan.");
    }

    if ($pesananCek['status_pembayaran'] === 'Lunas') {
        die("Pembayaran sudah lunas. Bukti tidak dapat diganti.");
    }

    if (
        !isset($_FILES['bukti_transfer']) ||
        $_FILES['bukti_transfer']['error'] !== UPLOAD_ERR_OK
    ) {
        die("Silakan pilih foto bukti transfer.");
    }

    $file = $_FILES['bukti_transfer'];

    if ($file['size'] > 3 * 1024 * 1024) {
        die("Ukuran foto maksimal 3 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $jenisFile = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($jenisFile[$mime])) {
        die("Format foto harus JPG, PNG, atau WEBP.");
    }

    $folder = __DIR__ . '/uploads/bukti_transfer/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $namaFile = 'bukti_' . $kd_pembayaran . '_' .
                time() . '.' . $jenisFile[$mime];

    $lokasi = $folder . $namaFile;
    $pathDatabase = 'uploads/bukti_transfer/' . $namaFile;

    if (!move_uploaded_file($file['tmp_name'], $lokasi)) {
        die("Gagal menyimpan foto.");
    }

    $update = mysqli_prepare($conn, "
        UPDATE pembayaran
        SET bukti_transfer = ?,
            status_pembayaran = 'Menunggu Konfirmasi'
        WHERE kd_pembayaran = ?
          AND kd_user = ?
    ");

    mysqli_stmt_bind_param(
        $update,
        "sii",
        $pathDatabase,
        $kd_pembayaran,
        $kd_user
    );

    if (mysqli_stmt_execute($update)) {

        if (!empty($pesananCek['bukti_transfer'])) {
            $fileLama = __DIR__ . '/' . $pesananCek['bukti_transfer'];

            if (is_file($fileLama)) {
                unlink($fileLama);
            }
        }

        mysqli_stmt_close($update);

        header("Location: pesanan.php?upload=berhasil");
        exit;

    } else {
        $error = mysqli_stmt_error($update);
        mysqli_stmt_close($update);
        unlink($lokasi);

        die("Gagal menyimpan database: " . htmlspecialchars($error));
    }
}

// ======================================
// AMBIL DATA PESANAN
// ======================================

$sql = "
    SELECT
        p.kd_pembayaran,
        p.invoice,
        p.tgl_bayar,
        p.metode_pembayaran,
        p.status_pembayaran,
        p.status_pesanan,
        p.bukti_transfer,
        d.kd_produk,
        d.harga_jual,
        d.qty,
        pr.nama_produk,
        w.nm_warna,
        u.nm_ukuran
    FROM pembayaran p
    INNER JOIN detail_pembayaran d
        ON p.kd_pembayaran = d.kd_pembayaran
    LEFT JOIN produk pr
        ON d.kd_produk = pr.kd_produk
    LEFT JOIN warna w
        ON d.kd_warna = w.kd_warna
    LEFT JOIN ukuran u
        ON d.kd_ukuran = u.kd_ukuran
    WHERE p.kd_user = ?
    ORDER BY p.kd_pembayaran DESC
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Gagal mengambil pesanan: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $kd_user);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pesanan Saya | Soleva Shoes</title>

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
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    box-shadow: 0 3px 18px rgba(76,52,35,.06);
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

nav {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}

nav a {
    text-decoration: none;
    color: #66574d;
    font-size: 13px;
    font-weight: 600;
    transition: .3s;
}

nav a:hover,
nav a.aktif {
    color: #b96b43;
}

/* JUDUL */
.judul {
    text-align: center;
    padding: 55px 15px 35px;
}

.judul .label {
    display: inline-block;
    color: #a85e38;
    background: #f1e3d8;
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 16px;
}

.judul h1 {
    font-family: 'Playfair Display', serif;
    font-size: 37px;
    color: #44352c;
    margin-bottom: 10px;
}

.judul p {
    color: #938479;
    font-size: 14px;
}

/* CONTAINER */
.container {
    max-width: 1050px;
    margin: auto;
    padding: 10px 25px 65px;
}

/* NOTIFIKASI */
.notifikasi {
    background: #eaf4e8;
    border: 1px solid #d3e7ce;
    color: #3d713b;
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 22px;
    font-size: 13px;
}

/* KARTU PESANAN */
.kartu {
    background: #fff;
    border: 1px solid #eee5dc;
    border-radius: 17px;
    padding: 25px;
    margin-bottom: 24px;
    box-shadow: 0 5px 22px rgba(76,52,35,.05);
}

/* INVOICE */
.invoice {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding-bottom: 19px;
    border-bottom: 1px solid #eee8e1;
}

.invoice h3 {
    color: #a85e38;
    font-size: 16px;
    margin-bottom: 7px;
}

.tanggal {
    color: #938479;
    font-size: 12px;
}

/* METODE */
.metode {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 17px;
    margin: 18px 0;
    background: #faf7f2;
    border-radius: 12px;
}

.metode-kiri {
    display: flex;
    align-items: center;
    gap: 12px;
}

.ikon-metode {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: #f1e3d8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.metode-kiri small {
    display: block;
    color: #938479;
    font-size: 11px;
    margin-bottom: 5px;
}

.metode-kiri strong {
    color: #49382d;
    font-size: 14px;
}

.label-metode {
    background: #f1e3d8;
    color: #a85e38;
    padding: 8px 13px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

/* STATUS */
.status-box {
    background: #faf7f2;
    padding: 19px;
    border-radius: 12px;
    margin-bottom: 18px;
}

.status-box h4 {
    color: #79563f;
    font-size: 14px;
    margin-bottom: 13px;
}

.status-box p {
    font-size: 13px;
    margin-bottom: 10px;
    line-height: 1.6;
}

.status-label {
    color: #a85e38;
    font-weight: 700;
}

/* BUKTI TRANSFER */
.upload-box {
    border-top: 1px solid #e9dfd5;
    margin-top: 17px;
    padding-top: 17px;
}

.bukti {
    display: block;
    width: 180px;
    max-height: 180px;
    object-fit: contain;
    margin: 13px 0;
    border: 1px solid #eee5dc;
    border-radius: 10px;
    background: white;
    padding: 5px;
}

.upload-box input[type=file] {
    display: block;
    margin: 13px 0;
    max-width: 100%;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
}

.btn-upload {
    background: #a85e38;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 8px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.btn-upload:hover {
    background: #854629;
}

/* PRODUK */
.produk {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 18px 0;
    border-bottom: 1px solid #f0e9e1;
}

.nama-produk {
    font-weight: 700;
    color: #44372f;
    margin-bottom: 8px;
    font-size: 14px;
}

.info {
    font-size: 12px;
    color: #938479;
    line-height: 1.9;
}

.harga {
    text-align: right;
    color: #a85e38;
    font-weight: 700;
    font-size: 14px;
    white-space: nowrap;
}

/* TOTAL */
.ringkasan {
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px dashed #e6ddd3;
}

.total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 15px;
}

.total span:last-child {
    color: #a85e38;
    font-size: 21px;
}

.catatan {
    margin-top: 13px;
    font-size: 12px;
    color: #938479;
    line-height: 1.7;
}

/* PESAN KOSONG */
.kosong {
    background: white;
    padding: 60px 20px;
    text-align: center;
    border-radius: 17px;
    border: 1px solid #eee5dc;
}

.kosong .ikon {
    font-size: 45px;
    margin-bottom: 15px;
}

.kosong h3 {
    font-family: 'Playfair Display', serif;
    color: #44372f;
    font-size: 23px;
    margin-bottom: 10px;
}

.kosong p {
    color: #938479;
    font-size: 13px;
    margin-bottom: 20px;
}

.tombol {
    display: inline-block;
    padding: 12px 22px;
    background: #a85e38;
    color: white;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    transition: .3s;
}

.tombol:hover {
    background: #854629;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 27px 15px;
    background: #fff;
    border-top: 1px solid #eee5dc;
    color: #938479;
    font-size: 12px;
}

footer strong {
    color: #a85e38;
    letter-spacing: 1px;
}

/* RESPONSIVE */
@media(max-width: 650px) {
    header {
        padding: 17px 5%;
        justify-content: center;
    }

    nav {
        justify-content: center;
        gap: 14px;
    }

    nav a {
        font-size: 11px;
    }

    .judul {
        padding-top: 38px;
    }

    .judul h1 {
        font-size: 29px;
    }

    .container {
        padding: 10px 14px 45px;
    }

    .kartu {
        padding: 17px;
    }

    .produk {
        align-items: flex-start;
    }

    .harga {
        font-size: 12px;
    }

    .total span:last-child {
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

    <nav>
        <a href="beranda.php">Beranda</a>
        <a href="katalog/index.php">Katalog</a>
        <a href="keranjang/index.php">Keranjang</a>
        <a href="pesanan.php" class="aktif">Pesanan Saya</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="judul">
    <div class="label">YOUR ORDER HISTORY</div>
    <h1>Pesanan Saya</h1>
    <p>Pantau pesanan dan pembayaranmu dengan mudah.</p>
</section>

<div class="container">

    <?php if (isset($_GET['upload']) && $_GET['upload'] === 'berhasil'): ?>
        <div class="notifikasi">
            ✓ Bukti transfer berhasil diunggah. Silakan tunggu konfirmasi admin.
        </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <?php
        $pesanan = [];

        while ($row = mysqli_fetch_assoc($result)) {

            $id = $row['kd_pembayaran'];

            if (!isset($pesanan[$id])) {
                $pesanan[$id] = [
                    'id' => $row['kd_pembayaran'],
                    'invoice' => $row['invoice'],
                    'tanggal' => $row['tgl_bayar'],
                    'metode' => $row['metode_pembayaran'],
                    'status_pembayaran' => $row['status_pembayaran'],
                    'status_pesanan' => $row['status_pesanan'],
                    'bukti_transfer' => $row['bukti_transfer'],
                    'items' => []
                ];
            }

            $pesanan[$id]['items'][] = $row;
        }
        ?>

        <?php foreach ($pesanan as $data): ?>

            <?php
            $total = 0;

            foreach ($data['items'] as $item) {
                $total += (float)$item['harga_jual'] * (int)$item['qty'];
            }

            $metode = $data['metode'] ?? 'Belum ditentukan';

            if ($metode === 'COD') {
                $ikon = '🚚';
                $keterangan = 'Bayar ketika pesanan diterima';
            } else {
                $ikon = '🏦';
                $keterangan = 'Pembayaran melalui transfer bank';
            }
            ?>

            <div class="kartu">

                <div class="invoice">
                    <div>
                        <h3>Invoice: <?= htmlspecialchars($data['invoice']); ?></h3>

                        <div class="tanggal">
                            Tanggal:
                            <?= !empty($data['tanggal'])
                                ? date('d-m-Y', strtotime($data['tanggal']))
                                : '-'; ?>
                        </div>
                    </div>
                </div>

                <div class="metode">

                    <div class="metode-kiri">
                        <div class="ikon-metode"><?= $ikon; ?></div>

                        <div>
                            <small>Metode Pembayaran</small>
                            <strong><?= htmlspecialchars($metode); ?></strong>
                        </div>
                    </div>

                    <span class="label-metode">
                        <?= htmlspecialchars($metode); ?>
                    </span>

                </div>

                <div class="status-box">

                    <h4>Status Pesanan</h4>

                    <p>
                        Status Pembayaran:
                        <span class="status-label">
                            <?= htmlspecialchars($data['status_pembayaran'] ?? '-'); ?>
                        </span>
                    </p>

                    <p>
                        Status Pesanan:
                        <span class="status-label">
                            <?= htmlspecialchars($data['status_pesanan'] ?? '-'); ?>
                        </span>
                    </p>

                    <?php if ($metode === 'Transfer Bank'): ?>

                        <div class="upload-box">

                            <h4>Bukti Transfer</h4>

                            <?php if (!empty($data['bukti_transfer'])): ?>

                                <p>Foto bukti transfer kamu:</p>

                                <a href="<?= htmlspecialchars($data['bukti_transfer']); ?>"
                                   target="_blank">

                                    <img
                                        src="<?= htmlspecialchars($data['bukti_transfer']); ?>"
                                        class="bukti"
                                        alt="Bukti Transfer">

                                </a>

                            <?php else: ?>

                                <p style="font-size:13px;color:#a65e32;">
                                    Kamu belum mengunggah bukti transfer.
                                </p>

                            <?php endif; ?>

                            <?php if ($data['status_pembayaran'] !== 'Lunas'): ?>

                                <form method="POST"
                                      action="pesanan.php"
                                      enctype="multipart/form-data">

                                    <input type="hidden"
                                           name="kd_pembayaran"
                                           value="<?= (int)$data['id']; ?>">

                                    <input type="file"
                                           name="bukti_transfer"
                                           accept="image/jpeg,image/png,image/webp"
                                           required>

                                    <button
                                        type="submit"
                                        name="upload_bukti"
                                        class="btn-upload">

                                        <?= !empty($data['bukti_transfer'])
                                            ? 'Ganti Bukti Transfer'
                                            : 'Upload Bukti Transfer'; ?>

                                    </button>

                                    <p class="catatan">
                                        Format JPG, PNG, atau WEBP. Maksimal 3 MB.
                                    </p>

                                </form>

                            <?php endif; ?>

                        </div>

                    <?php endif; ?>

                </div>

                <?php foreach ($data['items'] as $item): ?>

                    <div class="produk">

                        <div>
                            <div class="nama-produk">
                                <?= htmlspecialchars($item['nama_produk'] ?? 'Produk tidak ditemukan'); ?>
                            </div>

                            <div class="info">
                                Warna: <?= htmlspecialchars($item['nm_warna'] ?? '-'); ?><br>
                                Ukuran: <?= htmlspecialchars($item['nm_ukuran'] ?? '-'); ?><br>
                                Jumlah: <?= (int)$item['qty']; ?>
                            </div>
                        </div>

                        <div class="harga">
                            <?= rupiah((float)$item['harga_jual'] * (int)$item['qty']); ?>
                        </div>

                    </div>

                <?php endforeach; ?>

                <div class="ringkasan">

                    <div class="total">
                        <span>Total Pesanan</span>
                        <span><?= rupiah($total); ?></span>
                    </div>

                    <p class="catatan">
                        <?= htmlspecialchars($keterangan); ?>.
                        Terima kasih sudah berbelanja di SOLEVA SHOES!
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="kosong">
            <div class="ikon">🛍️</div>
            <h3>Belum Ada Pesanan</h3>
            <p>Kamu belum memiliki riwayat pesanan.</p>

            <a href="katalog/index.php" class="tombol">
                Mulai Belanja
            </a>
        </div>

    <?php endif; ?>

</div>

<footer>
    &copy; <?= date('Y'); ?> <strong>SOLEVA SHOES</strong>. All Rights Reserved.
</footer>

</body>
</html>
```