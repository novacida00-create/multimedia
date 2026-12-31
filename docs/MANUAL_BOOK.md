# MANUAL BOOK
## MULTIMEDIA — SISTEM MANAJEMEN KARYA MULTIMEDIA

**PRAKTIKUM SISTEM MULTIMEDIA**  
Universitas Gunadarma  
2026

| Keterangan | Isi |
| --- | --- |
| Nama | Novacida Haqs |
| NPM | 51423115 |
| Kelas | 4IA02 |
| Fakultas | Teknologi Industri |
| Jurusan | Informatika |
| Mata Praktikum | Sistem Multimedia |
| Tugas | Tugas Akhir — Aplikasi Web CRUD Multimedia |

---

## BAB 1
## PENDAHULUAN

### 1.1 Latar Belakang

Perkembangan teknologi informasi dan komunikasi yang berlangsung sangat pesat saat ini, khususnya dalam bidang aplikasi berbasis web, telah membawa perubahan signifikan dalam pengelolaan data serta informasi secara digital. Salah satu bentuk implementasi nyata dari kemajuan teknologi ini adalah digitalisasi sistem pengelolaan data melalui aplikasi web yang mampu menyimpan, menampilkan, memperbarui, dan menghapus data secara terstruktur.

Dalam rangka memenuhi capaian pembelajaran pada praktikum Sistem Multimedia, dikembangkanlah sebuah aplikasi manajemen karya multimedia berbasis web yang diberi nama **"Multimedia"**. Aplikasi ini dibangun menggunakan bahasa pemrograman **PHP** dengan database **MySQL/MariaDB** yang dijalankan melalui **XAMPP** sebagai local development environment. Untuk tampilan antarmuka, aplikasi menggunakan **Tailwind CSS** (CDN) agar menghasilkan desain yang bersih, modern, dan responsif.

Aplikasi Multimedia ini tidak hanya menampilkan antarmuka statis, tetapi telah mengimplementasikan secara penuh fitur dasar pengolahan data dinamis, yaitu **Create, Read, Update, Delete (CRUD)**. Sistem ini juga dilengkapi dengan penanganan file (file handling) untuk menyimpan karya multimedia berupa **gambar, audio, video, dan animasi**. File yang diunggah disimpan pada folder `uploads/`, sedangkan metadata file (judul, deskripsi, tipe, nama file, ukuran, waktu) disimpan pada database MySQL.

Penyusunan manual book ini bertujuan agar pengguna dapat memahami tata cara instalasi, pengoperasian, serta struktur aplikasi dengan baik, sekaligus menjadi panduan resmi dalam memaksimalkan fitur yang tersedia.

### 1.2 Tujuan

1. Merancang dan membangun sistem manajemen multimedia yang mampu menambah, menampilkan, memperbarui, dan menghapus data karya multimedia secara terstruktur.
2. Menerapkan operasi CRUD pada aplikasi web berbasis PHP dan MySQL.
3. Mengelola penyimpanan file multimedia (gambar, audio, video, animasi) beserta data-datanya.
4. Menyediakan manual book sebagai panduan penggunaan aplikasi bagi pengguna.

---

## BAB 2
## LANDASAN TEORI

### 2.1 Sistem Multimedia

Sistem multimedia merupakan gabungan dari berbagai elemen seperti teks, gambar, audio, video, dan animasi yang digunakan untuk menyampaikan informasi secara interaktif dan menarik. Perkembangan sistem multimedia tidak terlepas dari kemajuan teknologi komputer dan komunikasi.

Pada aplikasi ini, elemen multimedia dikelola sebagai satu entitas data yang memiliki kategori, deskripsi, dan file fisik. Kategori yang didukung:

| Kategori | Format yang Didukung | Cara Tampil |
| --- | --- | --- |
| Gambar (image) | JPG, JPEG, PNG, GIF, WEBP, SVG | Tag `<img>` |
| Audio (audio) | MP3, WAV, OGG, M4A, WEBM | Tag `<audio controls>` |
| Video (video) | MP4, WEBM, OGG, MOV | Tag `<video controls>` |
| Animasi (animation) | GIF, WEBP, SVG animasi, MP4, WEBM | Tag `<img>` / `<video>` |

### 2.2 Website

Website merupakan kumpulan halaman web yang saling terhubung dan dapat diakses melalui jaringan/intranet menggunakan browser. Website dapat bersifat statis maupun dinamis. Website dinamis memanfaatkan bahasa pemrograman server-side dan database sehingga konten dapat berubah sesuai data yang tersimpan.

Pada tugas akhir ini, website digunakan sebagai platform aplikasi manajemen multimedia berbasis web yang mengimplementasikan fitur CRUD (Create, Read, Update, Delete).

### 2.3 PHP

PHP (Hypertext Preprocessor) merupakan bahasa pemrograman server-side yang digunakan untuk mengembangkan aplikasi web dinamis. Kode PHP dieksekusi di sisi server, kemudian hasilnya dikirimkan ke browser dalam bentuk HTML. PHP memiliki dukungan yang baik terhadap MySQL dan mudah dijalankan menggunakan XAMPP.

