# Multimedia

Aplikasi web **CRUD Multimedia** untuk Tugas Akhir Praktikum Sistem Multimedia (Universitas Gunadarma).

Menyimpan dan mengelola karya **gambar, audio, video, dan animasi** dalam satu galeri web. Dibangun dengan **PHP + MySQL** sehingga bisa dijalankan langsung di **XAMPP**.

**Pembuat:** Novacida Haqs · 51423115 · 4IA02

## Fitur

- **Create** — Unggah file baru (JPG/PNG/GIF/WEBP/SVG, MP3/WAV/OGG/M4A, MP4/WEBM/MOV, GIF/SVG animasi), maks. 50 MB.
- **Read** — Galeri kartu dengan preview, halaman detail, pemutar audio/video, filter kategori, pencarian, dan statistik.
- **Update** — Ubah judul, kategori, deskripsi, dan/atau ganti file; file lama dihapus otomatis.
- **Delete** — Hapus record database sekaligus file fisiknya dengan konfirmasi.
- **Seed data** — 5 karya contoh otomatis (di-import lewat `database.sql`).
- **Manual Book** — [PDF](docs/Multimedia_ManualBook_NovacidaHaqs_51423115.pdf) dan [Markdown](docs/MANUAL_BOOK.md).

## Cara Menjalankan (XAMPP)

1. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Copy folder `multimedia` ke `C:\xampp\htdocs\` (hasil akhir: `C:\xampp\htdocs\multimedia`).
3. Buka phpMyAdmin: `http://localhost/phpmyadmin`.
4. Import file `database.sql` (akan membuat database `db_multimedia` + tabel `media` + 5 data contoh).
5. Buka aplikasi di browser:

```text
http://localhost/multimedia/
```

Konfigurasi database default ada di `koneksi.php`:

```php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_multimedia';
```

## Struktur

```text
index.php        Halaman galeri (Read) + filter + pencarian + statistik
tambah.php       Form & proses tambah media (Create)
detail.php       Detail/preview media (Read)
edit.php         Form & proses edit media (Update)
hapus.php        Proses hapus media + file (Delete)
koneksi.php      Koneksi PDO MySQL
database.sql     Script pembuatan database & tabel + data contoh
uploads/         File hasil unggahan pengguna
public/samples/  File contoh bawaan
assets/style.css Gaya tambahan
docs/            Manual book & screenshot
```

## Catatan Upload ke GitHub

```bash
git init
git add .
git commit -m "Initial commit: Multimedia CRUD"
git branch -M main
git remote add origin https://github.com/<username>/multimedia.git
git push -u origin main
```

Lihat **Manual Book** untuk panduan lengkap.