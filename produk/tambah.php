<?php
include '../db.php';

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
$distributor = mysqli_query($conn, "SELECT * FROM distributor");

if (isset($_POST['simpan'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kd_kategori = (int) $_POST['kd_kategori'];
    $kd_distributor = (int) $_POST['kd_distributor'];
    $harga_beli = (float) $_POST['harga_beli'];
    $harga_jual = (float) $_POST['harga_jual'];
    $stok = (int) $_POST['stok'];

    $foto = '';

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

        $folder = '../uploads/';

        $ekstensi = strtolower(pathinfo(
            $_FILES['foto']['name'], PATHINFO_EXTENSION
        ));

        $daftar_ekstensi = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $daftar_ekstensi)) {
            die("Format foto harus JPG, JPEG, PNG, atau WEBP.");
        }

        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            die("Ukuran foto maksimal 2 MB.");
        }

        $nama_file = uniqid('sepatu_', true) . '.' . $ekstensi;

        if (!move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            $folder . $nama_file
        )) {
            die("Gagal mengunggah foto.");
        }

        $foto = $nama_file;
    }

    $stmt = mysqli_prepare($conn, "
        INSERT INTO produk
        (nama_produk, kd_kategori, kd_distributor,
         harga_beli, harga_jual, stok, foto)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt, "siiddis",
        $nama, $kd_kategori, $kd_distributor,
        $harga_beli, $harga_jual, $stok, $foto
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Produk berhasil ditambahkan!');
            window.location='index.php';
        </script>";
        exit;
    } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk Sepatu</title>
</head>
<body>

<h2>Tambah Produk Sepatu</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Nama Produk</label><br>
    <input type="text" name="nama_produk" required>
    <br><br>

    <label>Kategori</label><br>
    <select name="kd_kategori" required>
        <option value="">Pilih Kategori</option>
        <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
            <option value="<?= $k['kd_kategori'] ?>">
                <?= $k['nm_kategori'] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Distributor</label><br>
    <select name="kd_distributor" required>
        <option value="">Pilih Distributor</option>
        <?php while ($d = mysqli_fetch_assoc($distributor)) { ?>
            <option value="<?= $d['kd_distributor'] ?>">
                <?= $d['nm_distributor'] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Harga Beli</label><br>
    <input type="number" name="harga_beli" required>
    <br><br>

    <label>Harga Jual</label><br>
    <input type="number" name="harga_jual" required>
    <br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" required>
    <br><br>

    <label>Foto Sepatu</label><br>
    <input type="file" name="foto"
           accept=".jpg,.jpeg,.png,.webp">
    <br><br>

    <button type="submit" name="simpan">
        Simpan Produk
    </button>

    <a href="index.php">Kembali</a>

</form>

</body>
</html>