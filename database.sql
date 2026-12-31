-- Database: db_multimedia
-- Jalankan file ini di phpMyAdmin atau MySQL CLI untuk menyiapkan database.

CREATE DATABASE IF NOT EXISTS `db_multimedia`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_multimedia`;

CREATE TABLE IF NOT EXISTS `media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tipe` enum('image','audio','video','animation') NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `nama_asli` varchar(255) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `ukuran` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `media` (`judul`, `deskripsi`, `tipe`, `nama_file`, `nama_asli`, `mime_type`, `ukuran`, `created_at`, `updated_at`) VALUES
('Poster Digital Gunadarma', 'Contoh media gambar berupa poster digital. Mendemonstrasikan penyimpanan dan preview gambar pada sistem.', 'image', 'samples/poster-sample.svg', 'poster-sample.svg', 'image/svg+xml', 2030, NOW(), NOW()),
('Ilustrasi Lanskap Senja', 'Contoh media gambar lanskap dengan nuansa senja untuk menunjukkan tampilan galeri gambar.', 'image', 'samples/landscape-sample.svg', 'landscape-sample.svg', 'image/svg+xml', 1078, NOW(), NOW()),
('Animasi Bola Memantul', 'Contoh media animasi SVG yang menampilkan bola memantul. Menunjukkan bahwa sistem dapat menyimpan dan menampilkan animasi.', 'animation', 'samples/bouncing-ball.svg', 'bouncing-ball.svg', 'image/svg+xml', 774, NOW(), NOW()),
('Audio Nada Demo', 'Contoh media audio (WAV) berupa nada sederhana untuk demonstrasi fitur pemutar audio.', 'audio', 'samples/sample-audio.wav', 'sample-audio.wav', 'audio/wav', 176444, NOW(), NOW()),
('Video Demo Multimedia', 'Contoh media video pendek sebagai demonstrasi fitur pemutar video pada galeri multimedia.', 'video', 'samples/sample-video.mp4', 'sample-video.mp4', 'video/mp4', 81896, NOW(), NOW());
