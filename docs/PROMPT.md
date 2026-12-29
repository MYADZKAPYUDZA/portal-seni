# Dokumentasi Prompt Pengembangan Proyek
## Portal Web Institut Seni dan Budaya Nusantara (ISBN)

- **Mata Kuliah:** UAS Praktik Web
- **Pengembang:** Muhammad Yadzka Prawira Yudza (NIM: c050424013)
- **Program Studi:** Sistem Informasi Kota Cerdas — Politeknik Negeri Banjarmasin
- **URL Produksi:** https://portal-seni.vercel.app
- **Repository GitHub:** https://github.com/MYADZKAPYUDZA/portal-seni

> **Catatan:** Fase 1–3 merupakan rekonstruksi/ringkasan prompt berdasarkan spesifikasi dan arsitektur aplikasi yang dibangun, sedangkan Fase 4–5 merupakan prompt aktual selama proses deployment, pengujian, dan penyusunan dokumentasi.

---

### Fase 1 — Perancangan & Setup Proyek (Laravel + Vite)
- **Tujuan:** Membangun kerangka aplikasi portal web publik Institut Seni dan Budaya Nusantara beserta panel pengelolaan internal.
- **Prompt:**
  > Buatkan aplikasi web portal **Institut Seni dan Budaya Nusantara (ISBN)** menggunakan **Laravel 13** dan **Vite** secara bertahap dengan penjelasan singkat. Halaman publik yang dibutuhkan (tanpa login): Beranda (hero, karya unggulan, sambutan dinamis dari tabel `settings`), Profil, Program Studi, Fasilitas, Galeri Karya, Pameran, Berita, dan Pengumuman. Sediakan juga halaman Login Admin dengan dua peran: `admin` (`admin@isbn.ac.id`) dengan akses penuh dan `editor` (`editor@isbn.ac.id`) dengan pembatasan hak akses sesuai perannya.

### Fase 2 — Basis Data & Seeding (PostgreSQL Supabase)
- **Tujuan:** Menghubungkan aplikasi ke basis data cloud PostgreSQL Supabase dan mengisi data awal secara otomatis.
- **Prompt:**
  > Bantu hubungkan proyek Laravel ini ke **PostgreSQL Supabase** melalui connection pooler port `5432` agar data tidak bergantung pada localhost. Buatkan 12 migrasi tabel dan seeder data awal untuk `users` (2 akun: admin dan editor), `artworks` (17 karya), `exhibitions` (7 pameran), `posts` (12 berita), `announcements` (10 pengumuman), dan `settings` (key `sambutan` untuk ditampilkan di Beranda). Berikan perintah CMD Windows untuk menjalankan migrasi dan seeding serta cara memverifikasi jumlah datanya.

### Fase 3 — Supabase Storage, Panel Admin & Konfigurasi Vercel
- **Tujuan:** Mengintegrasikan unggah file karya ke cloud storage dan menyiapkan file konfigurasi deployment serverless Vercel.
- **Prompt:**
  > Integrasikan fitur CRUD karya seni pada rute `/admin/karya` agar file gambar yang diunggah langsung disimpan ke **Supabase Storage** (bucket `portal-seni`) dan tampil kembali di halaman publik Galeri Karya. Setelah itu, bantu siapkan file `vercel.json` dan `api/index.php` untuk deployment serverless di Vercel menggunakan runtime `vercel-php`, mengarahkan cache Laravel dan tampilan Blade terkompilasi ke `/tmp`, serta mengarahkan `LOG_CHANNEL` ke `stderr` dan `SESSION_DRIVER` ke `cookie`.

---

### Fase 4 — Deployment Vercel & Troubleshooting (Prompt Aktual)

1. **Pengecekan hasil deployment awal di Vercel**
   > "kalau gini gimanaaa?"
   *(Melampirkan screenshot halaman `Deployed to Production` dengan kotak preview gelap.)*

2. **Menangani URL produksi yang mengunduh file mentah (`public/index.php`)**
   > "saya salin link hendak membuka malah gabisa dibuka, jadi download itu"
   *(Melampirkan hasil `download (1)`–`download (3)`, lalu mengonfirmasi isi `download (3)` adalah kode mentah `public/index.php` sehingga blok `rewrites` di `vercel.json` diganti menjadi `routes` ke `api/index.php`.)*

3. **Menindaklanjuti `Parse error` setelah PHP mulai dieksekusi**
   > "dah nih, gimana lgi? ayo lanjut broo"
   *(Melampirkan screenshot preview `vercel-php@0.7.4` yang menampilkan `Parse error` di folder `vendor/`.)*

4. **Menyelaraskan versi runtime `vercel-php` dengan PHP lokal (`PHP 8.5.11`)**
   > "gini kah broo??"
   *(Melampirkan screenshot hasil `php -v` dan file `vercel.json`, dilanjutkan pengujian `vercel-php@0.9.0` yang memicu `ERR_MODULE_NOT_FOUND: Cannot find module '/var/task/launcher.launcher'`, lalu beralih ke `vercel-php@0.8.0` / PHP 8.4.27.)*

5. **Menelusuri error `500 | Server Error` dan `QueryException` database**
   *(Melampirkan screenshot Deploy Logs, Runtime Logs, dan halaman debug Laravel dengan `APP_DEBUG` diaktifkan sementara hingga ditemukan error `fe_sendauth: no password supplied` akibat `DB_PASSWORD` belum terbaca di Environment Variables Production Vercel.)*

6. **Verifikasi halaman utama live `https://portal-seni.vercel.app`**
   > "kalau hasilnya gini?"
   *(Melampirkan screenshot halaman Beranda ISBN yang sudah tampil normal lengkap dengan navigasi dan gambar karya.)*

7. **Mengatasi error `413 FUNCTION_PAYLOAD_TOO_LARGE` saat unggah karya**
   > "LOGIN ADMIN SUDAH BISA, SAYA COBA UP KARYA MALAH SPEERTI INI"
   *(Melampirkan screenshot error `413` di `/admin/karya`, lalu diatasi dengan menggunakan gambar berukuran di bawah batas payload ~4,5 MB Vercel.)*

8. **Konfirmasi unggah karya berhasil**
   > "udah bisa up karya"

---

### Fase 5 — Persiapan Demo & Dokumentasi Pengumpulan (Prompt Aktual)

1. **Meminta poin penjelasan demo**
   > "cukup saja, jelaskan apa yang perlu saya jelaskan pada saat demo aplikasi web ini."

2. **Meminta naskah presentasi demo siap baca**
   > "buatkan teksnya agar saat saya mendemokan lebih mudah"

3. **Meninjau daftar kekurangan berkas pengumpulan UAS**
   > "sekarang dari proyek saya sisa ini saja yang belum"
   *(Melampirkan screenshot tabel "D. Hasil Pekerjaan yang Dikumpulkan".)*

4. **Menyusun isi folder `docs/` dan `libraries.txt`**
   > "gass isi folder docs/PRD dan lainnya dlu"

5. **Melengkapi isi langsung `docs/PROMPT.md`**
   > "di docs/PROMPT.md masukkan saja langsung teksnya"