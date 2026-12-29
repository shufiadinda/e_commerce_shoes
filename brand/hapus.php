<?php
include '../db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$hapus = mysqli_query($conn, "
    DELETE FROM brand
    WHERE kd_brand = $id
");

if ($hapus) {
    echo "<script>alert('Brand berhasil dihapus'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Brand gagal dihapus. Periksa apakah brand masih digunakan.'); window.location='index.php';</script>";
}
exit;