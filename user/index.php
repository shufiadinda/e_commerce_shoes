
<?php
include '../db.php';

$data = mysqli_query($conn, "SELECT kd_user, username, email, no_telp, foto, role FROM `user` ORDER BY kd_user DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data User | Shoes Store</title>
<style>
* {box-sizing:border-box;margin:0;padding:0}
body {font-family:Arial,sans-serif;background:#f5f3ef;color:#252525}
.container {margin:35px auto;max-width:1100px;padding:25px}
.header {display:flex;justify-content:space-between;align-items:center;margin-bottom:25px}
h2 {color:#191919}
.btn {display:inline-block;padding:11px 17px;border-radius:7px;text-decoration:none;font-size:13px;border:0;cursor:pointer}
.tambah {background:#f5a623;color:#191919;font-weight:bold}
.kembali {background:#191919;color:white}
table {width:100%;border-collapse:collapse;background:white;border-radius:12px;overflow:hidden}
th,td {padding:14px;text-align:left;border-bottom:1px solid #eee;font-size:13px}
th {background:#191919;color:white}
.foto {width:45px;height:45px;object-fit:cover;border-radius:50%}
.edit {background:#e6a23c;color:#191919}
.hapus {background:#dc3545;color:white}
.kosong {text-align:center;color:#888;padding:25px}
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h2>Data User</h2>
            <p style="color:#888;margin-top:7px">Manajemen pengguna Shoes Store</p>
        </div>
        <a href="tambah.php" class="btn tambah">+ Tambah User</a>
    </div>

    <a href="../index.php" class="btn kembali" style="margin-bottom:20px">← Dashboard</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Username</th>
                <th>Email</th>
                <th>No. Telepon</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($data && mysqli_num_rows($data)>0):
            $no=1;
            while($u=mysqli_fetch_assoc($data)):
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if(!empty($u['foto'])): ?>
                        <img class="foto" src="../<?= htmlspecialchars($u['foto']) ?>" alt="Foto">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['no_telp'] ?? '-') ?></td>
                <td><?= htmlspecialchars($u['role'] ?? '-') ?></td>
                <td>
                    <a class="btn edit" href="edit.php?id=<?= $u['kd_user'] ?>">Edit</a>
                    <a class="btn hapus" href="hapus.php?id=<?= $u['kd_user'] ?>"
                    onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="7" class="kosong">Belum ada data user.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
