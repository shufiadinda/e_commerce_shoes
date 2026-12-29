<?php
include '../db.php';

// Periksa ID produk
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data produk termasuk nama foto
$stmt = mysqli_prepare($conn, "
    SELECT foto FROM produk
    WHERE kd_produk = ?
");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>
        alert('Produk tidak ditemukan!');
        window.location='index.php';
    </script>";
    exit;
}

// Simpan nama foto
$foto = $data['foto'];

// Hapus produk dari database
$hapus = mysqli_prepare($conn, "
    DELETE FROM produk WHERE kd_produk = ?
");

mysqli_stmt_bind_param($hapus, "i", $id);

if (mysqli_stmt_execute($hapus)) {

    // Hapus foto jika tidak digunakan produk lain
    if (!empty($foto)) {

        $cekFoto = mysqli_prepare($conn, "
            SELECT COUNT(*) AS jumlah
            FROM produk WHERE foto = ?
        ");

        mysqli_stmt_bind_param($cekFoto, "s", $foto);
        mysqli_stmt_execute($cekFoto);

        $hasil = mysqli_stmt_get_result($cekFoto);
        $jumlah = mysqli_fetch_assoc($hasil);

        $lokasiFoto = __DIR__ . '/../uploads/' . basename($foto);

        if ($jumlah['jumlah'] == 0 &&
            is_file($lokasiFoto)) {
            unlink($lokasiFoto);
        }
    }

    echo "<script>
        alert('Produk berhasil dihapus!');
        window.location='index.php';
    </script>";

} else {

    echo "<script>
        alert('Produk gagal dihapus!');
        window.location='index.php';
    </script>";
}

exit;
?>