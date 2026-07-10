<?php
require '../config/init.php';
require_role('pasien', '../login.php');
global $conn;

$userId = db_escape(current_user_id());

$data = mysqli_query(
    $conn,
    "SELECT a.id, a.tanggal, a.hasil,
            d.nama_dokter, d.spesialis
     FROM appointment a
     JOIN dokter d ON a.dokter_id = d.id
     WHERE a.pasien_id = '$userId'
     ORDER BY a.id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Appointment</title>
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

<?php if (mysqli_num_rows($data) > 0): ?>
    <?php while ($r = mysqli_fetch_assoc($data)): ?>

        <div class="card">
            <h3><?= esc($r['nama_dokter']) ?></h3>
            <p><?= esc($r['spesialis']) ?></p>
            <p>📅 Jadwal: <b><?= esc($r['tanggal']) ?></b></p>

            <?php if (!empty($r['hasil'])): ?>
                <p><b>Hasil Dokter:</b><br><?= nl2br(esc($r['hasil'])) ?></p>
                <a href="cetak_view.php?id=<?= esc($r['id']) ?>" class="btn">
                Lihat Detail</a>


            <?php else: ?>
                <p style="color:#f59e0b">Menunggu hasil dari dokter</p>
            <?php endif; ?>
        </div>

    <?php endwhile; ?>
<?php else: ?>
    <p>Belum ada riwayat appointment.</p>
<?php endif; ?>

</div>

</body>
</html>
