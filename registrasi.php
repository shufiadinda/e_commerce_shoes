
<?php
session_start();
include 'db.php';

$error = '';

if (isset($_POST['daftar'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {

        $cek = mysqli_query($conn, "
            SELECT kd_user FROM user
            WHERE username = '$username' OR email = '$email'
        ");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username atau email sudah digunakan!";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = mysqli_query($conn, "
                INSERT INTO user
                (username, password, email, no_telp, role)
                VALUES
                ('$username', '$hash', '$email', '$no_telp', 'user')
            ");

            if ($sql) {
                echo "<script>
                    alert('Pendaftaran berhasil! Silakan login.');
                    window.location='login.php';
                </script>";
                exit;
            } else {
                $error = "Pendaftaran gagal: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Shoes Store</title>

<style>
body {
    margin: 0;
    background: #252525;
    font-family: Arial;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.card {
    background: white;
    width: 350px;
    padding: 30px;
    border-radius: 15px;
}

h2, p {
    text-align: center;
}

input {
    width: 100%;
    padding: 13px;
    margin: 10px 0;
    box-sizing: border-box;
    border: 1px solid #ddd;
    border-radius: 7px;
}

button {
    width: 100%;
    padding: 13px;
    background: #f5a623;
    border: none;
    border-radius: 7px;
    font-weight: bold;
    cursor: pointer;
}

.error {
    color: red;
    text-align: center;
}

a {
    color: #e58a00;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="card">

<h2>👟 Daftar Shoes Store</h2>
<p>Buat akun pelanggan baru</p>

<?php if ($error != ''): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">

    <input type="text" name="username"
           placeholder="Username" required>

    <input type="email" name="email"
           placeholder="Email" required>

    <input type="text" name="no_telp"
           placeholder="Nomor Telepon">

    <input type="password" name="password"
           placeholder="Password (minimal 6 karakter)" required>

    <button type="submit" name="daftar">
        DAFTAR SEKARANG
    </button>

</form>

<p>Sudah punya akun? <a href="login.php">Login</a></p>

</div>

</body>
</html>
