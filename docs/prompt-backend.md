# Prompt backend (OpenCode / Antigravity)

Jalankan satu langkah, uji, commit, baru lanjut.

## Langkah 1: database
Baca AGENTS.md dan docs/PRD.md. Buat migration, model beserta relasi, factory, dan seeder untuk semua tabel di bagian Data. Slug unik dibuat otomatis. Seeder berisi 1 admin, 1 editor, dan contoh data seni yang masuk akal. Password akun uji dibaca dari .env (SEED_PASSWORD), jangan ditulis di kode. Pastikan `php artisan migrate:fresh --seed` berhasil.

## Langkah 2: login dan role
Buat login dan logout tanpa registrasi publik, dengan pembatasan percobaan login. Buat middleware role: editor hanya boleh dashboard, berita, pengumuman, karya, pameran. Modul lain mengembalikan 403.

## Langkah 3: CRUD admin
Buat layout admin mengikuti design/ dan CRUD untuk berita, pengumuman, karya, pameran (pilih karya yang dipamerkan), program studi, fasilitas, profil, dan pengguna. Validasi memakai Form Request. Gambar jpg/png/webp maksimal 2 MB, disimpan lewat disk dari konfigurasi. Hapus file lama saat gambar diganti atau data dihapus. Tabel admin berpaginasi.

## Langkah 4: test
Buat feature test: halaman publik terbuka; tamu diarahkan ke login; admin bisa membuat karya; input karya tidak valid ditolak; editor mendapat 403 pada manajemen pengguna. Jalankan `php artisan test` dan perbaiki sampai lulus.
