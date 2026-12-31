const express = require('express');
const path = require('path');
const fs = require('fs');
const multer = require('multer');
const { Media } = require('./db');

const app = express();
const PORT = process.env.PORT || 3000;

app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use('/public', express.static(path.join(__dirname, 'public')));

const uploadDir = path.join(__dirname, 'public', 'uploads');
if (!fs.existsSync(uploadDir)) fs.mkdirSync(uploadDir, { recursive: true });

const storage = multer.diskStorage({
  destination: (_req, _file, cb) => cb(null, uploadDir),
  filename: (_req, file, cb) => {
    const ext = path.extname(file.originalname || '').toLowerCase();
    const safe = Date.now() + '-' + Math.random().toString(36).slice(2, 8) + ext;
    cb(null, safe);
  }
});

const ALLOWED = {
  image: ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'],
  audio: ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/x-wav', 'audio/webm'],
  video: ['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime'],
  animation: ['image/gif', 'video/mp4', 'video/webm', 'image/webp', 'image/svg+xml']
};

function allowedMimes(type) {
  return ALLOWED[type] || [];
}

const upload = multer({
  storage,
  limits: { fileSize: 50 * 1024 * 1024 }, // 50MB
  fileFilter: (req, file, cb) => {
    const type = req.body.type;
    const allowed = allowedMimes(type);
    if (!type || allowed.length === 0) return cb(null, true);
    if (allowed.includes(file.mimetype)) return cb(null, true);
    // allow if extension matches common cases (some browsers report odd mimes)
    const ext = path.extname(file.originalname || '').toLowerCase();
    const extOk = {
      image: ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg'],
      audio: ['.mp3', '.wav', '.ogg', '.m4a', '.webm'],
      video: ['.mp4', '.webm', '.ogg', '.mov'],
      animation: ['.gif', '.mp4', '.webm', '.webp', '.svg']
    };
    if ((extOk[type] || []).includes(ext)) return cb(null, true);
    cb(new Error(`Tipe file tidak sesuai untuk kategori ${type}.`));
  }
});

function fileUrl(item) {
  if (!item || !item.filename) return '';
  if (item.filename.startsWith('samples/')) return '/public/' + item.filename;
  return '/public/uploads/' + item.filename;
}

function deleteUploadedFile(filename) {
  if (!filename || filename.startsWith('samples/')) return;
  const full = path.join(uploadDir, filename);
  if (fs.existsSync(full)) {
    try { fs.unlinkSync(full); } catch (_) { /* ignore */ }
  }
}

function formatSize(bytes) {
  if (!bytes || bytes <= 0) return '-';
  const units = ['B', 'KB', 'MB', 'GB'];
  let i = 0;
  let n = bytes;
  while (n >= 1024 && i < units.length - 1) { n /= 1024; i++; }
  return `${n.toFixed(i === 0 ? 0 : 1)} ${units[i]}`;
}

const TYPE_LABELS = {
  image: 'Gambar',
  audio: 'Audio',
  video: 'Video',
  animation: 'Animasi'
};

app.locals.TYPE_LABELS = TYPE_LABELS;
app.locals.fileUrl = fileUrl;
app.locals.formatSize = formatSize;

// Home / list (Read)
app.get('/', (req, res) => {
  const { type = '', q = '' } = req.query;
  const items = Media.all({ type: type || undefined, q: q || undefined });
  const stats = Media.stats();
  res.render('index', {
    title: 'Nova Media Library',
    items,
    stats,
    activeType: type,
    q,
    page: 'home'
  });
});

// Create form
app.get('/media/new', (req, res) => {
  res.render('form', {
    title: 'Tambah Media Baru',
    item: null,
    errors: [],
    formData: {},
    page: 'form'
  });
});

// Create action
app.post('/media', (req, res) => {
  upload.single('file')(req, res, (err) => {
    const body = req.body || {};
    const errors = [];
    if (err) errors.push(err.message);
    if (!body.title || !body.title.trim()) errors.push('Judul wajib diisi.');
    if (!body.type || !['image', 'audio', 'video', 'animation'].includes(body.type)) errors.push('Tipe media tidak valid.');
    if (!req.file) errors.push('File media wajib diunggah.');

    if (errors.length > 0) {
      if (req.file) deleteUploadedFile(req.file.filename);
      return res.status(400).render('form', {
        title: 'Tambah Media Baru',
        item: null,
        errors,
        formData: body,
        page: 'form'
      });
    }

    const created = Media.create({
      title: body.title.trim(),
      description: (body.description || '').trim(),
      type: body.type,
      filename: req.file.filename,
      original_name: req.file.originalname,
      mimetype: req.file.mimetype,
      size: req.file.size
    });

    res.redirect('/media/' + created.id + '?created=1');
  });
});

// Detail (Read)
app.get('/media/:id', (req, res) => {
  const item = Media.find(Number(req.params.id));
  if (!item) return res.status(404).render('404', { title: 'Tidak Ditemukan', page: '404' });
  res.render('detail', {
    title: item.title,
    item,
    created: req.query.created === '1',
    updated: req.query.updated === '1',
    page: 'detail'
  });
});

// Edit form
app.get('/media/:id/edit', (req, res) => {
  const item = Media.find(Number(req.params.id));
  if (!item) return res.status(404).render('404', { title: 'Tidak Ditemukan', page: '404' });
  res.render('form', {
    title: 'Edit Media',
    item,
    errors: [],
    formData: item,
    page: 'form'
  });
});

// Update action
app.post('/media/:id', (req, res) => {
  const id = Number(req.params.id);
  const existing = Media.find(id);
  if (!existing) return res.status(404).render('404', { title: 'Tidak Ditemukan', page: '404' });

  upload.single('file')(req, res, (err) => {
    const body = req.body || {};
    const errors = [];
    if (err) errors.push(err.message);
    if (!body.title || !body.title.trim()) errors.push('Judul wajib diisi.');
    if (!body.type || !['image', 'audio', 'video', 'animation'].includes(body.type)) errors.push('Tipe media tidak valid.');

    if (errors.length > 0) {
      if (req.file) deleteUploadedFile(req.file.filename);
      return res.status(400).render('form', {
        title: 'Edit Media',
        item: existing,
        errors,
        formData: { ...existing, ...body },
        page: 'form'
      });
    }

    let filename = existing.filename;
    let original_name = existing.original_name;
    let mimetype = existing.mimetype;
    let size = existing.size;

    if (req.file) {
      deleteUploadedFile(existing.filename);
      filename = req.file.filename;
      original_name = req.file.originalname;
      mimetype = req.file.mimetype;
      size = req.file.size;
    }

    Media.update(id, {
      title: body.title.trim(),
      description: (body.description || '').trim(),
      type: body.type,
      filename,
      original_name,
      mimetype,
      size
    });

    res.redirect('/media/' + id + '?updated=1');
  });
});

// Delete action
app.post('/media/:id/delete', (req, res) => {
  const id = Number(req.params.id);
  const removed = Media.remove(id);
  if (removed) deleteUploadedFile(removed.filename);
  res.redirect('/?deleted=1');
});

// 404
app.use((req, res) => {
  res.status(404).render('404', { title: 'Halaman Tidak Ditemukan', page: '404' });
});

// Error handler
app.use((err, _req, res, _next) => {
  console.error(err);
  res.status(500).send('Terjadi kesalahan pada server: ' + err.message);
});

app.listen(PORT, () => {
  console.log(`Nova Media Library berjalan di http://localhost:${PORT}`);
});
