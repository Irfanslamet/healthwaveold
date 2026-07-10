<?php
require '../config/init.php';
require_role('dokter', '../login.php');

global $conn;

// Ambil ID dokter dari user login
$doctorId = current_user_id();

// Ambil data appointment
$data = mysqli_query(
    $conn,
    "SELECT 
        a.*,
        u.nama

     FROM appointment a

     JOIN users u
     ON a.pasien_id = u.id

     WHERE a.dokter_id = '$doctorId'

     ORDER BY a.tanggal DESC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Doctor Dashboard</title>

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

<?php if (mysqli_num_rows($data) > 0): ?>

    <?php while ($r = mysqli_fetch_assoc($data)): ?>

        <div class="card">

            <h3>
                <?= esc($r['nama']) ?>
            </h3>

            <p>
                📅 Tanggal:
                <b><?= esc($r['tanggal']) ?></b>
            </p>

            <p>
                🕒 Jam:
                <b><?= esc($r['jam']) ?></b>
            </p>

            <p>
                🩺 Keluhan:
                <br>
                <?= esc($r['keluhan']) ?>
            </p>

            <?php if (empty($r['hasil'])): ?>

                <form method="POST" action="hasil.php">

                    <input 
                        type="hidden" 
                        name="id" 
                        value="<?= esc($r['id']) ?>"
                    >

                    <textarea 
                        name="hasil"
                        placeholder="Masukkan diagnosis / hasil konsultasi..."
                        required>
                    </textarea>

                    <br><br>

                    <button class="btn" type="submit">
                        Submit Result
                    </button>

                </form>

            <?php else: ?>

                <p style="color:green;">
                    <b>Completed</b>
                </p>

                <p>
                    <b>Hasil Diagnosa:</b>
                    <br>
                    <?= esc($r['hasil']) ?>
                </p>

            <?php endif; ?>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="card">

        <h3>Tidak ada appointment</h3>

        <p>
            Belum ada pasien yang membuat appointment.
        </p>

    </div>

<?php endif; ?>

</div>

</body>
</html>