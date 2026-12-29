<?php
include '../db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "
    SELECT * FROM distributor
    WHERE kd_distributor = $id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Distributor tidak ditemukan.");
}

if (isset($_POST['update'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nm_distributor']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $sales = mysqli_real_escape_string($conn, $_POST['nm_sales']);

    $update = mysqli_query($conn, "
        UPDATE distributor SET
            nm_distributor = '$nama',
            alamat = '$alamat',
            no_hp = '$no_hp',
            email = '$email',
            nm_sales = '$sales'
        WHERE kd_distributor = $id
    ");

    if ($update) {
        echo "<script>
            alert('Distributor berhasil diperbarui');
            window.location='index.php';
        </script>";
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
<title>Edit Distributor</title>

<style>
body {
    font-family: Arial;
    background: #f5f3ef;
    padding: 30px;
}

.card {
    background: white;
    max-width: 600px;
    margin: 20px auto;
    padding: 28px;
    border-radius: 12px;
}

label {
    display: block;
    margin-top: 17px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border: 1px solid #ddd;
    border-radius: 7px;
    box-sizing: border-box;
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

button {
    background: #f5a623;
    font-weight: bold;
}

a {
    background: #252525;
    color: white;
}
</style>
</head>

<body>

<div class="card">

    <h2>Edit Distributor</h2>

    <form method="POST">

        <label>Nama Distributor</label>
        <input type="text" name="nm_distributor"
        value="<?= htmlspecialchars($data['nm_distributor']); ?>" required>

        <label>Alamat</label>
        <textarea name="alamat" rows="3"><?= htmlspecialchars($data['alamat'] ?? ''); ?></textarea>

        <label>Nomor HP</label>
        <input type="text" name="no_hp"
        value="<?= htmlspecialchars($data['no_hp'] ?? ''); ?>">

        <label>Email</label>
        <input type="email" name="email"
        value="<?= htmlspecialchars($data['email'] ?? ''); ?>">

        <label>Nama Sales</label>
        <input type="text" name="nm_sales"
        value="<?= htmlspecialchars($data['nm_sales'] ?? ''); ?>">

        <button type="submit" name="update">Update</button>
        <a href="index.php">Kembali</a>

    </form>

</div>

</body>
</html>