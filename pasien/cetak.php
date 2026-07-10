<?php
require '../config/init.php';
require_role('pasien', '../login.php');
require '../fpdf/fpdf.php';
global $conn;

$appointmentId = db_escape(input_get('id', 0));
$userId = db_escape(current_user_id());

$q = mysqli_query(
    $conn,
    "SELECT a.*, d.nama_dokter, d.spesialis, u.nama AS nama_pasien, u.email
     FROM appointment a
     JOIN dokter d ON a.dokter_id = d.id
     JOIN users u ON a.pasien_id = u.id
     WHERE a.id = '$appointmentId' AND a.pasien_id = '$userId' LIMIT 1"
);

$r = $q ? mysqli_fetch_assoc($q) : null;

if (!$r) {
    die('Data appointment tidak ditemukan');
}

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetMargins(15, 15, 15);

/* ================= HEADER ================= */
$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,10,'HealthWave Appointment',0,1,'C');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,'Laporan hasil konsultasi dan pemeriksaan',0,1,'C');
$pdf->Ln(4);

$pdf->SetDrawColor(110, 110, 110);
$pdf->SetLineWidth(0.5);
$pdf->Line(15, 32, 195, 32);
$pdf->Ln(10);

/* ================= INFORMASI PASIEN ================= */
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,'Informasi Appointment',0,1);
$pdf->SetFont('Arial','',11);

$pdf->SetFillColor(245, 248, 255);
$pdf->Cell(45,7,'Dokter',0,0,'L',true);
$pdf->Cell(0,7,': '.$r['nama_dokter'],0,1,'L',true);
$pdf->Cell(45,7,'Spesialis',0,0,'L',true);
$pdf->Cell(0,7,': '.$r['spesialis'],0,1,'L',true);
$pdf->Cell(45,7,'Pasien',0,0,'L',true);
$pdf->Cell(0,7,': '.$r['nama_pasien'],0,1,'L',true);
$pdf->Cell(45,7,'Email',0,0,'L',true);
$pdf->Cell(0,7,': '.$r['email'],0,1,'L',true);
$pdf->Cell(45,7,'Jadwal',0,0,'L',true);
$pdf->Cell(0,7,': '.$r['tanggal'],0,1,'L',true);

$pdf->Ln(10);

/* ================= HASIL PEMERIKSAAN ================= */
$pdf->SetFont('Arial','B',13);
$pdf->Cell(0,8,'Hasil Pemeriksaan',0,1);
$pdf->SetFont('Arial','',11);

$hasilText = trim($r['hasil']) ?: 'Belum ada hasil dari dokter.';
$pdf->MultiCell(0,7,$hasilText);

$pdf->Ln(12);
$pdf->SetFont('Arial','I',9);
$pdf->Cell(0,6,'Dicetak dari sistem HealthWave',0,1,'C');

$pdf->Output();
