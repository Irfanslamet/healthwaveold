<?php
require '../config/init.php';
require_role('dokter', '../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

$appointmentId = db_escape(input_post('id'));
$hasil = db_escape(input_post('hasil'));

mysqli_query(
    $conn,
    "UPDATE appointment SET hasil='$hasil' WHERE id='$appointmentId'"
);

redirect('dashboard.php');
