# MANUAL BOOK
## NOVA MEDIA LIBRARY — SISTEM MANAJEMEN KARYA MULTIMEDIA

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

Untuk memenuhi kebutuhan tersebut, dibangunlah **Nova Media Library**, sebuah aplikasi web manajemen karya multimedia berbasis **Node.js + Express**, **EJS**, **SQLite**, dan **Tailwind CSS**. Aplikasi ini dipilih karena ringan, mudah dijalankan tanpa instalasi database server terpisah, terstruktur dengan baik, serta mudah dipublikasikan ke **GitHub**.

### 1.2 Tujuan

1. Membangun aplikasi web yang mampu menyimpan, menampilkan, mengubah, dan menghapus data karya multimedia.
2. Mendukung penyimpanan file fisik untuk empat kategori: **Gambar**, **Audio**, **Video**, dan **Animasi**.
3. Menyediakan antarmuka yang bersih, responsif, dan mudah digunakan.
4. Menyusun manual book sebagai panduan instalasi, penggunaan, dan pengumpulan tugas.
5. Menyediakan struktur proyek yang siap diunggah ke GitHub dan Google Drive.

### 1.3 Ruang Lingkup

- Aplikasi berjalan pada server lokal (`http://localhost:3000`) maupun server Node.js apa pun.
- Database menggunakan file SQLite lokal (`data/media.db`) sehingga tidak memerlukan MySQL/XAMPP/Laragon.
- File media disimpan pada direktori `public/uploads/`; contoh bawaan tersimpan di `public/samples/`.
- Fitur utama: CRUD, filter kategori, pencarian, preview media, unduh file, dan penghapusan file fisik saat data dihapus atau file diganti.

---

## BAB 2 — LANDASAN TEORI

### 2.1 Sistem Multimedia

Sistem multimedia adalah gabungan elemen teks, gambar, audio, video, dan animasi yang diintegrasikan untuk menyampaikan informasi secara interaktif. Pada aplikasi ini, elemen-elemen tersebut dikelola sebagai satu entitas data (`media`) yang memiliki kategori, deskripsi, dan file fisik.

Kategori yang didukung Nova Media Library:

| Kategori | Format yang Didukung | Cara Tampil |
| --- | --- | --- |
| Gambar (`image`) | JPG, JPEG, PNG, GIF, WEBP, SVG | `<img>` |
| Audio (`audio`) | MP3, WAV, OGG, M4A, WEBM | `<audio controls>` |
| Video (`video`) | MP4, WEBM, OGG, MOV | `<video controls>` |
| Animasi (`animation`) | GIF, WEBP, SVG animasi, MP4, WEBM | `<img>` atau `<video>` |

### 2.2 Website dan CRUD

Website dinamis adalah aplikasi web yang kontennya dihasilkan dari database. Operasi dasar pengelolaan data disebut **CRUD**:

| Operasi | HTTP Route | Keterangan |
| --- | --- | --- |
| **Create** | `GET /media/new`, `POST /media` | Form unggah + simpan data dan file |
| **Read** | `GET /`, `GET /media/:id` | Daftar galeri, filter, pencarian, dan detail |
| **Update** | `GET /media/:id/edit`, `POST /media/:id` | Ubah metadata dan/atau ganti file |
| **Delete** | `POST /media/:id/delete` | Hapus record dan file fisik terkait |

### 2.3 Node.js dan Express

**Node.js** adalah runtime JavaScript di sisi server. **Express** adalah framework web minimalis untuk Node.js yang menyediakan sistem routing, middleware, dan penanganan request/response. Express dipilih karena konfigurasi singkat dan mudah dipahami.

### 2.4 EJS dan Tailwind CSS

**EJS (Embedded JavaScript)** digunakan sebagai template engine untuk merender halaman HTML dinamis dari data database. **Tailwind CSS** digunakan melalui CDN untuk menghasilkan tampilan modern dan responsif tanpa perlu build tool.

### 2.5 SQLite dan `node:sqlite`

**SQLite** adalah database relasional berbasis file. Mulai Node.js 22+, modul bawaan `node:sqlite` menyediakan `DatabaseSync` sehingga aplikasi dapat memakai SQL tanpa memasang paket native tambahan. Tabel `media` dibuat otomatis saat aplikasi pertama kali dijalankan.

### 2.6 Multer

**Multer** adalah middleware Express untuk menangani `multipart/form-data` (unggah file). Multer mengatur nama file acak agar tidak terjadi bentrok, membatasi ukuran maksimal 50 MB, serta memfilter tipe file sesuai kategori yang dipilih.

### 2.7 GitHub

GitHub digunakan sebagai sistem kontrol versi dan tempat menyimpan source code proyek. Proyek ini sudah dilengkapi `.gitignore` agar `node_modules/`, file database, dan file unggahan pengguna tidak ikut terunggah, sehingga repository tetap bersih.

---

## BAB 3 — ANALISA, PERANCANGAN, DAN IMPLEMENTASI

### 3.1 Struktur Direktori Proyek

