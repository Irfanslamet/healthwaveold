<?php
require '../config/init.php';
require_role('pasien', '../login.php');

global $conn;

$appointmentId = db_escape(input_get('id', 0));
$userId = db_escape(current_user_id());

$q = mysqli_query(
    $conn,
    "SELECT a.*, d.nama_dokter
     FROM appointment a
     JOIN dokter d ON a.dokter_id = d.id
     WHERE a.id='$appointmentId' AND a.pasien_id='$userId' LIMIT 1"
);

$r = $q ? mysqli_fetch_assoc($q) : null;

if (!$r) {
    flash_message('Appointment tidak ditemukan.');
    redirect('riwayat.php');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Appointment</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="navbar-left">
        <button class="back-btn" type="button" onclick="history.back()">← Kembali</button>
        <a class="navbar-brand" href="riwayat.php">
            <img src="../assets/img/LogoHealthwave.png" alt="HealthWave">
            HealthWave
        </a>
    </div>
    <div class="navbar-right">
        <a class="btn" href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h3><?= esc($r['nama_dokter']) ?></h3>
        <p>📅 <?= esc($r['tanggal']) ?></p>

        <p><b>Hasil Dokter:</b></p>
        <p style="white-space:pre-line">
            <?= esc($r['hasil'] ?: 'Belum ada hasil dari dokter.') ?>
        </p>

        <br>
        <a href="cetak.php?id=<?= esc($r['id']) ?>" class="btn">🖨️ Cetak PDF</a>
    </div>
</div>

</body>
</html>
