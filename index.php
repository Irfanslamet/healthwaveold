<?php
require_once __DIR__ . '/config/init.php';
require_role('pasien');

if (!isset($conn) && function_exists('db_connect')) {
    $conn = db_connect();
}

$userId = db_escape(current_user_id());

$upcomingResult = mysqli_query(
    $conn,
    "SELECT appointment.*, dokter.nama_dokter, dokter.spesialis
     FROM appointment
     JOIN dokter ON appointment.dokter_id = dokter.id
     WHERE pasien_id='$userId'
     ORDER BY tanggal ASC
     LIMIT 1"
);

$doctorsResult = mysqli_query($conn, "SELECT * FROM dokter");
?>

<!DOCTYPE html>
<html>
<head>
    <title>HealthWave</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="navbar-left">
        <button class="back-btn" type="button" onclick="history.back()">← Kembali</button>
        <a class="navbar-brand" href="index.php">
            <img src="assets/img/LogoHealthwave.png" alt="HealthWave">
            HealthWave
        </a>
    </div>
    <div class="navbar-right">
        <span>👋 <?= esc($_SESSION['nama']) ?></span>
        <a class="btn" href="logout.php">Logout</a>
    </div>
</div>

<div class="container">



    <!-- UPCOMING APPOINTMENT -->
    <?php if ($upcoming = mysqli_fetch_assoc($upcomingResult)): ?>
        <div class="card upcoming">
            <div class="doctor">
                <img src="https://i.pravatar.cc/100?img=<?= esc($upcoming['dokter_id']) ?>">
                <div class="info">
                    <strong><?= esc($upcoming['nama_dokter']) ?></strong><br>
                    <small><?= esc($upcoming['spesialis']) ?></small>
                </div>
            </div>

            <div class="time">
                <span><?= esc($upcoming['tanggal']) ?></span>
                <span><?= esc($upcoming['jam'] ?? '09:00') ?></span>
            </div>

            <a href="pasien/riwayat.php" class="btn">View Appointment</a>
        </div>
    <?php endif; ?>

    <!-- POPULAR DOCTORS -->
    <h3>Popular Doctors</h3>

    <?php while ($doctor = mysqli_fetch_assoc($doctorsResult)): ?>
        <div class="card doctor-card">
            <img src="https://i.pravatar.cc/100?img=<?= esc($doctor['id']) ?>">
            <div>
                <strong><?= esc($doctor['nama_dokter']) ?></strong><br>
                <small><?= esc($doctor['spesialis']) ?></small>
            </div>
            <a href="pasien/dokter.php?id=<?= esc($doctor['id']) ?>">Book</a>
        </div>
    <?php endwhile; ?>

</div>
</body>
</html>
