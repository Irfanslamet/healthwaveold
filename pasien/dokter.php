<?php
require '../config/init.php';
require_role('pasien', '../login.php');
global $conn;

$doctorId = db_escape(input_get('id', 0));

$dokterResult = mysqli_query($conn, "SELECT * FROM dokter WHERE id='$doctorId' LIMIT 1");
$dokter = $dokterResult ? mysqli_fetch_assoc($dokterResult) : null;

if (!$dokter) {
    flash_message('Dokter tidak ditemukan.');
    redirect('../index.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = db_escape(input_post('tanggal'));
    $keluhan = db_escape(input_post('keluhan'));
    $patientId = db_escape(current_user_id());

    $insert = mysqli_query(
        $conn,
        "INSERT INTO appointment (pasien_id, dokter_id, tanggal, keluhan, hasil)
         VALUES ('$patientId', '$doctorId', '$tanggal', '$keluhan', '')"
    );

    if ($insert) {
        redirect('riwayat.php');
    }

    $message = 'Gagal membuat appointment. Silakan coba lagi.';
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Detail</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="navbar-left">
        <button class="back-btn" type="button" onclick="history.back()">← Kembali</button>
        <a class="navbar-brand" href="../index.php">
            <img src="../assets/img/LogoHealthwave.png" alt="HealthWave">
            HealthWave
        </a>
    </div>
    <div class="navbar-right">
        <a class="btn" href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card doctor-detail">
        <img src="https://i.pravatar.cc/150?img=<?= esc($dokter['id']) ?>">
        <h2><?= esc($dokter['nama_dokter']) ?></h2>
        <p><?= esc($dokter['spesialis']) ?></p>

        <form method="POST">
            <h4>Pilih Tanggal Konsultasi</h4>

            <!-- PILIH TANGGAL BEBAS -->
            <input type="date" name="tanggal" required><br><br>

            <textarea name="keluhan"
                      placeholder="Describe your problem"
                      required></textarea>
            <br><br>

            <button class="btn" name="book">Book an Appointment</button>
        </form>
    </div>
</div>

</body>
</html>
