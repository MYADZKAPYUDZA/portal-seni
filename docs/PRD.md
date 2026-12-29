# Product Requirements Document (PRD)
## Portal Web Institut Seni dan Budaya Nusantara (ISBN)

### 1. Identitas Proyek
- **Nama Aplikasi:** Portal Web Institut Seni dan Budaya Nusantara (ISBN)
- **Mata Kuliah:** UAS Praktik Web
- **Pengembang:** Muhammad Yadzka Prawira Yudza (NIM: c050424013)
- **Program Studi:** Sistem Informasi Kota Cerdas — Politeknik Negeri Banjarmasin
- **URL Produksi:** https://portal-seni.vercel.app
- **Repository GitHub:** https://github.com/MYADZKAPYUDZA/portal-seni

### 2. Latar Belakang & Tujuan
Institut Seni dan Budaya Nusantara (ISBN) membutuhkan portal web terpusat yang dapat diakses secara publik tanpa login untuk menyajikan informasi profil akademik, koleksi karya seni, agenda pameran, berita, dan pengumuman. Di sisi internal, pengelola membutuhkan panel admin berbasis peran (role) untuk menambah, mengubah, dan menghapus konten secara dinamis tanpa mengubah kode sumber.

Tujuan utama sistem:
1. Menyediakan antarmuka publik yang informatif, modern, dan responsif.
2. Menyediakan panel admin dengan autentikasi dan pembatasan hak akses (`admin` dan `editor`).
3. Menghubungkan aplikasi Laravel ke basis data cloud PostgreSQL (Supabase) dan penyimpanan berkas Supabase Storage agar data persisten saat dideploy serverless.
4. Menyediakan tautan aplikasi online yang stabil pada platform Vercel.

### 3. Pengguna & Hak Akses
| Peran | Akses | Deskripsi |
|---|---|---|
| Pengunjung Publik | Tanpa login | Melihat Beranda, Profil, Program Studi, Fasilitas, Galeri Karya, Pameran, Berita, dan Pengumuman. |
| Editor (`editor@isbn.ac.id`) | Login panel admin | Mengelola konten sesuai pembatasan hak akses editor pada aplikasi. |
| Admin (`admin@isbn.ac.id`) | Login panel admin | Akses penuh untuk mengelola seluruh data konten dan pengaturan portal. |

### 4. Ruang Lingkup Fitur

#### A. Halaman Publik
- **Beranda:** Bagian hero (*"Merawat Tradisi, Merayakan Seni Kontemporer."*), tombol navigasi cepat (*Jelajahi Galeri* dan *Agenda Pameran*), karya unggulan, serta sambutan yang diambil dinamis dari tabel `settings` (`key = 'sambutan'`).
- **Profil:** Informasi umum institusi.
- **Program Studi:** Daftar dan informasi program studi.
- **Fasilitas:** Informasi fasilitas pendukung kegiatan seni dan akademik.
- **Galeri Karya:** Koleksi karya seni yang bersumber dari database `artworks` beserta gambar dari Supabase Storage.
- **Pameran:** Daftar agenda/kegiatan pameran dari tabel `exhibitions`.
- **Berita:** Artikel dan berita kampus dari tabel `posts`.
- **Pengumuman:** Informasi pengumuman resmi dari tabel `announcements`.
- **Login Admin:** Tautan masuk menuju panel pengelolaan internal.

#### B. Panel Admin & Autentikasi
- Autentikasi pengguna menggunakan akun terdaftar di tabel `users`.
- Pembatasan akses berdasarkan role (`admin` vs `editor`).
- Pengelolaan karya seni pada rute `/admin/karya` beserta unggah file gambar ke bucket Supabase Storage `portal-seni`.

### 5. Arsitektur & Teknologi
- **Framework Backend:** Laravel 13.49.0
- **Runtime PHP:** PHP 8.4.27 pada Vercel (`vercel-php@0.8.0`); PHP 8.5.11 pada lingkungan lokal
- **Build Tool Frontend:** Vite 8.4.6
- **Basis Data:** PostgreSQL pada Supabase (via connection pooler `aws-1-ap-southeast-1.pooler.supabase.com`, port `5432`, database `postgres`)
- **Penyimpanan Berkas:** Supabase Storage (Bucket: `portal-seni`)
- **Hosting/Deployment:** Vercel Serverless (entry point `api/index.php` melalui konfigurasi `routes` di `vercel.json`)
- **Migrasi & Data Awal (Seeder):** 12 file migrasi; data awal terdiri dari `users` (2), `artworks` (17), `exhibitions` (7), `posts` (12), `announcements` (10), serta data `settings`.

### 6. Kebutuhan Non-Fungsional & Batasan Platform
- **Keamanan:** `APP_DEBUG` wajib bernilai `false` pada lingkungan produksi; kredensial database (`DB_PASSWORD`, `APP_KEY`, dan kunci storage) dikelola melalui Environment Variables Vercel dan tidak disimpan pada repository publik.
- **Filesystem Serverless:** Folder cache Laravel dan tampilan Blade terkompilasi diarahkan ke `/tmp` karena filesystem Vercel bersifat *read-only*.
- **Batas Upload:** Vercel Serverless membatasi ukuran payload request sekitar 4,5 MB (`413 FUNCTION_PAYLOAD_TOO_LARGE`). Gambar karya yang diunggah melalui `/admin/karya` disarankan berukuran di bawah 2–3 MB (format JPG/PNG/WebP terkompresi).
- **Logging & Sesi:** `LOG_CHANNEL` diarahkan ke `stderr` dan `SESSION_DRIVER` menggunakan `cookie` dengan cookie aman (`SESSION_SECURE_COOKIE=true`).

### 7. Pengujian & Kriteria Penerimaan
- [x] Halaman utama dan seluruh menu publik dapat dibuka di `https://portal-seni.vercel.app` tanpa login.
- [x] Data pada Beranda, Galeri Karya, Pameran, Berita, dan Pengumuman dimuat dari PostgreSQL Supabase.
- [x] Login akun Admin dan pembatasan akses akun Editor berjalan sesuai role.
- [x] Unggah karya melalui `/admin/karya` (ukuran file di bawah batas payload) tersimpan ke PostgreSQL dan tampil kembali di Galeri Karya.
- [ ] `APP_DEBUG` dipastikan bernilai `"false"` sebelum penilaian akhir.