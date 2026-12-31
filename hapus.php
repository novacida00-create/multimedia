<?php
require_once __DIR__ . '/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM media WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if ($item) {
    // hapus file fisik jika bukan sample
    if (!isSample($item['nama_file'])) {
        $path = __DIR__ . '/uploads/' . $item['nama_file'];
        if (is_file($path)) @unlink($path);
    }
    $del = $pdo->prepare("DELETE FROM media WHERE id = :id");
    $del->execute([':id' => $id]);
}

header('Location: index.php?success=deleted');
exit;
