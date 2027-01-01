
<?php
session_start();
include '../db.php';

// Pastikan pelanggan sudah login
if (!isset($_SESSION['kd_user']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$kd_user = (int) $_SESSION['kd_user'];

// Pastikan checkout berasal dari form
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['checkout'])) {
    header("Location: index.php");
    exit;
}

// Ambil metode pembayaran
$metode_pembayaran = $_POST['metode_pembayaran'] ?? '';

if (!in_array($metode_pembayaran, ['Transfer Bank', 'COD'], true)) {
    die("Metode pembayaran tidak valid.");
}

// Tentukan status pembayaran otomatis
if ($metode_pembayaran === 'Transfer Bank') {
    $status_pembayaran = 'Menunggu Konfirmasi';
} else {
    $status_pembayaran = 'Belum Dibayar';
}

$status_pesanan = 'Menunggu Diproses';

// Ambil keranjang pelanggan
$query = mysqli_query($conn, "
    SELECT
        kb.kd_produk,
        kb.kd_warna,
        kb.kd_ukuran,
        kb.qty,
        p.nama_produk,
        p.harga_jual,
        p.stok,
        p.kd_brand
    FROM keranjang_belanja kb
    INNER JOIN produk p ON kb.kd_produk = p.kd_produk
    WHERE kb.kd_user = $kd_user
");

if (!$query) {
    die("Gagal mengambil keranjang: " . mysqli_error($conn));
}

if (mysqli_num_rows($query) == 0) {
    die("Keranjang belanja masih kosong.");
}

$items = [];

while ($item = mysqli_fetch_assoc($query)) {

    if ((int)$item['qty'] <= 0) {
        die("Jumlah produk tidak valid.");
    }

    if ((int)$item['stok'] < (int)$item['qty']) {
        die("Stok produk " .
            htmlspecialchars($item['nama_produk']) .
            " tidak mencukupi.");
    }

    if (empty($item['kd_brand'])) {
        die("Brand produk " .
            htmlspecialchars($item['nama_produk']) .
            " belum diisi.");
    }

    $items[] = $item;
}

// Mulai transaksi database
mysqli_begin_transaction($conn);

try {

    $invoice = "INV-" . date("YmdHis") . "-" . $kd_user;
    $tgl_bayar = date("Y-m-d");

    // Simpan pembayaran dan status
    $stmt = mysqli_prepare($conn, "
        INSERT INTO pembayaran
        (
            invoice,
            tgl_bayar,
            kd_user,
            metode_pembayaran,
            status_pembayaran,
            status_pesanan
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssisss",
        $invoice,
        $tgl_bayar,
        $kd_user,
        $metode_pembayaran,
        $status_pembayaran,
        $status_pesanan
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception(mysqli_stmt_error($stmt));
    }

    $kd_pembayaran = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // Simpan detail pembayaran
    $detail = mysqli_prepare($conn, "
        INSERT INTO detail_pembayaran
        (
            kd_pembayaran,
            kd_produk,
            kd_warna,
            kd_ukuran,
            kd_brand,
            harga_jual,
            qty
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$detail) {
        throw new Exception(mysqli_error($conn));
    }

    // Kurangi stok
    $stok_stmt = mysqli_prepare($conn, "
        UPDATE produk
        SET stok = stok - ?
        WHERE kd_produk = ? AND stok >= ?
    ");

    if (!$stok_stmt) {
        throw new Exception(mysqli_error($conn));
    }

    foreach ($items as $item) {

        $kd_produk = (int)$item['kd_produk'];
        $kd_warna = (int)$item['kd_warna'];
        $kd_ukuran = (int)$item['kd_ukuran'];
        $kd_brand = (int)$item['kd_brand'];
        $harga = (float)$item['harga_jual'];
        $qty = (int)$item['qty'];

        mysqli_stmt_bind_param(
            $detail,
            "iiiiidi",
            $kd_pembayaran,
            $kd_produk,
            $kd_warna,
            $kd_ukuran,
            $kd_brand,
            $harga,
            $qty
        );

        if (!mysqli_stmt_execute($detail)) {
            throw new Exception(mysqli_stmt_error($detail));
        }

        mysqli_stmt_bind_param(
            $stok_stmt,
            "iii",
            $qty,
            $kd_produk,
            $qty
        );

        if (!mysqli_stmt_execute($stok_stmt) ||
            mysqli_stmt_affected_rows($stok_stmt) !== 1) {
            throw new Exception("Gagal memperbarui stok produk.");
        }
    }

    mysqli_stmt_close($detail);
    mysqli_stmt_close($stok_stmt);

    // Hapus keranjang
    $hapus = mysqli_prepare($conn, "
        DELETE FROM keranjang_belanja
        WHERE kd_user = ?
    ");

    if (!$hapus) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($hapus, "i", $kd_user);

    if (!mysqli_stmt_execute($hapus)) {
        throw new Exception(mysqli_stmt_error($hapus));
    }

    mysqli_stmt_close($hapus);

    // Simpan transaksi
    mysqli_commit($conn);

    echo "<script>
        alert('Checkout berhasil! Invoice: $invoice');
        window.location.href = '../pesanan.php';
    </script>";
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);

    die("Checkout gagal: " .
        htmlspecialchars($e->getMessage()));
}
?>
