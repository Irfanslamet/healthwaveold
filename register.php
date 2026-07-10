<?php
require 'config/init.php';

if (isset($_SESSION['id'])) {
    redirect($_SESSION['role'] === 'dokter' ? 'dokter/dashboard.php' : 'index.php');
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = db_escape(input_post('nama'));
    $email = db_escape(input_post('email'));
    $password = password_hash(input_post('password'), PASSWORD_DEFAULT);
    $role = 'pasien';

    $exists = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' LIMIT 1");

    if ($exists && mysqli_num_rows($exists) > 0) {
        $pesan = 'Email sudah terdaftar!';
    } else {
        $insert = mysqli_query(
            $conn,
            "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', '$role')"
        );

        if ($insert) {
            flash_message('Register berhasil! Silakan login.', 'success');
            redirect('login.php');
        }

        $pesan = 'Register gagal, coba lagi.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | HealthWave</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <img src="assets/img/LogoHealthwave.png" alt="HealthWave">
        </div>
        <h2>HealthWave</h2>
        <p>Buat akun pasien</p>

        <?php if ($pesan): ?>
            <p style="color:red"><?= esc($pesan) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input name="nama" placeholder="Nama Lengkap" required>
            <input name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="register">Daftar</button>
        </form>

        <a href="login.php">Sudah punya akun? Login</a>
    </div>
</div>

</body>
</html>