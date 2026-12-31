# MANUAL BOOK
## MULTIMEDIA — SISTEM MANAJEMEN KARYA MULTIMEDIA

**Praktikum Sistem Multimedia**  
Universitas Gunadarma

| Keterangan | Isi |
| --- | --- |
| Nama | Novacida Haqs |
| NPM | 51423115 |
| Kelas | 4IA02 |
| Mata Praktikum | Sistem Multimedia |
| Tugas | Tugas Akhir — Aplikasi Web CRUD Multimedia |
| Tahun | 2026 |

---

## BAB 1 — PENDAHULUAN

### 1.1 Latar Belakang

Perkembangan teknologi informasi dan komunikasi mendorong kebutuhan akan pengelolaan konten digital yang terstruktur, terutama konten multimedia yang terdiri atas teks, gambar, audio, video, dan animasi. Pada praktikum Sistem Multimedia, mahasiswa diharapkan mampu memahami elemen-elemen multimedia sekaligus mengimplementasikannya ke dalam sebuah aplikasi web dinamis.

Tugas akhir ini meminta pembuatan sebuah website yang dapat menyimpan berbagai jenis karya multimedia (animasi, video, audio, dan gambar) dengan operasi **CRUD (Create, Read, Update, Delete)**, dilengkapi manual book, serta dikumpulkan melalui tautan folder Google Drive (di iflab saat hari ujian dan di drive perwakilan kelompok).

Untuk memenuhi kebutuhan tersebut, dibangunlah aplikasi **Multimedia**, sebuah sistem web manajemen karya multimedia berbasis **PHP + MySQL** yang dijalankan menggunakan **XAMPP**. Aplikasi ini menyimpan data media ke database MySQL (`db_multimedia`) dan menyimpan file fisik ke folder `uploads/`, sehingga memenuhi kebutuhan CRUD sekaligus pengelolaan file multimedia.

### 1.2 Tujuan

1. Membangun aplikasi web yang mampu menyimpan, menampilkan, mengubah, dan menghapus data karya multimedia.
2. Mendukung penyimpanan file fisik untuk empat kategori: **Gambar**, **Audio**, **Video**, dan **Animasi**.
3. Menyediakan antarmuka yang bersih, responsif, dan mudah digunakan.
4. Menyusun manual book sebagai panduan instalasi, penggunaan, dan pengumpulan tugas.
5. Menyediakan struktur proyek yang siap dijalankan di XAMPP dan diunggah ke GitHub.

### 1.3 Ruang Lingkup

- Aplikasi berjalan pada server lokal XAMPP (`http://localhost/multimedia/`).
- Database menggunakan **MySQL/MariaDB** bawaan XAMPP dengan nama `db_multimedia`.
- File media disimpan pada direktori `uploads/`; contoh bawaan tersimpan di `public/samples/`.
- Fitur utama: CRUD, filter kategori, pencarian, preview media, unduh file, dan penghapusan file fisik saat data dihapus atau file diganti.

---

## BAB 2 — LANDASAN TEORI

### 2.1 Sistem Multimedia

Sistem multimedia adalah gabungan elemen teks, gambar, audio, video, dan animasi yang diintegrasikan untuk menyampaikan informasi secara interaktif. Pada aplikasi ini, elemen-elemen tersebut dikelola sebagai satu entitas data (`media`) yang memiliki kategori, deskripsi, dan file fisik.

Kategori yang didukung aplikasi Multimedia:

| Kategori | Format yang Didukung | Cara Tampil |
| --- | --- | --- |
| Gambar (`image`) | JPG, JPEG, PNG, GIF, WEBP, SVG | `<img>` |
| Audio (`audio`) | MP3, WAV, OGG, M4A, WEBM | `<audio controls>` |
| Video (`video`) | MP4, WEBM, OGG, MOV | `<video controls>` |
| Animasi (`animation`) | GIF, WEBP, SVG animasi, MP4, WEBM | `<img>` / `<video>` |

