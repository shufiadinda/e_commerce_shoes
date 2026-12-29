<?php
include '../db.php';

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nm_kategori']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = mysqli_query($conn, "
        INSERT INTO kategori (nm_kategori, keterangan)
        VALUES ('$nama', '$keterangan')
    ");

    if ($query) {
        echo "<script>alert('Kategori berhasil ditambahkan'); window.location='index.php';</script>";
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
<title>Tambah Kategori</title>
<style>
body {
    font-family: Arial;
    background: #f5f3ef;
    padding: 30px;
}
.card {
    background: white;
    max-width: 550px;
    margin: 30px auto;
    padding: 28px;
    border-radius: 12px;
}
label { display: block; margin-top: 17px; font-weight: bold; }
input, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border: 1px solid #ddd;
    border-radius: 7px;
}
button, a {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 17px;
    border: none;
    border-radius: 7px;
    text-decoration: none;
    cursor: pointer;
}
button { background: #f5a623; font-weight: bold; }
a { background: #252525; color: white; }
</style>
</head>
<body>

<div class="card">
    <h2>Tambah Kategori</h2>

    <form method="POST">
        <label>Nama Kategori</label>
        <input type="text" name="nm_kategori" required>

        <label>Keterangan</label>
        <textarea name="keterangan" rows="4"></textarea>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>
</div>

</body>
</html>