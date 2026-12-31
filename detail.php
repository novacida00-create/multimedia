<?php
require_once __DIR__ . '/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM media WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();
if (!$item) { http_response_code(404); $notFound = true; } else { $notFound = false; }
$success = isset($_GET['success']) ? $_GET['success'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $notFound ? 'Tidak Ditemukan' : e($item['judul']) ?> | Multimedia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{colors:{brand:{50:'#eef2ff',100:'#e0e7ff',500:'#6366f1',600:'#4f46e5',700:'#4338ca'}}}}}</script>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
  <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <a href="index.php" class="flex items-center gap-3"><span class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">M</span><div><span class="font-bold text-lg tracking-tight text-slate-900">Multimedia</span><span class="block text-[11px] text-slate-500 -mt-0.5">Sistem Manajemen Karya</span></div></a>
      <nav class="flex items-center gap-2 sm:gap-4"><a href="index.php" class="text-sm font-medium px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100">Galeri</a><a href="tambah.php" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition">+ Tambah Media</a></nav>
    </div>
  </header>
  <main class="flex-1">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
      <a href="index.php" class="text-sm text-brand-600 hover:text-brand-800 font-medium">&larr; Kembali ke Galeri</a>

      <?php if ($notFound): ?>
        <div class="mt-10 bg-white rounded-2xl border border-slate-200 p-12 text-center">
          <p class="text-5xl font-bold text-brand-200">404</p>
          <h1 class="text-2xl font-bold text-slate-900 mt-4">Data tidak ditemukan</h1>
          <p class="text-sm text-slate-500 mt-2 mb-6">Karya yang Anda cari mungkin sudah dihapus.</p>
          <a href="index.php" class="inline-flex bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Kembali ke Galeri</a>
        </div>
      <?php else: $url = fileUrl($item); ?>
        <?php if ($success === 'created'): ?><div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">Karya multimedia berhasil ditambahkan ke database.</div><?php endif; ?>
        <?php if ($success === 'updated'): ?><div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">Perubahan karya multimedia berhasil disimpan.</div><?php endif; ?>

        <div class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="bg-slate-900 flex items-center justify-center min-h-[340px] p-4">
            <?php if ($item['tipe'] === 'image' || $item['tipe'] === 'animation'): ?>
              <img src="<?= e($url) ?>" alt="<?= e($item['judul']) ?>" class="max-h-[420px] max-w-full object-contain rounded-lg" />
            <?php elseif ($item['tipe'] === 'audio'): ?>
              <div class="w-full max-w-lg text-center">
                <div class="text-6xl text-indigo-300 mb-4">&#9835;</div>
                <p class="text-indigo-100 text-sm mb-4"><?= e($item['judul']) ?></p>
                <audio controls class="w-full"><source src="<?= e($url) ?>" type="<?= e($item['mime_type'] ?: 'audio/mpeg') ?>" /></audio>
              </div>
            <?php else: ?>
              <video controls class="max-h-[460px] max-w-full rounded-lg"><source src="<?= e($url) ?>" type="<?= e($item['mime_type'] ?: 'video/mp4') ?>" /></video>
            <?php endif; ?>
          </div>

          <div class="p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
              <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-brand-50 text-brand-700 mb-2"><?= e(tipeLabel($item['tipe'])) ?></span>
                <h1 class="text-2xl font-bold text-slate-900"><?= e($item['judul']) ?></h1>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <a href="edit.php?id=<?= (int)$item['id'] ?>" class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">Edit</a>
                <a href="hapus.php?id=<?= (int)$item['id'] ?>" onclick="return confirm('Hapus karya ini secara permanen?')" class="bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">Hapus</a>
              </div>
            </div>

            <p class="text-slate-600 mt-4 whitespace-pre-line text-sm leading-relaxed"><?= e($item['deskripsi'] ?: 'Tidak ada deskripsi untuk karya ini.') ?></p>

            <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-6 text-sm">
              <div><dt class="text-xs uppercase tracking-wide text-slate-400 font-semibold">Nama File Asli</dt><dd class="text-slate-800 mt-1 break-all"><?= e($item['nama_asli'] ?: '-') ?></dd></div>
              <div><dt class="text-xs uppercase tracking-wide text-slate-400 font-semibold">Ukuran File</dt><dd class="text-slate-800 mt-1"><?= e(formatUkuran($item['ukuran'])) ?></dd></div>
              <div><dt class="text-xs uppercase tracking-wide text-slate-400 font-semibold">Tipe MIME</dt><dd class="text-slate-800 mt-1"><?= e($item['mime_type'] ?: '-') ?></dd></div>
              <div><dt class="text-xs uppercase tracking-wide text-slate-400 font-semibold">Ditambahkan</dt><dd class="text-slate-800 mt-1"><?= e($item['created_at']) ?></dd></div>
              <div><dt class="text-xs uppercase tracking-wide text-slate-400 font-semibold">Terakhir Diubah</dt><dd class="text-slate-800 mt-1"><?= e($item['updated_at']) ?></dd></div>
              <div><dt class="text-xs uppercase tracking-wide text-slate-400 font-semibold">ID Record</dt><dd class="text-slate-800 mt-1">#<?= (int)$item['id'] ?></dd></div>
            </dl>

            <div class="mt-6 pt-5 border-t border-slate-100">
              <a href="<?= e($url) ?>" target="_blank" download class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600 hover:text-brand-800">Unduh / Buka File Asli &rarr;</a>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>
  <footer class="bg-white border-t border-slate-200 mt-12"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-slate-500"><p>Multimedia &middot; Tugas Akhir Sistem Multimedia</p><p>Novacida Haqs &middot; 51423115 &middot; 4IA02</p></div></footer>
</body>
</html>