### 2.2 Website dan CRUD

Website dinamis adalah aplikasi web yang kontennya dihasilkan dari database. Operasi dasar pengelolaan data disebut **CRUD**:

| Operasi | File / Aksi | Keterangan |
| --- | --- | --- |
| **Create** | `tambah.php` (GET/POST) | Form unggah + simpan data ke MySQL dan file ke `uploads/` |
| **Read** | `index.php`, `detail.php` | Daftar galeri, filter, pencarian, dan detail |
| **Update** | `edit.php` (GET/POST) | Ubah metadata dan/atau ganti file |
| **Delete** | `hapus.php?id=...` | Hapus record database dan file fisik terkait |

### 2.3 PHP

**PHP (Hypertext Preprocessor)** adalah bahasa pemrograman server-side yang mengeksekusi kode di server dan mengirimkan hasilnya ke browser. PHP cocok untuk aplikasi web dinamis dan terintegrasi baik dengan MySQL.

### 2.4 MySQL/MariaDB (XAMPP)

**MySQL/MariaDB** adalah sistem manajemen database relasional (RDBMS) yang menyimpan data dalam tabel. Pada XAMPP, MySQL/MariaDB dapat dikelola melalui **phpMyAdmin**. Aplikasi ini menggunakan database `db_multimedia` dengan tabel `media`.

### 2.5 XAMPP

**XAMPP** adalah paket lingkungan pengembangan lokal yang berisi Apache, MySQL/MariaDB, PHP, dan phpMyAdmin. Dengan XAMPP, aplikasi PHP + MySQL dapat dijalankan secara lokal tanpa hosting internet.

### 2.6 Tailwind CSS

**Tailwind CSS** digunakan melalui CDN untuk menghasilkan tampilan modern dan responsif tanpa proses build.

### 2.7 GitHub

GitHub digunakan sebagai sistem kontrol versi dan tempat menyimpan source code proyek. Proyek ini dilengkapi `.gitignore` agar file unggahan pengguna tidak ikut terunggah ke repository.

---

## BAB 3 — ANALISA, PERANCANGAN, DAN IMPLEMENTASI

### 3.1 Struktur Direktori Proyek

```text
multimedia/
├── index.php                 # Galeri (Read) + filter + pencarian
├── tambah.php                # Tambah media (Create)
├── edit.php                  # Edit media (Update)
├── detail.php                # Detail media (Read)
├── hapus.php                 # Hapus media (Delete)
├── koneksi.php               # Koneksi PDO ke MySQL
├── database.sql              # SQL: buat DB + tabel + data contoh
├── .gitignore
├── README.md
├── assets/
│   └── style.css
├── public/
│   └── samples/              # 5 karya contoh (gambar, audio, video, animasi)
├── uploads/                  # File hasil unggahan pengguna (.gitkeep)
└── docs/
    ├── MANUAL_BOOK.md
    ├── Multimedia_ManualBook_NovacidaHaqs_51423115.pdf
    └── screenshots/
```

### 3.2 Perancangan Database

Database: `db_multimedia`  
Tabel: `media`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | INT(11) AUTO_INCREMENT PRIMARY KEY | Identitas unik |
| `judul` | VARCHAR(255) NOT NULL | Judul karya |
| `deskripsi` | TEXT | Deskripsi singkat |
| `tipe` | ENUM('image','audio','video','animation') | Kategori multimedia |
| `nama_file` | VARCHAR(255) NOT NULL | Nama file di server |
| `nama_asli` | VARCHAR(255) | Nama file asal saat diunggah |
| `mime_type` | VARCHAR(100) | Jenis MIME file |
| `ukuran` | INT(11) | Ukuran dalam byte |
| `created_at` | DATETIME | Waktu dibuat |
| `updated_at` | DATETIME | Waktu terakhir diubah |

