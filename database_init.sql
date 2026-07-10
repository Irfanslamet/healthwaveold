-- Database initialization script for HealthWave
-- Run in MySQL/MariaDB: mysql -u root -p < database_init.sql

CREATE DATABASE IF NOT EXISTS `healthwave` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `healthwave`;

-- Users table: pasien, dokter (if doctors are also users), admin
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(150) NOT NULL,
  `email` VARCHAR(200) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('pasien','dokter','admin') NOT NULL DEFAULT 'pasien',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dokter table: daftar dokter dan spesialisasinya
CREATE TABLE IF NOT EXISTS `dokter` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_dokter` VARCHAR(150) NOT NULL,
  `spesialis` VARCHAR(150) DEFAULT NULL,
  `sip` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Appointment table: penyimpanan janji dan hasil pemeriksaan
CREATE TABLE IF NOT EXISTS `appointment` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pasien_id` INT UNSIGNED NOT NULL,
  `dokter_id` INT UNSIGNED NOT NULL,
  `tanggal` DATE NOT NULL,
  `jam` TIME DEFAULT NULL,
  `keluhan` TEXT DEFAULT NULL,
  `hasil` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pasien` (`pasien_id`),
  KEY `idx_dokter` (`dokter_id`),
  CONSTRAINT `fk_appointment_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_appointment_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh data minimal
-- Catatan: password harus disimpan sebagai hash (password_hash). Anda bisa melakukan register lewat aplikasi untuk mendapatkan hash yang valid.

INSERT INTO `dokter` (`nama_dokter`, `spesialis`, `sip`, `phone`) VALUES
('dr. Ahmad Santoso', 'Spesialis Penyakit Dalam', 'SIP-12345', '081234567890'),
('dr. Siti Rahma', 'Spesialis Anak', 'SIP-67890', '081298765432');

-- Contoh user admin (password: change_me) -- hash placeholder, ganti dengan password_hash di PHP atau lewat proses registrasi
INSERT INTO `users` (`nama`, `email`, `password`, `role`) VALUES
('Admin HealthWave','admin@healthwave.local','$2y$10$changemechangemechangemechangemechangemech', 'admin');

-- Jika ingin membuat pasien contoh, lebih baik mendaftar lewat UI register.php agar password tersimpan ter-hash dengan benar.

-- End of script
