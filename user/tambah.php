
<?php
include '../db.php';

if (isset($_POST['simpan'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $foto = "";

    if (!empty($_FILES['foto']['name'])) {
        $folder = __DIR__ . "/../uploads/user/";

if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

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
        } else {
            die("Foto gagal diupload.");
        }
    }

    $sql = "INSERT INTO user (username, password, email, no_telp, foto, role)
            VALUES ('$username', '$password', '$email', '$no_telp', '$foto', '$role')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>

<h2>Tambah User</h2>

<form method="POST" enctype="multipart/form-data">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    No. Telepon:<br>
    <input type="text" name="no_telp"><br><br>

    Foto User:<br>
    <input type="file" name="foto" accept="image/*"><br><br>

    Role:<br>
    <select name="role" required>
        <option value="admin">Admin</option>
        <option value="user">User</option>
    </select><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>
