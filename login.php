<?php
session_start();
include "config.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = :username LIMIT 1");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if ($password === $user['password']) {
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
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
<html>

<head>
    <title>Login Klinik</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="login-container">
        <div class="login-box">
            <img src="img/klinik_logo.png" alt="">
            <h2>Rekam Medis</h2>
            <p>Silahkan login untuk melanjutkan.</p>
            <?php if ($error): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>
            <form action="login.php" method="POST">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" name="login">Login</button>
            </form>
            <div class="registrasi-btn">
                <p>Belum punya akun? <a href="registrasi.php" class="registrasi">Registrasi sekarang</a></p>
            </div>
        </div>
        <footer class="footer">
            <p>&copy; 2025 Klinik Daya Juang Bangsa. All rights reserved.</p>
        </footer>
    </div>

</body>

</html>