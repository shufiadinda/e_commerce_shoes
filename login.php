<?php
session_start();
include 'db.php';

if (isset($_SESSION['kd_user'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT * FROM user
        WHERE username = '$username'
        LIMIT 1
    ");

    if ($query && mysqli_num_rows($query) == 1) {

        $data = mysqli_fetch_assoc($query);

        // Mendukung password_hash dan password biasa
        $valid = password_verify($password, $data['password'])
            || hash_equals($data['password'], $password);

        if ($valid) {

            session_regenerate_id(true);

            $_SESSION['kd_user'] = $data['kd_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            header("Location: index.php");
            exit;

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Shoes Store</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #252525;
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

h2 {
    text-align: center;
}

p {
    text-align: center;
    color: #888;
}

input {
    width: 100%;
    padding: 13px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 7px;
    box-sizing: border-box;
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
</style>
</head>

<body>

<div class="card">

    <h2>👟 Shoes Store</h2>
    <p>Silakan login ke akun kamu</p>

    <?php if ($error != '') { ?>
        <div class="error">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" name="login">
            LOGIN
        </button>

    </form>

</div>

</body>
</html>