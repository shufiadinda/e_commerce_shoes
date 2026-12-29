<?php
include '../db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM kategori WHERE kd_kategori = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Kategori tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nm_kategori']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $update = mysqli_query($conn, "
        UPDATE kategori
        SET nm_kategori = '$nama',
            keterangan = '$keterangan'
        WHERE kd_kategori = $id
    ");

    if ($update) {
        echo "<script>alert('Kategori berhasil diperbarui'); window.location='index.php';</script>";
        exit;
    } else {
        echo "Gagal memperbarui: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Kategori</title>
<style>
body { font-family: Arial; background: #f5f3ef; padding: 30px; }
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
    <h2>Edit Kategori</h2>

    <form method="POST">
        <label>Nama Kategori</label>
        <input type="text" name="nm_kategori"
               value="<?= htmlspecialchars($data['nm_kategori']); ?>" required>

        <label>Keterangan</label>
        <textarea name="keterangan" rows="4"><?= htmlspecialchars($data['keterangan'] ?? ''); ?></textarea>

        <button type="submit" name="update">Update</button>
        <a href="index.php">Kembali</a>
    </form>
</div>

</body>
</html>