# Diagram Arsitektur & Alur Sistem
## Portal Web Institut Seni dan Budaya Nusantara (ISBN)

### 1. Arsitektur Deployment & Koneksi Layanan
```mermaid
flowchart LR
    U[Browser Pengguna<br/>Publik / Admin / Editor] -->|HTTPS| V[Vercel Edge & Routing<br/>vercel.json routes]
    V -->|Aset Statis<br/>/build, CSS, JS, Gambar| PUB[public/]
    V -->|Request Dinamis<br/>/ dan lainnya| FN[Serverless Function<br/>api/index.php<br/>vercel-php@0.8.0 / PHP 8.4.27]
    FN --> L[Laravel 13.49.0]
    L -->|Cache & View| TMP[/tmp filesystem/]
    L -->|PDO PostgreSQL<br/>Port 5432 Pooler| DB[(Supabase PostgreSQL<br/>aws-1-ap-southeast-1)]
    L -->|Upload & Akses Gambar| ST[(Supabase Storage<br/>Bucket: portal-seni)]
```

### 2. Alur Unggah Karya (`/admin/karya`)
```mermaid
sequenceDiagram
    actor A as Admin / Editor
    participant B as Browser
    participant V as Vercel Function (Laravel)
    participant S as Supabase Storage (portal-seni)
    participant D as Supabase PostgreSQL

    A->>B: Buka /admin/karya & isi form + pilih gambar (< 2-3 MB)
    B->>V: POST /admin/karya (multipart/form-data)
    Note over V: Batas payload Vercel ~4,5 MB
    V->>S: Upload file gambar ke bucket portal-seni
    S-->>V: Kembalikan path/URL gambar
    V->>D: Simpan metadata karya ke tabel artworks
    D-->>V: Konfirmasi tersimpan
    V-->>B: Redirect / pesan sukses
    B-->>A: Karya & gambar tampil di Galeri Karya
```

### 3. Peta Tabel Utama Database (Konseptual)
> Catatan: Nama kolom spesifik menyesuaikan file di folder `database/migrations/` (12 migrasi).

```mermaid
erDiagram
    USERS {
        note "2 akun awal (Admin & Editor)"
    }
    ARTWORKS {
        note "17 data awal karya seni"
    }
    EXHIBITIONS {
        note "7 data awal agenda pameran"
    }
    POSTS {
        note "12 data awal berita"
    }
    ANNOUNCEMENTS {
        note "10 data awal pengumuman"
    }
    SETTINGS {
        string key "contoh: sambutan"
        text value "nilai teks dinamis beranda"
    }
```

### 4. Ringkasan Penyelesaian Kendala Deploy Vercel
| Tahap | Kendala | Penyebab | Solusi |
|---|---|---|---|
| Routing | File `public/index.php` terunduh mentah | `rewrites` dijalankan setelah pengecekan file statis di `public/` | Mengganti `rewrites` menjadi `routes` yang mengarahkan `/(.*)` ke `/api/index.php` |
| Runtime PHP | `Parse error` di folder `vendor/` | `vercel-php@0.7.4` (PHP 8.3) tidak cocok dengan sintaks dependensi | Menaikkan runtime |
| Runtime PHP | `ERR_MODULE_NOT_FOUND: /var/task/launcher.launcher` | Crash ESM module loader pada `vercel-php@0.9.0` (PHP 8.5) | Menggunakan `vercel-php@0.8.0` (PHP 8.4.27) yang stabil |
| Database | `fe_sendauth: no password supplied` | `DB_PASSWORD` tidak terbaca di Environment Variables Production Vercel | Mengisi/mengaktifkan `DB_PASSWORD` pada scope Production lalu redeploy |
| Upload File | `413 FUNCTION_PAYLOAD_TOO_LARGE` | Ukuran gambar melebihi batas payload ~4,5 MB Vercel Serverless | Mengompres gambar sebelum diunggah (di bawah 2–3 MB) |