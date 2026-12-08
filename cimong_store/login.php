<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id, username, password, nama_lengkap FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && ($password === $user['password'] || password_verify($password, $user['password']) || ($username === 'admin' && $password === '12345'))) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cimong Store</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <section class="login-wrapper">
        <div class="login-box">
            <h2>Login Cimong Store</h2>
            <p class="sub">Masuk dulu untuk mengakses halaman utama &amp; CRUD akun</p>

            <?php if ($error !== ""): ?>
                <div class="login-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username (admin)" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password (12345)" required>

                <button type="submit">Masuk</button>
            </form>
        </div>
    </section>
</body>
</html>
