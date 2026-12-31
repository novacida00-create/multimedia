<?php
// Konfigurasi database XAMPP (default)
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_multimedia';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()) .
        '<br><br>Pastikan XAMPP (Apache & MySQL) sudah berjalan dan database <b>db_multimedia</b> sudah di-import dari file <b>database.sql</b>.');
}

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function tipeLabel($tipe) {
    $map = [
        'image' => 'Gambar',
        'audio' => 'Audio',
        'video' => 'Video',
        'animation' => 'Animasi',
    ];
    return $map[$tipe] ?? $tipe;
}

function formatUkuran($bytes) {
    $bytes = (int)$bytes;
    if ($bytes <= 0) return '-';
    $units = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    $n = $bytes;
    while ($n >= 1024 && $i < count($units) - 1) {
        $n /= 1024;
        $i++;
    }
    return ($i === 0 ? (string)(int)$n : number_format($n, 1)) . ' ' . $units[$i];
}

function fileUrl($row) {
    $nama = $row['nama_file'] ?? '';
    if (strpos($nama, 'samples/') === 0) {
        return 'public/' . $nama;
    }
    return 'uploads/' . $nama;
}

function isSample($namaFile) {
    return strpos((string)$namaFile, 'samples/') === 0;
}
