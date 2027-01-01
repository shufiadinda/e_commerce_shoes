
<?php
session_start();
include 'db.php';

$error = '';

// Jika sudah login, arahkan sesuai role
if (isset($_SESSION['kd_user'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: index.php");
        exit;
    } elseif ($_SESSION['role'] === 'user') {
        header("Location: beranda.php");
        exit;
    }
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi!";
    } else {

        $stmt = mysqli_prepare($conn, "
            SELECT kd_user, username, password, role
            FROM user
            WHERE username = ?
            LIMIT 1
        ");

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        if ($data) {

            $passwordBenar =
                password_verify($password, $data['password']) ||
                hash_equals($data['password'], $password);

            if ($passwordBenar) {

                if ($data['role'] === 'admin' || $data['role'] === 'user') {

                    session_regenerate_id(true);

                    $_SESSION['kd_user'] = $data['kd_user'];
                    $_SESSION['username'] = $data['username'];
                    $_SESSION['role'] = $data['role'];

                    if ($data['role'] === 'admin') {
                        header("Location: index.php");
                        exit;
                    } else {
                        header("Location: beranda.php");
                        exit;
                    }

                } else {
                    $error = "Role akun tidak dikenali!";
                }

            } else {
                $error = "Password yang kamu masukkan salah!";
            }

        } else {
            $error = "Username tidak ditemukan!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Soleva Shoes</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    background: #f7f3ed;
    font-family: 'DM Sans', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
    color: #49352c;
}

.login-wrapper {
    width: 100%;
    max-width: 950px;
    min-height: 550px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(73,53,44,.12);
}

/* PANEL KIRI */
.login-banner {
    background: linear-gradient(145deg, #49352c, #89634e);
    color: white;
    padding: 48px 40px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.login-banner::before {
    content: "";
    width: 300px;
    height: 300px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    position: absolute;
    right: -120px;
    top: -100px;
}

.login-banner::after {
    content: "";
    width: 230px;
    height: 230px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    position: absolute;
    left: -120px;
    bottom: -100px;
}

.brand {
    font-family: 'Playfair Display', serif;
    font-size: 29px;
    letter-spacing: 1px;
    font-weight: 700;
    position: relative;
    z-index: 1;
}

.brand span {
    color: #e6bd8c;
}

.banner-content {
    position: relative;
    z-index: 1;
}

.shoe-icon {
    font-size: 85px;
    margin-bottom: 20px;
    display: block;
    transform: rotate(-15deg);
}

.banner-content h1 {
    font-family: 'Playfair Display', serif;
    font-size: 34px;
    line-height: 1.3;
    margin-bottom: 15px;
}

.banner-content p {
    color: #e8dcd3;
    font-size: 13px;
    line-height: 1.8;
    max-width: 330px;
}

.banner-footer {
    color: #d7c5b7;
    font-size: 10px;
    letter-spacing: 1.5px;
    position: relative;
    z-index: 1;
}

/* PANEL LOGIN */
.login-form-area {
    padding: 55px 48px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-heading {
    margin-bottom: 32px;
}

.login-heading small {
    color: #b87558;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.login-heading h2 {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    margin: 12px 0 8px;
    color: #49352c;
}

.login-heading p {
    color: #968a80;
    font-size: 12px;
}

.error {
    background: #fff0ed;
    border: 1px solid #f0c9bf;
    color: #a34f3b;
    padding: 12px 14px;
    border-radius: 9px;
    font-size: 12px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 9px;
    color: #59483e;
}

.form-group input {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #e9e1d8;
    background: #fcfaf7;
    border-radius: 10px;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: .2s;
}

.form-group input:focus {
    border-color: #b87558;
    background: white;
    box-shadow: 0 0 0 3px rgba(184,117,88,.10);
}

.login-btn {
    width: 100%;
    border: none;
    background: #49352c;
    color: white;
    padding: 15px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 8px;
    transition: .25s;
}

.login-btn:hover {
    background: #b87558;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(184,117,88,.2);
}

.register {
    text-align: center;
    font-size: 12px;
    color: #968a80;
    margin-top: 25px;
}

.register a {
    color: #b87558;
    font-weight: 800;
    text-decoration: none;
}

.register a:hover {
    text-decoration: underline;
}

.form-note {
    text-align: center;
    font-size: 10px;
    color: #aaa098;
    margin-top: 35px;
}

/* RESPONSIVE */
@media(max-width: 700px) {
    body {
        padding: 15px;
    }

    .login-wrapper {
        max-width: 430px;
        grid-template-columns: 1fr;
        min-height: auto;
    }

    .login-banner {
        min-height: 180px;
        padding: 25px;
    }

    .brand {
        font-size: 23px;
    }

    .banner-content {
        margin-top: 25px;
    }

    .shoe-icon {
        display: none;
    }

    .banner-content h1 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .banner-content p {
        font-size: 11px;
    }

    .banner-footer {
        display: none;
    }

    .login-form-area {
        padding: 35px 25px;
    }

    .login-heading h2 {
        font-size: 26px;
    }
}
</style>
</head>

<body>

<div class="login-wrapper">

    <section class="login-banner">

        <div class="brand">SOLEVA<span>.</span></div>

        <div class="banner-content">
            <span class="shoe-icon">👟</span>

            <h1>Step Into<br>Your Style.</h1>

            <p>
                Temukan gaya terbaikmu bersama Soleva Shoes.
                Kenyamanan dan gaya dalam setiap langkah.
            </p>
        </div>

        <div class="banner-footer">
            PREMIUM FOOTWEAR COLLECTION · SOLEVA SHOES
        </div>

    </section>

    <section class="login-form-area">

        <div class="login-heading">
            <small>WELCOME BACK</small>
            <h2>Sign In</h2>
            <p>Silakan masuk untuk melanjutkan aktivitasmu.</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="error">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="login-btn">
                Masuk Sekarang →
            </button>

        </form>

        <div class="register">
            Belum punya akun?
            <a href="register.php">Daftar sekarang</a>
        </div>

        <div class="form-note">
            © 2026 Soleva Shoes. All Rights Reserved.
        </div>

    </section>

</div>

</body>
</html>
