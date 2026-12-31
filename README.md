# Nova Media Library

Aplikasi web **CRUD Multimedia** untuk tugas akhir Praktikum Sistem Multimedia (Universitas Gunadarma).

Menyimpan dan mengelola karya **gambar, audio, video, dan animasi** dalam satu galeri web. Dibangun dengan **Node.js + Express + EJS + SQLite + Tailwind CSS**, mudah dijalankan tanpa XAMPP/Laragon/MySQL, dan siap diunggah ke GitHub.

**Pembuat:** Novacida Haqs · 51423115 · 4IA02

## Fitur

- **Create** — Unggah file baru (JPG/PNG/GIF/WEBP/SVG, MP3/WAV/OGG/M4A, MP4/WEBM/MOV, GIF/SVG animasi), maks. 50 MB.
- **Read** — Galeri kartu dengan preview, halaman detail, pemutar audio/video, filter kategori, pencarian, dan statistik.
- **Update** — Ubah judul, kategori, deskripsi, dan/atau ganti file; file lama dihapus otomatis.
- **Delete** — Hapus record database sekaligus file fisiknya dengan konfirmasi.
- **Seed data** — 5 karya contoh otomatis saat pertama kali dijalankan.
- **Manual Book** — Tersedia dalam format [PDF](docs/ManualBook_NovaMediaLibrary_NovacidaHaqs_51423115.pdf) dan [Markdown](docs/MANUAL_BOOK.md).

## Menjalankan

Butuh **Node.js 22+** (modul bawaan `node:sqlite`).

```bash
npm install
npm start
```

Buka `http://localhost:3000`. Mode auto-reload: `npm run dev`.

Untuk membuat ulang file contoh:

```bash
python tools/generate_samples.py
```

## Struktur

```text
server.js            Routing & logika CRUD + upload (Multer)
db.js                SQLite (node:sqlite), skema tabel, query, seed
views/               Template EJS (index, form, detail, 404)
public/css/          Gaya tambahan
public/samples/      Karya contoh
public/uploads/      File hasil unggahan (diabaikan Git)
data/media.db        Database SQLite (dibuat otomatis, diabaikan Git)
docs/                Manual book & screenshot
tools/               Generator sampel & builder PDF manual book
```

## Route Utama

| Method | Route | Fungsi |
| --- | --- | --- |
| GET | `/` | Galeri, filter `?type=`, cari `?q=` |
| GET | `/media/new` | Form tambah |
| POST | `/media` | Simpan media |
| GET | `/media/:id` | Detail |
| GET | `/media/:id/edit` | Form edit |
| POST | `/media/:id` | Simpan perubahan |
| POST | `/media/:id/delete` | Hapus media |

## Unggah ke GitHub

```bash
git init
git add .
git commit -m "Initial commit: Nova Media Library"
git branch -M main
git remote add origin https://github.com/<username>/nova-media-library.git
git push -u origin main
```

`.gitignore` memastikan `node_modules/`, `data/*.db`, dan `public/uploads/*` tidak ikut terunggah.

Lihat **Manual Book** untuk panduan lengkap instalasi, penggunaan, dan tata cara pengumpulan link Google Drive (iflab & drive perwakilan kelompok).
