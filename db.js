const { DatabaseSync } = require('node:sqlite');
const path = require('path');
const fs = require('fs');

const dataDir = path.join(__dirname, 'data');
if (!fs.existsSync(dataDir)) fs.mkdirSync(dataDir, { recursive: true });

const db = new DatabaseSync(path.join(dataDir, 'media.db'));
db.exec('PRAGMA journal_mode = WAL;');

db.exec(`
  CREATE TABLE IF NOT EXISTS media (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT DEFAULT '',
    type TEXT NOT NULL CHECK(type IN ('image','audio','video','animation')),
    filename TEXT NOT NULL,
    original_name TEXT DEFAULT '',
    mimetype TEXT DEFAULT '',
    size INTEGER DEFAULT 0,
    created_at TEXT DEFAULT (datetime('now','localtime')),
    updated_at TEXT DEFAULT (datetime('now','localtime'))
  )
`);

function now() {
  const d = new Date();
  const pad = (n) => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
}

const Media = {
  all(filter = {}) {
    let sql = 'SELECT * FROM media';
    const params = [];
    const where = [];
    if (filter.type) {
      where.push('type = ?');
      params.push(filter.type);
    }
    if (filter.q) {
      where.push('(title LIKE ? OR description LIKE ?)');
      params.push(`%${filter.q}%`, `%${filter.q}%`);
    }
    if (where.length) sql += ' WHERE ' + where.join(' AND ');
    sql += ' ORDER BY datetime(created_at) DESC, id DESC';
    return db.prepare(sql).all(...params);
  },

  find(id) {
    return db.prepare('SELECT * FROM media WHERE id = ?').get(id);
  },

  create(data) {
    const stmt = db.prepare(`
      INSERT INTO media (title, description, type, filename, original_name, mimetype, size, created_at, updated_at)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    `);
    const ts = now();
    const info = stmt.run(
      data.title,
      data.description || '',
      data.type,
      data.filename,
      data.original_name || '',
      data.mimetype || '',
      data.size || 0,
      ts,
      ts
    );
    return this.find(Number(info.lastInsertRowid));
  },

  update(id, data) {
    const existing = this.find(id);
    if (!existing) return null;
    const stmt = db.prepare(`
      UPDATE media
      SET title = ?, description = ?, type = ?, filename = ?, original_name = ?, mimetype = ?, size = ?, updated_at = ?
      WHERE id = ?
    `);
    stmt.run(
      data.title ?? existing.title,
      data.description ?? existing.description,
      data.type ?? existing.type,
      data.filename ?? existing.filename,
      data.original_name ?? existing.original_name,
      data.mimetype ?? existing.mimetype,
      data.size ?? existing.size,
      now(),
      id
    );
    return this.find(id);
  },

  remove(id) {
    const existing = this.find(id);
    if (!existing) return null;
    db.prepare('DELETE FROM media WHERE id = ?').run(id);
    return existing;
  },

  stats() {
    const total = db.prepare('SELECT COUNT(*) as c FROM media').get().c;
    const byType = db.prepare('SELECT type, COUNT(*) as c FROM media GROUP BY type').all();
    const map = { image: 0, audio: 0, video: 0, animation: 0 };
    for (const row of byType) map[row.type] = row.c;
    return { total, ...map };
  }
};

function seed() {
  const count = db.prepare('SELECT COUNT(*) as c FROM media').get().c;
  if (count > 0) return;

  const samples = [
    {
      title: 'Poster Digital Gunadarma',
      description: 'Contoh media gambar berupa poster digital. Mendemonstrasikan penyimpanan dan preview gambar pada sistem.',
      type: 'image',
      filename: 'samples/poster-sample.svg',
      original_name: 'poster-sample.svg',
      mimetype: 'image/svg+xml',
      size: 8421
    },
    {
      title: 'Ilustrasi Lanskap Senja',
      description: 'Contoh media gambar lanskap dengan nuansa senja untuk menunjukkan tampilan galeri gambar.',
      type: 'image',
      filename: 'samples/landscape-sample.svg',
      original_name: 'landscape-sample.svg',
      mimetype: 'image/svg+xml',
      size: 6132
    },
    {
      title: 'Animasi Bola Memantul',
      description: 'Contoh media animasi SVG yang menampilkan bola memantul. Menunjukkan bahwa sistem dapat menyimpan dan menampilkan animasi.',
      type: 'animation',
      filename: 'samples/bouncing-ball.svg',
      original_name: 'bouncing-ball.svg',
      mimetype: 'image/svg+xml',
      size: 2480
    },
    {
      title: 'Audio Nada Demo',
      description: 'Contoh media audio (WAV) berupa nada sederhana untuk demonstrasi fitur pemutar audio.',
      type: 'audio',
      filename: 'samples/sample-audio.wav',
      original_name: 'sample-audio.wav',
      mimetype: 'audio/wav',
      size: 88244
    },
    {
      title: 'Video Demo Multimedia',
      description: 'Contoh media video pendek sebagai demonstrasi fitur pemutar video pada galeri multimedia.',
      type: 'video',
      filename: 'samples/sample-video.mp4',
      original_name: 'sample-video.mp4',
      mimetype: 'video/mp4',
      size: 131072
    }
  ];

  const insert = db.prepare(`
    INSERT INTO media (title, description, type, filename, original_name, mimetype, size, created_at, updated_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
  `);
  const ts = now();
  for (const s of samples) {
    insert.run(s.title, s.description, s.type, s.filename, s.original_name, s.mimetype, s.size, ts, ts);
  }
}

seed();

module.exports = { db, Media };
