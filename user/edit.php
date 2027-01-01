
<?php
include '../db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE kd_user = $id");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    die("Data user tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $password = $user['password'];

    // Jika password diisi, password akan diperbarui
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

    // Foto lama tetap digunakan jika tidak upload foto baru
    $foto = $user['foto'];

    if (!empty($_FILES['foto']['name'])) {
        $folder = "../uploads/user/";

        $namaFoto = time() . "_" . basename($_FILES['foto']['name']);
        $tujuan = $folder . $namaFoto;

        $tipe = strtolower(pathinfo($namaFoto, PATHINFO_EXTENSION));
        $izin = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($tipe, $izin)) {
            die("Format foto harus JPG, JPEG, PNG, atau WEBP.");
        }

        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            die("Ukuran foto maksimal 2 MB.");
        }

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
            $foto = "uploads/user/" . $namaFoto;

            // Hapus foto lama hanya jika berada di folder foto user
            if (!empty($user['foto']) &&
                strpos($user['foto'], 'uploads/user/') === 0) {
                $fotoLama = "../" . $user['foto'];

                if (file_exists($fotoLama)) {
                    unlink($fotoLama);
                }
            }
        } else {
            die("Foto gagal diupload.");
        }
    }

    $sql = "UPDATE user SET
            username = '$username',
            password = '$password',
            email = '$email',
            no_telp = '$no_telp',
            foto = '$foto',
            role = '$role'
            WHERE kd_user = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>

<h2>Edit Data User</h2>

<form method="POST" enctype="multipart/form-data">

    Username:<br>
    <input type="text" name="username"
           value="<?= htmlspecialchars($user['username']) ?>" required>
    <br><br>

    Password Baru:<br>
    <input type="password" name="password"
           placeholder="Kosongkan jika tidak ingin mengganti password">
    <br><br>

    Email:<br>
    <input type="email" name="email"
           value="<?= htmlspecialchars($user['email']) ?>" required>
    <br><br>

    No. Telepon:<br>
    <input type="text" name="no_telp"
           value="<?= htmlspecialchars($user['no_telp'] ?? '') ?>">
    <br><br>

    Foto Saat Ini:<br>

    <?php if (!empty($user['foto'])): ?>
        <img src="../<?= htmlspecialchars($user['foto']) ?>"
             width="100" height="100"
             style="object-fit:cover;">
    <?php else: ?>
        Belum ada foto
    <?php endif; ?>

    <br><br>

    Ganti Foto:<br>
    <input type="file" name="foto"
           accept=".jpg,.jpeg,.png,.webp">
    <br><br>

    Role:<br>
    <select name="role" required>
        <option value="admin"
            <?= $user['role'] == 'admin' ? 'selected' : '' ?>>
            Admin
        </option>

        <option value="user"
            <?= $user['role'] == 'user' ? 'selected' : '' ?>>
            User
        </option>
    </select>

    <br><br>

    <button type="submit" name="update">Update</button>
    <a href="index.php">Kembali</a>

</form>

</body>
</html>