Tabel dibuat melalui `database.sql`. Script juga mengisi **5 data contoh** agar galeri langsung dapat diuji.

### 3.3 Implementasi CRUD (PHP + MySQL)

- **Create (`tambah.php`)**: Form mengirim data dengan `multipart/form-data`. PHP memvalidasi judul, kategori, ekstensi, dan ukuran (maks. 50 MB), menyimpan file ke `uploads/` dengan nama acak, lalu menjalankan `INSERT` ke tabel `media`.
- **Read (`index.php`)**: Menjalankan `SELECT` dengan filter opsional `tipe` dan pencarian `q` (`LIKE` pada judul/deskripsi). Statistik dihitung dengan `COUNT(*) GROUP BY tipe`.
- **Read Detail (`detail.php`)**: Menjalankan `SELECT ... WHERE id = ?` dan menampilkan preview sesuai kategori (img/audio/video), metadata, serta tombol Edit/Hapus/Unduh.
- **Update (`edit.php`)**: Mengambil data lama, memproses perubahan. Jika ada file baru, file lama di folder `uploads/` dihapus (`unlink`) lalu file baru disimpan; setelah itu `UPDATE` dijalankan.
- **Delete (`hapus.php`)**: Mengambil data berdasarkan `id`, menghapus file fisik di `uploads/` (kecuali file `samples/`), lalu menjalankan `DELETE` dari database.

### 3.4 Validasi dan Keamanan

- Judul wajib diisi; kategori dibatasi pada 4 nilai enum.
- Validasi ekstensi file disesuaikan kategori.
- Batas ukuran file: **50 MB**.
- Nama file diacak (`tanggal + random + ekstensi`) untuk mencegah bentrok/penimpaan.
- Output HTML di-escape dengan fungsi `e()` (`htmlspecialchars`) untuk mencegah XSS.
- Query database menggunakan **PDO prepared statement**.

### 3.5 Tampilan Antarmuka

![Tampilan Galeri Utama](screenshots/01-galeri.png)
*Gambar 3.1 — Halaman galeri menampilkan statistik, filter kategori, pencarian, dan kartu karya multimedia.*

![Form Tambah Media](screenshots/02-form-tambah.png)
*Gambar 3.2 — Form penambahan karya dengan pilihan kategori dan area unggah file.*

![Halaman Detail Media](screenshots/03-detail.png)
*Gambar 3.3 — Halaman detail dengan pemutar media, metadata, dan aksi Edit/Hapus/Unduh.*

---

## BAB 4 — PANDUAN INSTALASI DAN PENGGUNAAN (XAMPP)

### 4.1 Persyaratan Sistem

- **XAMPP** (Apache + MySQL/MariaDB + PHP). Direkomendasikan XAMPP dengan PHP 8.x.
- Browser modern (Chrome, Edge, Firefox).

### 4.2 Instalasi

1. Nyalakan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Salin folder proyek `multimedia` ke:

   ```text
   C:\xampp\htdocs\multimedia
   ```

3. Buka phpMyAdmin di browser:

   ```text
   http://localhost/phpmyadmin
   ```

4. Import database:
   - Klik tab **Import** (atau buat database lalu import).
   - Pilih file `database.sql` dari folder proyek.
   - Klik **Go/Kirim**. Database `db_multimedia` dan tabel `media` akan dibuat otomatis beserta 5 data contoh.

5. Buka aplikasi:

   ```text
   http://localhost/multimedia/
   ```

> Catatan: Konfigurasi koneksi ada di `koneksi.php` (default XAMPP: host `localhost`, user `root`, password kosong, database `db_multimedia`).

### 4.3 Menambah Karya (Create)

1. Klik tombol **+ Tambah Media**.
2. Isi **Judul Karya** (wajib).
3. Pilih **Kategori Multimedia**: Gambar / Audio / Video / Animasi.
4. Isi **Deskripsi** (opsional).
5. Pilih file sesuai kategori (maks. 50 MB).
6. Klik **Simpan Media**. Data tersimpan ke MySQL dan file tersimpan ke folder `uploads/`.

