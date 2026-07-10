<?php
require '../config/init.php';
require_role('pasien', '../login.php');

// Pastikan koneksi tersedia
if (!isset($conn) || !$conn) {
    if (
        defined('DB_HOST') &&
        defined('DB_USER') &&
        defined('DB_PASS') &&
        defined('DB_NAME')
    ) {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    } else {
        $conn = null;
    }
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patientId = db_escape(current_user_id());
    $dokter = db_escape(input_post('dokter'));
    $tanggal = db_escape(input_post('tanggal'));
    $jam = db_escape(input_post('jam'));
    $keluhan = db_escape(input_post('keluhan'));

    // hasil diisi dokter nanti
    $hasil = '';

    $insert = mysqli_query(
        $conn,
        "INSERT INTO appointment 
        (pasien_id, dokter_id, tanggal, jam, keluhan, hasil)

        VALUES 
        ('$patientId', '$dokter', '$tanggal', '$jam', '$keluhan', '$hasil')"
    );

    if ($insert) {
        redirect('riwayat.php');
    }

    $message = 'Gagal menyimpan appointment. Coba lagi.';
}

// Ambil data dokter
$doctorsResult = mysqli_query($conn, "SELECT * FROM dokter");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Appointment</title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="navbar">

    <div class="navbar-left">

        <button class="back-btn" type="button" onclick="history.back()">
            ← Kembali
        </button>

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

        <h2>Buat Appointment</h2>

        <?php if ($message): ?>
            <p style="color:red;">
                <?= esc($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Dokter</label>

            <select name="dokter" required>

                <option value="">-- Pilih Dokter --</option>

                <?php while ($doctor = mysqli_fetch_assoc($doctorsResult)): ?>

                    <option value="<?= esc($doctor['id']) ?>">
                        <?= esc($doctor['nama_dokter']) ?>
                    </option>

                <?php endwhile; ?>

            </select>

            <label>Tanggal Konsultasi</label>
            <input type="date" name="tanggal" required>

            <label>Jam Konsultasi</label>
            <input type="time" name="jam" required>

            <label>Keluhan</label>

            <textarea 
                name="keluhan" 
                placeholder="Masukkan keluhan anda..."
                required>
            </textarea>

            <button class="btn" type="submit" name="simpan">
                Simpan Appointment
            </button>

        </form>

    </div>

</div>

</body>
</html>