### 2.4 MySQL

MySQL/MariaDB adalah sistem manajemen database relasional (RDBMS) yang bersifat open-source dan banyak digunakan pada aplikasi web. MySQL menggunakan bahasa SQL (Structured Query Language) untuk melakukan manipulasi data seperti menambah, menampilkan, mengubah, dan menghapus data.

### 2.5 XAMPP

XAMPP merupakan paket lingkungan pengembangan lokal (local development environment) yang berisi Apache (web server), MySQL/MariaDB (database server), PHP, dan phpMyAdmin. Dengan XAMPP, aplikasi web berbasis PHP dan MySQL dapat dijalankan dan diuji secara lokal di komputer.

### 2.6 Visual Studio Code

Visual Studio Code (VS Code) adalah source code editor yang dikembangkan oleh Microsoft. VS Code mendukung penulisan kode PHP, HTML, CSS, dan JavaScript dengan fitur syntax highlighting, auto-completion, serta terminal terintegrasi yang memudahkan proses pengembangan.

### 2.7 Tailwind CSS

Tailwind CSS adalah framework CSS utility-first yang digunakan untuk membangun antarmuka dengan cepat melalui class-class siap pakai. Pada proyek ini Tailwind CSS digunakan melalui CDN sehingga tidak memerlukan proses build.

---

## BAB 3
## ANALISA, PERANCANGAN, DAN IMPLEMENTASI

### 3.1 Perancangan Database

Aplikasi ini menggunakan database MySQL bernama `db_multimedia` dengan satu tabel utama `media`. Struktur tabel dirancang untuk menyimpan metadata karya multimedia sekaligus nama file yang tersimpan di server.

Script SQL (`database.sql`):

```sql
CREATE DATABASE IF NOT EXISTS `db_multimedia`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `db_multimedia`;

CREATE TABLE IF NOT EXISTS `media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tipe` enum('image','audio','video','animation') NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `nama_asli` varchar(255) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `ukuran` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

Penjelasan kolom:

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | INT AUTO_INCREMENT | Primary key / identitas data |
| `judul` | VARCHAR(255) | Judul karya multimedia |
| `deskripsi` | TEXT | Deskripsi karya |
| `tipe` | ENUM | Kategori: image, audio, video, animation |
| `nama_file` | VARCHAR(255) | Nama file yang disimpan di server |
| `nama_asli` | VARCHAR(255) | Nama file asli saat diunggah |
| `mime_type` | VARCHAR(100) | Tipe MIME file |
| `ukuran` | INT | Ukuran file (byte) |
| `created_at` | DATETIME | Waktu data dibuat |
| `updated_at` | DATETIME | Waktu data diperbarui |

### 3.2 Koneksi Database (`koneksi.php`)

Koneksi ke database menggunakan PDO agar aman dan mudah digunakan. Konfigurasi default disesuaikan dengan XAMPP.

```php
<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_multimedia';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user, $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}
```

### 3.3 Implementasi CRUD

Struktur file utama:

| File | Fungsi |
| --- | --- |
| `index.php` | Menampilkan daftar media (Read) + filter + pencarian |
| `tambah.php` | Form dan proses tambah media (Create) |
| `detail.php` | Menampilkan detail/preview media (Read) |
| `edit.php` | Form dan proses ubah media (Update) |
| `hapus.php` | Proses hapus media (Delete) |
| `koneksi.php` | Koneksi database |
| `database.sql` | Script pembuatan database/tabel |

#### 3.3.1 Create — `tambah.php`

Proses tambah data menerima input form dan file (`multipart/form-data`), melakukan validasi, menyimpan file ke folder `uploads/`, lalu menyimpan metadata ke database.

```php
$namaFile = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $namaFile);

$stmt = $pdo->prepare("INSERT INTO media
  (judul, deskripsi, tipe, nama_file, nama_asli, mime_type, ukuran, created_at, updated_at)
  VALUES (:judul,:deskripsi,:tipe,:nama_file,:nama_asli,:mime_type,:ukuran,NOW(),NOW())");
$stmt->execute([
  ':judul' => $judul,
  ':deskripsi' => $deskripsi,
  ':tipe' => $tipe,
  ':nama_file' => $namaFile,
  ':nama_asli' => $file['name'],
  ':mime_type' => mime_content_type($dest),
  ':ukuran' => (int)$file['size'],
]);
```

#### 3.3.2 Read — `index.php` dan `detail.php`

Halaman `index.php` mengambil data dari tabel `media` dan mendukung filter tipe serta pencarian judul/deskripsi.

```php
$sql = "SELECT * FROM media";
if ($tipe !== '') { $where[] = "tipe = :tipe"; $params[':tipe'] = $tipe; }
if ($q !== '') { $where[] = "(judul LIKE :q1 OR deskripsi LIKE :q2)"; }
$sql .= " ORDER BY created_at DESC, id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
```

Halaman `detail.php` mengambil satu data berdasarkan `id` dan menampilkan preview sesuai tipe (gambar/animasi/audio/video).

#### 3.3.3 Update — `edit.php`

Proses update mengubah data. Jika pengguna mengunggah file baru, file lama (non-sample) dihapus dari folder `uploads/` lalu diganti file baru.

```php
if ($replaceFile) {
    $newName = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $newName);
    if (!isSample($item['nama_file'])) {
        @unlink(__DIR__ . '/uploads/' . $item['nama_file']);
    }
    $namaFile = $newName;
}

