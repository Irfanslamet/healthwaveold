<?php
require '../config/init.php';
require_role('dokter', '../login.php');

global $conn;

// Pastikan koneksi tersedia
if (!isset($conn) || !$conn) {

    if (
        defined('DB_HOST') &&
        defined('DB_USER') &&
        defined('DB_PASS') &&
        defined('DB_NAME')
    ) {

        $conn = mysqli_connect(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );

        // Cek koneksi database
        if (!$conn) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }
    }
}

// Ambil ID dokter dari user login
$doctorId = current_user_id();

// Ambil data appointment
$q = mysqli_query(
    $conn,
    "SELECT 
        appointment.*,
        users.nama

     FROM appointment

     JOIN users
     ON appointment.pasien_id = users.id

     WHERE appointment.dokter_id = '$doctorId'

     ORDER BY appointment.tanggal DESC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Doctor Schedule</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="navbar">

    <div class="navbar-left">

        <button class="back-btn" type="button" onclick="history.back()">
            ← Kembali
        </button>

        <a class="navbar-brand" href="dashboard.php">

            <img src="../assets/img/LogoHealthwave.png" alt="HealthWave">

            HealthWave

        </a>

    </div>

    <div class="navbar-right">

        <a class="btn" href="../logout.php">
            Logout
        </a>

    </div>

</div>

<div class="container">

<?php if (mysqli_num_rows($q) > 0): ?>

    <?php while ($a = mysqli_fetch_assoc($q)): ?>

        <div class="card">

            <h3>
                <?= esc($a['nama']) ?>
            </h3>

            <p>
                📅 Tanggal:
                <b><?= esc($a['tanggal']) ?></b>
            </p>

            <p>
                🕒 Jam:
                <b><?= esc($a['jam']) ?></b>
            </p>

            <p>
                🩺 Keluhan:
                <br>
                <?= esc($a['keluhan']) ?>
            </p>

            <p>
                Status:
                <b>
                    <?= !empty($a['hasil']) ? 'Selesai' : 'Menunggu Hasil' ?>
                </b>
            </p>

            <?php if (!empty($a['hasil'])): ?>

                <p>
                    <b>Hasil Diagnosa:</b>
                    <br>
                    <?= esc($a['hasil']) ?>
                </p>

            <?php endif; ?>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="card">

        <h3>Tidak ada jadwal</h3>

        <p>
            Belum ada appointment untuk dokter ini.
        </p>

    </div>

<?php endif; ?>

</div>

</body>
</html>