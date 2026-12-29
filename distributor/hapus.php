<?php
include '../db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$hapus = mysqli_query($conn, "
    DELETE FROM distributor
    WHERE kd_distributor = $id
");

if ($hapus) {
    echo "<script>
        alert('Distributor berhasil dihapus');
        window.location='index.php';
    </script>";
} else {
    echo "<script>
        alert('Distributor gagal dihapus. Distributor mungkin masih digunakan oleh produk.');
        window.location='index.php';
    </script>";
}

exit;