```text
nova-media-library/
├── package.json              # Dependensi & script npm
├── server.js                 # Routing, middleware, logika CRUD
├── db.js                     # Koneksi SQLite, skema tabel, query, seed data
├── .gitignore                # Daftar file yang diabaikan Git
├── README.md                 # Ringkasan proyek
├── data/
│   └── media.db              # Database SQLite (dibuat otomatis)
├── public/
│   ├── css/style.css
│   ├── samples/              # 5 karya contoh (gambar, audio, video, animasi)
│   └── uploads/              # File hasil unggahan pengguna
├── views/
│   ├── partials/header.ejs, footer.ejs
│   ├── index.ejs             # Galeri + statistik + filter + pencarian
│   ├── form.ejs              # Form tambah / edit media
│   ├── detail.ejs            # Halaman detail & pemutar media
│   └── 404.ejs
├── docs/
│   ├── MANUAL_BOOK.md        # Manual book versi Markdown
│   ├── ManualBook_*.pdf      # Manual book versi PDF
│   └── screenshots/          # Screenshot antarmuka
└── tools/generate_samples.py # Generator file contoh
```

### 3.2 Perancangan Database

Tabel tunggal `media` dengan struktur berikut:

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | INTEGER PRIMARY KEY AUTOINCREMENT | Identitas unik |
| `title` | TEXT NOT NULL | Judul karya |
| `description` | TEXT | Deskripsi singkat |
| `type` | TEXT NOT NULL | `image` / `audio` / `video` / `animation` |
| `filename` | TEXT NOT NULL | Nama file di server |
| `original_name` | TEXT | Nama file asal saat diunggah |
| `mimetype` | TEXT | Jenis MIME file |
| `size` | INTEGER | Ukuran dalam byte |
| `created_at` | TEXT | Waktu dibuat (lokal) |
| `updated_at` | TEXT | Waktu terakhir diubah |

Tabel dibuat otomatis dengan perintah `CREATE TABLE IF NOT EXISTS media`. Jika tabel masih kosong, aplikasi mengisi **5 karya contoh** (2 gambar, 1 animasi, 1 audio, 1 video) agar galeri langsung dapat diuji.

### 3.3 Implementasi Logika CRUD (`server.js`)

- **Read (`GET /`)**: `Media.all()` membaca data dengan filter opsional `type` dan pencarian `q` (LIKE pada judul/deskripsi), lalu mengirim `items` dan `stats` ke view `index.ejs`.
- **Create (`POST /media`)**: `upload.single('file')` menyimpan file ke `public/uploads/`, memvalidasi judul, kategori, dan keberadaan file, lalu memanggil `Media.create()`.
- **Read Detail (`GET /media/:id`)**: `Media.find(id)` menampilkan pemutar yang sesuai dengan kategori, metadata file, serta tombol edit/hapus/unduh.
- **Update (`POST /media/:id`)**: Jika pengguna mengunggah file baru, file lama dihapus dari server (`deleteUploadedFile`) sebelum nama file baru disimpan ke database. File contoh (`samples/`) tidak pernah dihapus.
- **Delete (`POST /media/:id/delete`)**: `Media.remove(id)` menghapus baris database, kemudian file fisik yang terkait dihapus dari `public/uploads/`.

### 3.4 Validasi dan Keamanan

- Judul wajib diisi; kategori harus salah satu dari empat nilai yang diizinkan.
- Filter MIME dan ekstensi file disesuaikan dengan kategori (misalnya audio tidak dapat diunggah sebagai gambar).
- Batas ukuran file: **50 MB** per unggahan.
- Nama file diacak (`timestamp + random + ekstensi`) untuk mencegah penimpaan dan path traversal.
- Hapus data dilengkapi konfirmasi JavaScript (`confirm()`).

### 3.5 Tampilan Antarmuka

![Tampilan Galeri Utama](screenshots/01-galeri.png)
*Gambar 3.1 — Halaman galeri menampilkan statistik, filter kategori, pencarian, dan kartu karya multimedia.*

![Form Tambah Media](screenshots/02-form-tambah.png)
*Gambar 3.2 — Form penambahan karya dengan pilihan kategori dan area unggah file.*

![Halaman Detail Media](screenshots/03-detail.png)
*Gambar 3.3 — Halaman detail dengan pemutar media, metadata, dan aksi Edit/Hapus/Unduh.*

---

## BAB 4 — PANDUAN INSTALASI DAN PENGGUNAAN

### 4.1 Persyaratan Sistem

- **Node.js versi 22 atau lebih baru** (diperlukan modul `node:sqlite`) — disarankan Node.js 24 LTS.
- **npm** (terbundel bersama Node.js).
- Browser modern (Chrome, Edge, Firefox).
- Tidak memerlukan XAMPP, Laragon, atau MySQL.

### 4.2 Instalasi

1. Ekstrak / buka folder proyek `nova-media-library`.
2. Buka terminal di folder tersebut dan jalankan:

   ```bash
   npm install
   ```

3. (Opsional) Jika ingin membuat ulang file contoh:

   ```bash
   python tools/generate_samples.py
   ```

4. Jalankan aplikasi:

   ```bash
   npm start
   ```

   Untuk mode pengembangan dengan auto-reload: `npm run dev`.

