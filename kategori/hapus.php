<?php
include '../db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$hapus = mysqli_query($conn, "
    DELETE FROM kategori
    WHERE kd_kategori = $id
");

if ($hapus) {
    echo "<script>alert('Kategori berhasil dihapus'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Kategori gagal dihapus. Kategori mungkin masih digunakan oleh produk.'); window.location='index.php';</script>";
}
exit;