$stmt = $pdo->prepare("UPDATE media SET judul=:judul, deskripsi=:deskripsi, tipe=:tipe,
  nama_file=:nama_file, nama_asli=:nama_asli, mime_type=:mime_type, ukuran=:ukuran,
  updated_at=NOW() WHERE id=:id");
$stmt->execute([... , ':id' => $id]);
```

#### 3.3.4 Delete — `hapus.php`

Proses delete menghapus file fisik (jika bukan sample) kemudian menghapus record dari database.

```php
$item = $pdo->prepare("SELECT * FROM media WHERE id = :id");
$item->execute([':id' => $id]);
$item = $item->fetch();

if ($item && !isSample($item['nama_file'])) {
    @unlink(__DIR__ . '/uploads/' . $item['nama_file']);
}

$del = $pdo->prepare("DELETE FROM media WHERE id = :id");
$del->execute([':id' => $id]);
header('Location: index.php?success=deleted');
```

### 3.4 Tampilan Antarmuka

Antarmuka dibangun dengan HTML + Tailwind CSS CDN. Halaman utama menampilkan kartu galeri multimedia, filter kategori, pencarian, dan tombol aksi (Detail/Edit/Hapus). Halaman form digunakan untuk tambah/edit data, sedangkan halaman detail menampilkan preview media.

![Tampilan Halaman Galeri](screenshots/01-galeri.png)
*Gambar 3.1 — Tampilan halaman galeri multimedia (Read).*

![Tampilan Form Tambah Media](screenshots/02-form-tambah.png)
*Gambar 3.2 — Tampilan form tambah media (Create).*

![Tampilan Detail Media](screenshots/03-detail.png)
*Gambar 3.3 — Tampilan detail media (Read/preview) dengan aksi Edit dan Hapus.*

### 3.5 Pengujian dan Menjalankan Program

Langkah menjalankan aplikasi:

1. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
2. Salin folder proyek `multimedia` ke `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database.sql` untuk membuat database `db_multimedia` dan tabel `media`.
5. Buka browser dan akses:

```text
http://localhost/multimedia/
```

Pengujian CRUD yang dilakukan:

| Pengujian | Hasil |
| --- | --- |
| Tambah data + upload file | Berhasil, data masuk ke MySQL dan file tersimpan di `uploads/` |
| Tampil daftar & detail | Berhasil, data tampil dan file dapat dipreview |
| Edit data & ganti file | Berhasil, data terupdate dan file lama terhapus |
| Hapus data | Berhasil, record DB dan file fisik terhapus |

---

## BAB 4
## PENUTUP

### 4.1 Kesimpulan

Berdasarkan tahapan perancangan, implementasi, dan pengujian, aplikasi **Multimedia** berhasil dibangun menggunakan PHP dan MySQL (XAMPP) dengan fitur CRUD yang berfungsi dengan baik. Aplikasi mampu menyimpan, menampilkan, mengubah, dan menghapus data karya multimedia (gambar, audio, video, animasi) beserta file fisiknya secara terstruktur. Dengan demikian, tujuan tugas akhir praktikum Sistem Multimedia untuk membuat web CRUD multimedia dapat tercapai.

### 4.2 Saran

1. Menambahkan fitur login/admin agar pengelolaan data lebih aman.
2. Menambahkan pagination dan filter lanjutan untuk jumlah data yang besar.
3. Menambahkan validasi MIME yang lebih ketat dan batas tipe file per kategori di sisi server.
4. Menambahkan fitur ekspor laporan data multimedia ke PDF/Excel.

---

## LAMPIRAN

### Struktur Folder

```text
multimedia/
├── index.php
├── tambah.php
├── edit.php
├── detail.php
├── hapus.php
├── koneksi.php
├── database.sql
├── assets/style.css
├── uploads/
├── public/samples/
└── docs/
```

### Daftar File Penting

| File | Keterangan |
| --- | --- |
| `database.sql` | Script database MySQL |
| `koneksi.php` | Koneksi PDO MySQL |
| `index.php` | Halaman utama/galeri |
| `tambah.php` | Tambah data (Create) |
| `edit.php` | Ubah data (Update) |
| `hapus.php` | Hapus data (Delete) |
| `docs/Multimedia_ManualBook_NovacidaHaqs_51423115.pdf` | Manual book PDF |
