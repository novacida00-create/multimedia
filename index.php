<?php
require_once __DIR__ . '/koneksi.php';

$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$allowed = ['image', 'audio', 'video', 'animation'];
if ($tipe !== '' && !in_array($tipe, $allowed, true)) $tipe = '';

$sql = "SELECT * FROM media";
$where = [];
$params = [];
if ($tipe !== '') { $where[] = "tipe = :tipe"; $params[':tipe'] = $tipe; }
if ($q !== '') {
    $where[] = "(judul LIKE :q1 OR deskripsi LIKE :q2)";
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
}
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY created_at DESC, id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$stats = ['total' => 0, 'image' => 0, 'audio' => 0, 'video' => 0, 'animation' => 0];
$rows = $pdo->query("SELECT tipe, COUNT(*) as c FROM media GROUP BY tipe")->fetchAll();
foreach ($rows as $r) { $stats[$r['tipe']] = (int)$r['c']; $stats['total'] += (int)$r['c']; }

$success = isset($_GET['success']) ? $_GET['success'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Multimedia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{colors:{brand:{50:'#eef2ff',100:'#e0e7ff',500:'#6366f1',600:'#4f46e5',700:'#4338ca'}}}}}</script>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
  <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <a href="index.php" class="flex items-center gap-3">
        <span class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">M</span>
        <div>
          <span class="font-bold text-lg tracking-tight text-slate-900">Multimedia</span>
          <span class="block text-[11px] text-slate-500 -mt-0.5">Sistem Manajemen Karya</span>
        </div>
      </a>
      <nav class="flex items-center gap-2 sm:gap-4">
        <a href="index.php" class="text-sm font-medium px-3 py-2 rounded-lg bg-brand-50 text-brand-700">Galeri</a>
        <a href="tambah.php" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition">
          <span>+ Tambah Media</span>
        </a>
      </nav>
    </div>
  </header>

  <main class="flex-1">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="bg-gradient-to-r from-brand-600 to-indigo-500 rounded-2xl p-8 text-white shadow-lg mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
          <div>
            <p class="text-indigo-100 text-xs font-semibold uppercase tracking-wider mb-2">Sistem Manajemen Multimedia (XAMPP / MySQL)</p>
            <h1 class="text-3xl font-bold tracking-tight">Kelola Seluruh Karya Multimedia Anda</h1>
            <p class="text-indigo-100 mt-2 max-w-2xl text-sm">Simpan, tampilkan, ubah, dan hapus koleksi gambar, audio, video, serta animasi dalam satu aplikasi web berbasis CRUD.</p>
          </div>
          <a href="tambah.php" class="inline-flex items-center justify-center bg-white text-brand-700 hover:bg-indigo-50 font-semibold text-sm px-5 py-3 rounded-xl shadow-sm transition shrink-0">+ Unggah Karya Baru</a>
        </div>
      </div>

      <?php if ($success === 'created'): ?>
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">Karya multimedia berhasil ditambahkan.</div>
      <?php elseif ($success === 'updated'): ?>
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">Perubahan karya multimedia berhasil disimpan.</div>
      <?php elseif ($success === 'deleted'): ?>
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">Data media berhasil dihapus beserta file-nya dari server.</div>
      <?php endif; ?>

      <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
          <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Total Karya</p>
          <p class="text-2xl font-bold text-slate-900 mt-1"><?= $stats['total'] ?></p>
        </div>
        <?php foreach (['image' => 'Gambar', 'audio' => 'Audio', 'video' => 'Video', 'animation' => 'Animasi'] as $k => $label): ?>
          <a href="index.php?tipe=<?= e($k) ?>" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-brand-300 hover:shadow transition">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wide"><?= e($label) ?></p>
            <p class="text-2xl font-bold text-brand-600 mt-1"><?= $stats[$k] ?></p>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6">
        <form method="GET" action="index.php" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
          <div class="flex flex-wrap gap-2">
            <a href="index.php" class="px-3 py-2 rounded-lg text-sm font-medium <?= $tipe === '' ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">Semua</a>
            <?php foreach (['image' => 'Gambar', 'audio' => 'Audio', 'video' => 'Video', 'animation' => 'Animasi'] as $k => $label): ?>
              <a href="index.php?tipe=<?= e($k) ?><?= $q !== '' ? '&q=' . urlencode($q) : '' ?>" class="px-3 py-2 rounded-lg text-sm font-medium <?= $tipe === $k ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
          </div>
          <div class="flex-1"></div>
          <div class="flex gap-2">
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau deskripsi..." class="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500" />
            <?php if ($tipe !== ''): ?><input type="hidden" name="tipe" value="<?= e($tipe) ?>" /><?php endif; ?>
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition">Cari</button>
          </div>
        </form>
      </div>

      <?php if (count($items) === 0): ?>
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
          <div class="w-14 h-14 mx-auto rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-2xl mb-4">+</div>
          <h2 class="text-lg font-semibold text-slate-800">Belum ada karya multimedia</h2>
          <p class="text-sm text-slate-500 mt-1 mb-5">Unggah gambar, audio, video, atau animasi pertama Anda untuk memulai koleksi.</p>
          <a href="tambah.php" class="inline-flex bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Tambah Media</a>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
          <?php foreach ($items as $item): $url = fileUrl($item); ?>
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
              <div class="relative h-44 bg-slate-900 overflow-hidden flex items-center justify-center">
                <?php if ($item['tipe'] === 'image' || $item['tipe'] === 'animation'): ?>
                  <img src="<?= e($url) ?>" alt="<?= e($item['judul']) ?>" class="w-full h-full object-contain" />
                <?php elseif ($item['tipe'] === 'audio'): ?>
                  <div class="text-center text-indigo-200 p-4 w-full">
                    <div class="text-4xl mb-2">&#9835;</div>
                    <audio controls preload="none" class="w-full h-9"><source src="<?= e($url) ?>" type="<?= e($item['mime_type'] ?: 'audio/mpeg') ?>" /></audio>
                  </div>
                <?php else: ?>
                  <video controls preload="metadata" class="w-full h-full object-contain"><source src="<?= e($url) ?>" type="<?= e($item['mime_type'] ?: 'video/mp4') ?>" /></video>
                <?php endif; ?>
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/90 text-slate-800 shadow-sm"><?= e(tipeLabel($item['tipe'])) ?></span>
              </div>
              <div class="p-4 flex-1 flex flex-col">
                <h3 class="font-semibold text-slate-900 line-clamp-1"><?= e($item['judul']) ?></h3>
                <p class="text-xs text-slate-500 mt-1 line-clamp-2 flex-1"><?= e($item['deskripsi'] ?: 'Tidak ada deskripsi.') ?></p>
                <p class="text-[11px] text-slate-400 mt-3"><?= e(formatUkuran($item['ukuran'])) ?> &middot; <?= e($item['created_at']) ?></p>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-slate-100">
                  <a href="detail.php?id=<?= (int)$item['id'] ?>" class="flex-1 text-center text-xs font-semibold text-brand-700 bg-brand-50 hover:bg-brand-100 rounded-lg py-2">Detail</a>
                  <a href="edit.php?id=<?= (int)$item['id'] ?>" class="flex-1 text-center text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg py-2">Edit</a>
                  <a href="hapus.php?id=<?= (int)$item['id'] ?>" onclick="return confirm('Hapus karya ini secara permanen?')" class="flex-1 text-center text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg py-2">Hapus</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="bg-white border-t border-slate-200 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-slate-500">
      <p>Multimedia &middot; Tugas Akhir Sistem Multimedia</p>
      <p>Novacida Haqs &middot; 51423115 &middot; 4IA02</p>
    </div>
  </footer>
</body>
</html>
