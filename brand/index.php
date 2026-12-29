<?php
include '../db.php';

$query = mysqli_query($conn, "
    SELECT * FROM brand
    ORDER BY kd_brand DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Brand | Shoes Store</title>

<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #f5f3ef;
    color: #252525;
}
.container { max-width: 1100px; margin: auto; }
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    gap: 15px;
}
.header h2 { margin: 0; }
.header p { color: #888; font-size: 13px; }
.btn {
    display: inline-block;
    padding: 11px 16px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    border: none;
    cursor: pointer;
}
.btn-add { background: #f5a623; color: #191919; font-weight: bold; }
.btn-back { background: #252525; color: white; }
.card { background: white; padding: 22px; border-radius: 12px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 500px; }
th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}
th { color: #888; }
.btn-edit { background: #e8f0fe; color: #2457a7; }
.btn-delete { background: #ffe9e9; color: #c62828; }
.empty { text-align: center; color: #999; }
</style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h2>🏷️ Data Brand</h2>
            <p>Kelola merek sepatu pada toko.</p>
        </div>
        <div>
            <a href="tambah.php" class="btn btn-add">+ Tambah Brand</a>
            <a href="../index.php" class="btn btn-back">Dashboard</a>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Brand</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($query) > 0) {
                while ($data = mysqli_fetch_assoc($query)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['nm_brand']); ?></td>
                    <td><?= htmlspecialchars($data['keterangan'] ?? ''); ?></td>
                    <td>
                        <a class="btn btn-edit"
                           href="edit.php?id=<?= $data['kd_brand']; ?>">Edit</a>

                        <a class="btn btn-delete"
                           href="hapus.php?id=<?= $data['kd_brand']; ?>"
                           onclick="return confirm('Yakin ingin menghapus brand ini?')">Hapus</a>
                    </td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="4" class="empty">Belum ada data brand.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>