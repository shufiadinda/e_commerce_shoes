<?php
include '../db.php';

$query = mysqli_query($conn, "
    SELECT * FROM distributor
    ORDER BY kd_distributor DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Distributor | Shoes Store</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #f5f3ef;
    color: #252525;
}

.container {
    max-width: 1200px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.header h2 { margin: 0; }
.header p { color: #888; font-size: 13px; }

.btn {
    display: inline-block;
    padding: 11px 15px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    border: none;
    cursor: pointer;
}

.btn-add {
    background: #f5a623;
    color: #191919;
    font-weight: bold;
}

.btn-back {
    background: #252525;
    color: white;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}

th { color: #888; }

.btn-edit {
    background: #e8f0fe;
    color: #2457a7;
}

.btn-delete {
    background: #ffe9e9;
    color: #c62828;
}

.empty {
    text-align: center;
    color: #999;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2>🏢 Data Distributor</h2>
            <p>Kelola data pemasok sepatu.</p>
        </div>

        <div>
            <a href="tambah.php" class="btn btn-add">
                + Tambah Distributor
            </a>

            <a href="../index.php" class="btn btn-back">
                Dashboard
            </a>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Distributor</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Nama Sales</th>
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
                    <td><?= htmlspecialchars($data['nm_distributor']); ?></td>
                    <td><?= htmlspecialchars($data['alamat'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($data['no_hp'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($data['email'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($data['nm_sales'] ?? ''); ?></td>

                    <td>
                        <a class="btn btn-edit"
                           href="edit.php?id=<?= $data['kd_distributor']; ?>">
                           Edit
                        </a>

                        <a class="btn btn-delete"
                           href="hapus.php?id=<?= $data['kd_distributor']; ?>"
                           onclick="return confirm('Yakin ingin menghapus distributor ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>

            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada data distributor.
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>