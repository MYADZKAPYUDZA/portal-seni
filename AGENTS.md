# AGENTS.md

Proyek: portal Institut Seni dan Budaya Nusantara. Sumber kebenaran: `docs/PRD.md`. Desain acuan: folder `design/`.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase (online), Vercel.

## Aturan kerja
- Baca PRD sebelum mengubah kode. Jangan menambah fitur di luar PRD.
- Kerjakan bertahap, satu modul per langkah, lalu jelaskan singkat apa yang diubah.
- Nama kode dalam bahasa Inggris, teks antarmuka dalam bahasa Indonesia.
- Validasi lewat Form Request. Hak akses lewat middleware role.
- Query harus jalan di MySQL dan PostgreSQL; hindari SQL mentah khusus satu database.
- Unggahan memakai disk dari konfigurasi, jangan menulis path lokal langsung.
- Jangan commit .env, API key, atau password.

## Perintah
- `composer install && npm install`
- `php artisan migrate --seed`
- `npm run dev` dan `php artisan serve`
- `php artisan test` (harus lulus sebelum commit)
