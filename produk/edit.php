<?php
include '../db.php';

// Ambil ID produk
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data produk
$query = mysqli_query($conn,
    "SELECT * FROM produk WHERE kd_produk = $id"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data produk tidak ditemukan!");
}

// Ambil kategori dan distributor
$kategori = mysqli_query($conn, "SELECT * FROM kategori");
$distributor = mysqli_query($conn, "SELECT * FROM distributor");

// Proses update
if (isset($_POST['update'])) {

    $nama = mysqli_real_escape_string(
        $conn, $_POST['nama_produk']
    );

    $kd_kategori = (int) $_POST['kd_kategori'];
    $kd_distributor = (int) $_POST['kd_distributor'];
    $harga_beli = (float) $_POST['harga_beli'];
    $harga_jual = (float) $_POST['harga_jual'];
    $stok = (int) $_POST['stok'];

    // Pertahankan foto lama
    $foto = $data['foto'] ?? '';

    // Jika memilih foto baru
    if (isset($_FILES['foto']) &&
        $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            die("Upload foto gagal. Kode error: " . $_FILES['foto']['error']);
        }

        $ekstensi = strtolower(pathinfo(
            $_FILES['foto']['name'],
            PATHINFO_EXTENSION
        ));

        $daftar_ekstensi = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $daftar_ekstensi)) {
            die("Format foto harus JPG, JPEG, PNG, atau WEBP.");
        }

        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            die("Ukuran foto maksimal 2 MB.");
        }

        $folder = __DIR__ . '/../uploads/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_file = uniqid('sepatu_', true) . '.' . $ekstensi;

        if (!move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            $folder . $nama_file
        )) {
            die("Gagal mengunggah foto baru.");
        }

        $foto = $nama_file;
    }

    // Simpan perubahan
    $stmt = mysqli_prepare($conn, "
        UPDATE produk SET
            nama_produk = ?,
            kd_kategori = ?,
            kd_distributor = ?,
            harga_beli = ?,
            harga_jual = ?,
            stok = ?,
            foto = ?
        WHERE kd_produk = ?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "siiddisi",
        $nama,
        $kd_kategori,
        $kd_distributor,
        $harga_beli,
        $harga_jual,
        $stok,
        $foto,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Produk berhasil diperbarui!');
            window.location='index.php';
        </script>";
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Produk - Shoes Store</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f5f7;
    padding: 30px;
}

.container {
    background: white;
    max-width: 650px;
    margin: auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #ddd;
}

h2 {
    margin-bottom: 10px;
}

p {
    color: #888;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-top: 17px;
    margin-bottom: 7px;
    font-weight: bold;
}

input, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
}

.foto-lama {
    width: 130px;
    height: 130px;
    object-fit: cover;
    border-radius: 8px;
    margin-top: 10px;
}

button {
    width: 100%;
    margin-top: 25px;
    padding: 13px;
    border: none;
    border-radius: 7px;
    background: #ff8c32;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

.kembali {
    display: inline-block;
    margin-top: 20px;
    color: #ff8c32;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="container">

<h2>✏️ Edit Produk</h2>
<p>Ubah informasi produk Shoes Store.</p>

<form method="POST" enctype="multipart/form-data">

<label>Nama Produk</label>
<input type="text" name="nama_produk"
value="<?= htmlspecialchars($data['nama_produk']); ?>"
required>

<label>Kategori</label>
<select name="kd_kategori" required>
<?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
<option value="<?= $k['kd_kategori']; ?>"
<?= $data['kd_kategori'] == $k['kd_kategori']
    ? 'selected' : ''; ?>>
<?= htmlspecialchars($k['nm_kategori']); ?>
</option>
<?php } ?>
</select>

<label>Distributor</label>
<select name="kd_distributor" required>
<?php while ($d = mysqli_fetch_assoc($distributor)) { ?>
<option value="<?= $d['kd_distributor']; ?>"
<?= $data['kd_distributor'] == $d['kd_distributor']
    ? 'selected' : ''; ?>>
<?= htmlspecialchars($d['nm_distributor']); ?>
</option>
<?php } ?>
</select>

<label>Harga Beli</label>
<input type="number" name="harga_beli"
value="<?= $data['harga_beli']; ?>"
min="0" step="any" required>

<label>Harga Jual</label>
<input type="number" name="harga_jual"
value="<?= $data['harga_jual']; ?>"
min="0" step="any" required>

<label>Stok</label>
<input type="number" name="stok"
value="<?= $data['stok']; ?>"
min="0" required>

<label>Foto Produk Saat Ini</label>

<?php if (!empty($data['foto']) &&
    file_exists(__DIR__ . '/../uploads/' . $data['foto'])) { ?>

    <img
        src="../uploads/<?= htmlspecialchars($data['foto']); ?>"
        class="foto-lama"
        alt="Foto produk"
    >

<?php } else { ?>

    <p>Belum ada foto produk.</p>

<?php } ?>

<label>Ganti Foto Produk</label>
<input type="file" name="foto"
accept=".jpg,.jpeg,.png,.webp">

<p>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</p>

<button type="submit" name="update">
Simpan Perubahan
</button>

</form>

<a href="index.php" class="kembali">
← Kembali ke Data Produk
</a>

</div>

</body>
</html>