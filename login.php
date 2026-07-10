<?php
require 'config/init.php';

if (isset($_SESSION['id'])) {
    redirect($_SESSION['role'] === 'dokter' ? 'dokter/dashboard.php' : 'index.php');
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = db_escape(input_post('email'));
    $password = input_post('password');

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    $user = $result ? mysqli_fetch_assoc($result) : null;

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        redirect($user['role'] === 'dokter' ? 'dokter/dashboard.php' : 'index.php');
    }

    $pesan = 'Email atau password salah.';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | HealthWave</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <img src="assets/img/LogoHealthwave.png" alt="HealthWave">
        </div>
        <h2>HealthWave</h2>
        <p>Login ke akun Anda</p>

        <?= flash_message() ?>

        <?php if ($pesan): ?>
            <p style="color:red"><?= esc($pesan) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>

        <a href="register.php">Belum punya akun? Daftar</a>
    </div>
</div>

</body>
</html>