### 4.4 Melihat dan Mencari Karya (Read)

- Halaman utama menampilkan seluruh karya dalam kartu galeri.
- Klik tab kategori atau kartu statistik untuk memfilter.
- Gunakan kolom **Cari** untuk mencari judul/deskripsi.
- Klik **Detail** untuk melihat preview penuh, metadata, dan tombol unduh.

### 4.5 Mengubah Karya (Update)

1. Klik **Edit** pada kartu atau halaman detail.
2. Ubah judul/kategori/deskripsi.
3. (Opsional) Pilih file baru untuk mengganti file lama.
4. Klik **Simpan Perubahan**. File lama di `uploads/` akan dihapus otomatis jika diganti.

### 4.6 Menghapus Karya (Delete)

1. Klik **Hapus**.
2. Konfirmasi dialog.
3. Record di MySQL dan file fisik di `uploads/` akan dihapus permanen.

### 4.7 Daftar Halaman

| File | Fungsi |
| --- | --- |
| `index.php` | Galeri, filter `?tipe=`, pencarian `?q=`, statistik |
| `tambah.php` | Form + proses tambah media |
| `detail.php?id=` | Detail/preview media |
| `edit.php?id=` | Form + proses edit media |
| `hapus.php?id=` | Hapus media + file |
| `koneksi.php` | Koneksi database MySQL (PDO) |
| `database.sql` | Script SQL database & tabel |

---

## BAB 5 — PANDUAN UNGGAH KE GITHUB & PENGUMPULAN TUGAS

### 5.1 Mengunggah Proyek ke GitHub

1. Buat repository baru di GitHub (mis. `multimedia`).
2. Di folder proyek, jalankan:

   ```bash
   git init
   git add .
   git commit -m "Initial commit: Multimedia CRUD"
   git branch -M main
   git remote add origin https://github.com/<username>/multimedia.git
   git push -u origin main
   ```

3. Pastikan file unggahan pengguna di `uploads/` tidak ikut terunggah (sudah diatur `.gitignore`).

### 5.2 Menyiapkan Folder Google Drive

Isi folder Drive individu dengan:

1. **Project web** `multimedia/` (source code; boleh zip).
2. **Manual book** (`Multimedia_ManualBook_NovacidaHaqs_51423115.pdf`).
3. (Opsional) Screenshot aplikasi.

Bagikan tautan folder Drive dengan akses **"Anyone with the link"**.

### 5.3 Tata Cara Pengumpulan (Dua Kali)

Sesuai instruksi tugas akhir, tautan folder Drive dikumpulkan **dua kali**:

1. **Di web iflab** — dikumpulkan pada hari ujian.
2. **Di drive perwakilan kelompok** — folder Drive yang dibuat oleh perwakilan kelompok.

---

## LAMPIRAN — DAFTAR FILE PENDUKUNG

| File | Keterangan |
| --- | --- |
| `database.sql` | Script database MySQL (db_multimedia + tabel media + seed) |
| `public/samples/poster-sample.svg` | Contoh gambar poster digital |
| `public/samples/landscape-sample.svg` | Contoh gambar lanskap |
| `public/samples/bouncing-ball.svg` | Contoh animasi SVG |
| `public/samples/sample-audio.wav` | Contoh audio nada demo |
| `public/samples/sample-video.mp4` | Contoh video demo |
| `docs/Multimedia_ManualBook_NovacidaHaqs_51423115.pdf` | Manual book PDF |
| `docs/screenshots/01-galeri.png` | Screenshot halaman galeri |
| `docs/screenshots/02-form-tambah.png` | Screenshot form tambah |
| `docs/screenshots/03-detail.png` | Screenshot detail media |