5. Buka browser dan kunjungi:

   ```text
   http://localhost:3000
   ```

> Catatan: Database `data/media.db` dan 5 karya contoh akan dibuat otomatis pada peluncuran pertama.

### 4.3 Menambah Karya (Create)

1. Klik tombol **Tambah Media** di pojok kanan atas atau **+ Unggah Karya Baru** pada banner.
2. Isi **Judul Karya** (wajib).
3. Pilih **Kategori Multimedia**: Gambar / Audio / Video / Animasi. Petunjuk format akan menyesuaikan otomatis.
4. Isi **Deskripsi** (opsional).
5. Klik area unggah dan pilih file sesuai kategori (maks. 50 MB).
6. Klik **Simpan Media**. Aplikasi akan mengarahkan ke halaman detail dengan pesan sukses.

### 4.4 Melihat dan Mencari Karya (Read)

- Halaman utama menampilkan seluruh karya dalam bentuk kartu galeri beserta preview.
- Klik tab **Semua / Gambar / Audio / Video / Animasi** atau kartu statistik untuk memfilter kategori.
- Gunakan kolom **Cari** untuk mencari berdasarkan judul atau deskripsi, lalu tekan **Cari**.
- Klik **Detail** pada kartu untuk membuka pemutar penuh, metadata, dan tautan unduh.

### 4.5 Mengubah Karya (Update)

1. Pada kartu atau halaman detail, klik **Edit**.
2. Ubah judul, kategori, atau deskripsi sesuai kebutuhan.
3. Jika ingin mengganti file, pilih file baru pada area unggah. Jika dikosongkan, file lama tetap digunakan.
4. Klik **Simpan Perubahan**. File lama akan dihapus otomatis dari server apabila diganti.

### 4.6 Menghapus Karya (Delete)

1. Klik **Hapus** pada kartu galeri atau halaman detail.
2. Konfirmasi dialog yang muncul.
3. Data di database **dan** file fisiknya di `public/uploads/` akan dihapus permanen.

### 4.7 Daftar Route Lengkap

| Method | Route | Fungsi |
| --- | --- | --- |
| GET | `/` | Galeri + filter (`?type=`) + pencarian (`?q=`) |
| GET | `/media/new` | Form tambah media |
| POST | `/media` | Simpan media baru |
| GET | `/media/:id` | Detail media |
| GET | `/media/:id/edit` | Form edit media |
| POST | `/media/:id` | Simpan perubahan media |
| POST | `/media/:id/delete` | Hapus media |
| GET | `/public/uploads/:file` | Akses file unggahan |
| GET | `/public/samples/:file` | Akses file contoh |

---

## BAB 5 — PANDUAN UNGGAH KE GITHUB & PENGUMPULAN TUGAS

### 5.1 Mengunggah Proyek ke GitHub

1. Buat repository baru di GitHub, misalnya `nova-media-library`, lalu salin URL repository.
2. Di folder proyek, jalankan:

   ```bash
   git init
   git add .
   git commit -m "Initial commit: Nova Media Library CRUD Multimedia"
   git branch -M main
   git remote add origin https://github.com/<username>/nova-media-library.git
   git push -u origin main
   ```

3. Pastikan `node_modules/`, `data/media.db`, dan isi `public/uploads/` **tidak** ikut terunggah (sudah diatur di `.gitignore`).
4. Sertakan `README.md`, `package.json`, manual book, dan folder screenshots di dalam repository.

### 5.2 Menyiapkan Folder Google Drive

Isi folder Drive individu dengan:

1. **Folder proyek web** `nova-media-library/` (zip atau folder berisi seluruh source code tanpa `node_modules`).
2. **Manual book** (`ManualBook_NovaMediaLibrary_NovacidaHaqs_51423115.pdf` dan/atau `MANUAL_BOOK.md`).
3. (Opsional) Screenshot antarmuka aplikasi.

Bagikan tautan folder Drive dengan akses **"Anyone with the link"** agar dapat diakses dosen dan perwakilan kelompok.

### 5.3 Tata Cara Pengumpulan (Dua Kali)

Sesuai instruksi tugas akhir, tautan folder Drive dikumpulkan **dua kali**:

1. **Di web iflab** — dikumpulkan pada hari ujian.
2. **Di drive perwakilan kelompok** — folder Drive yang dibuat oleh perwakilan kelompok.

---

## LAMPIRAN — DAFTAR FILE PENDUKUNG

| File | Keterangan |
| --- | --- |
| `public/samples/poster-sample.svg` | Contoh gambar poster digital |
| `public/samples/landscape-sample.svg` | Contoh gambar lanskap |
| `public/samples/bouncing-ball.svg` | Contoh animasi SVG |
| `public/samples/sample-audio.wav` | Contoh audio nada demo |
| `public/samples/sample-video.mp4` | Contoh video demo |
| `docs/screenshots/01-galeri.png` | Screenshot halaman galeri |
| `docs/screenshots/02-form-tambah.png` | Screenshot form tambah media |
| `docs/screenshots/03-detail.png` | Screenshot halaman detail |
