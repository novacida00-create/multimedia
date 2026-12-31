<?php
require_once __DIR__ . '/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM media WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();
if (!$item) { http_response_code(404); die('Data tidak ditemukan. <a href="index.php">Kembali</a>'); }

$errors = [];
$judul = $item['judul'];
$deskripsi = $item['deskripsi'];
$tipe = $item['tipe'];

$allowedExt = [
    'image' => ['jpg','jpeg','png','gif','webp','svg'],
    'audio' => ['mp3','wav','ogg','m4a','webm'],
    'video' => ['mp4','webm','ogg','mov'],
    'animation' => ['gif','webp','svg','mp4','webm'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tipe = $_POST['tipe'] ?? '';

    if ($judul === '') $errors[] = 'Judul wajib diisi.';
    if (!isset($allowedExt[$tipe])) $errors[] = 'Tipe media tidak valid.';

    $file = $_FILES['file'] ?? null;
    $replaceFile = $file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if ($replaceFile) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Gagal mengunggah file (kode error: ' . (int)$file['error'] . ').';
        } else {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $max = 50 * 1024 * 1024;
            if ($file['size'] > $max) $errors[] = 'Ukuran file maksimal 50 MB.';
            if (!in_array($ext, $allowedExt[$tipe] ?? [], true)) {
                $errors[] = 'Ekstensi file tidak sesuai kategori ' . tipeLabel($tipe) . '.';
            }
        }
    }

    if (!$errors) {
        $namaFile = $item['nama_file'];
        $namaAsli = $item['nama_asli'];
        $mimeType = $item['mime_type'];
        $ukuran = (int)$item['ukuran'];

        if ($replaceFile) {
            $uploadDir = __DIR__ . '/uploads';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $newName = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest = $uploadDir . '/' . $newName;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                $errors[] = 'Gagal menyimpan file ke folder uploads.';
            } else {
                // hapus file lama jika bukan sample
                if (!isSample($item['nama_file'])) {
                    $old = __DIR__ . '/uploads/' . $item['nama_file'];
                    if (is_file($old)) @unlink($old);
                }
                $namaFile = $newName;
                $namaAsli = $file['name'];
                $mimeType = mime_content_type($dest) ?: $file['type'];
                $ukuran = (int)$file['size'];
            }
        }

        if (!$errors) {
            $stmt = $pdo->prepare("UPDATE media SET judul=:judul, deskripsi=:deskripsi, tipe=:tipe, nama_file=:nama_file, nama_asli=:nama_asli, mime_type=:mime_type, ukuran=:ukuran, updated_at=NOW() WHERE id=:id");
            $stmt->execute([
                ':judul' => $judul,
                ':deskripsi' => $deskripsi,
                ':tipe' => $tipe,
                ':nama_file' => $namaFile,
                ':nama_asli' => $namaAsli,
                ':mime_type' => $mimeType,
                ':ukuran' => $ukuran,
                ':id' => $id,
            ]);
            header('Location: detail.php?id=' . $id . '&success=updated');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Media | Multimedia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{colors:{brand:{50:'#eef2ff',100:'#e0e7ff',500:'#6366f1',600:'#4f46e5',700:'#4338ca'}}}}}</script>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
  <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      <a href="index.php" class="flex items-center gap-3"><span class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">M</span><div><span class="font-bold text-lg tracking-tight text-slate-900">Multimedia</span><span class="block text-[11px] text-slate-500 -mt-0.5">Sistem Manajemen Karya</span></div></a>
      <nav class="flex items-center gap-2 sm:gap-4"><a href="index.php" class="text-sm font-medium px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100">Galeri</a></nav>
    </div>
  </header>
  <main class="flex-1">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
      <a href="index.php" class="text-sm text-brand-600 hover:text-brand-800 font-medium">&larr; Kembali ke Galeri</a>
      <h1 class="text-2xl font-bold text-slate-900 mt-2">Edit Karya Multimedia</h1>
      <p class="text-sm text-slate-500 mt-1">Perbarui informasi atau ganti file media yang tersimpan.</p>

      <?php if ($errors): ?>
        <div class="mt-6 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
          <p class="font-semibold mb-1">Terdapat kesalahan:</p>
          <ul class="list-disc list-inside space-y-0.5"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Karya <span class="text-rose-500">*</span></label>
          <input type="text" name="judul" required value="<?= e($judul) ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500" />
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori Multimedia <span class="text-rose-500">*</span></label>
          <select name="tipe" id="tipe" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
            <?php foreach (['image'=>'Gambar','audio'=>'Audio','video'=>'Video','animation'=>'Animasi'] as $k=>$v): ?>
              <option value="<?= $k ?>" <?= $tipe===$k?'selected':'' ?>><?= $v ?></option>
            <?php endforeach; ?>
          </select>
          <p id="typeHint" class="text-xs text-slate-500 mt-1.5"></p>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
          <textarea name="deskripsi" rows="4" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"><?= e($deskripsi) ?></textarea>
        </div>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 flex items-center gap-4">
          <div class="w-24 h-20 rounded-lg bg-slate-900 overflow-hidden flex items-center justify-center shrink-0">
            <?php if ($item['tipe'] === 'image' || $item['tipe'] === 'animation'): ?>
              <img src="<?= e(fileUrl($item)) ?>" alt="<?= e($item['judul']) ?>" class="w-full h-full object-contain" />
            <?php else: ?>
              <span class="text-2xl text-indigo-300"><?= $item['tipe'] === 'audio' ? '♪' : '▶' ?></span>
            <?php endif; ?>
          </div>
          <div class="min-w-0">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">File Saat Ini</p>
            <p class="text-sm font-medium text-slate-800 truncate"><?= e($item['nama_asli'] ?: $item['nama_file']) ?></p>
            <a href="<?= e(fileUrl($item)) ?>" target="_blank" class="text-xs text-brand-600 hover:underline">Buka file &rarr;</a>
          </div>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ganti File Media (kosongkan jika tidak diganti)</label>
          <label for="file" class="flex flex-col items-center justify-center border-2 border-dashed border-slate-300 hover:border-brand-400 bg-slate-50 hover:bg-brand-50/40 rounded-xl px-6 py-8 cursor-pointer transition">
            <svg class="w-8 h-8 text-brand-500 mb-2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            <span class="text-sm font-medium text-slate-700" id="fileLabel">Klik untuk memilih file baru</span>
            <span class="text-xs text-slate-500 mt-1">Maksimal 50 MB</span>
            <input type="file" id="file" name="file" class="hidden" />
          </label>
        </div>
        <div class="flex items-center justify-end gap-3 pt-2">
          <a href="detail.php?id=<?= $id ?>" class="text-sm font-medium text-slate-600 hover:text-slate-900 px-4 py-2.5 rounded-lg">Batal</a>
          <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-6 py-2.5 rounded-lg shadow-sm transition">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </main>
  <footer class="bg-white border-t border-slate-200 mt-12"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-slate-500"><p>Multimedia &middot; Tugas Akhir Sistem Multimedia</p><p>Novacida Haqs &middot; 51423115 &middot; 4IA02</p></div></footer>
  <script>
    const hints={image:'Format yang didukung: JPG, PNG, GIF, WEBP, SVG',audio:'Format yang didukung: MP3, WAV, OGG, M4A, WEBM',video:'Format yang didukung: MP4, WEBM, OGG, MOV',animation:'Format yang didukung: GIF, WEBP, SVG animasi, MP4, WEBM'};
    const accepts={image:'.jpg,.jpeg,.png,.gif,.webp,.svg',audio:'.mp3,.wav,.ogg,.m4a,.webm',video:'.mp4,.webm,.ogg,.mov',animation:'.gif,.webp,.svg,.mp4,.webm'};
    const typeSel=document.getElementById('tipe'); const hint=document.getElementById('typeHint'); const fileInput=document.getElementById('file'); const fileLabel=document.getElementById('fileLabel');
    function syncType(){ hint.textContent=hints[typeSel.value]||''; fileInput.accept=accepts[typeSel.value]||''; }
    typeSel.addEventListener('change',syncType); syncType();
    fileInput.addEventListener('change',()=>{ fileLabel.textContent=fileInput.files[0]?fileInput.files[0].name:'Klik untuk memilih file baru'; });
  </script>
</body>
</html>
