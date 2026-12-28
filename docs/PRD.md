# PRD: Portal Institut Seni dan Budaya

Mata kuliah WEB, Project 7
Nama: Muhammad Yadzka Prawira Yudza | NIM: C050425013

## 1. Ringkasan
Portal resmi sebuah institut seni dan budaya (nama fiktif: **Institut Seni dan Budaya Nusantara**). Portal menyajikan informasi institusi, galeri karya, dan agenda pameran, serta panel admin untuk mengelola konten.

Pengguna: pengunjung/calon mahasiswa (tanpa login), admin, editor.

## 2. Fitur publik
| Halaman | Isi |
|---|---|
| Beranda | Hero, sambutan, 3 berita terbaru, 3 pengumuman terbaru, karya pilihan, pameran mendatang, footer |
| Profil | Visi dan misi |
| Program studi | Daftar dan detail |
| Fasilitas | Daftar dengan foto |
| Berita | Daftar berpaginasi, detail lewat slug |
| Pengumuman | Daftar berpaginasi, detail lewat slug |
| Galeri karya | Daftar berpaginasi, filter kategori, pencarian judul/seniman, detail lewat slug |
| Agenda pameran | Filter akan datang / berlangsung / selesai, detail lewat slug beserta karya yang dipamerkan |

## 3. Fitur admin
Login, logout, dashboard berisi jumlah data, serta CRUD: berita, pengumuman, karya, pameran, program studi, fasilitas, profil (sambutan, visi, misi), dan pengguna. Tidak ada registrasi publik.

## 4. Hak akses
| Modul | Admin | Editor |
|---|---|---|
| Dashboard | Ya | Ya |
| Berita, pengumuman | Ya | Ya |
| Karya, pameran | Ya | Ya |
| Program studi, fasilitas, profil | Ya | Tidak (403) |
| Manajemen pengguna | Ya | Tidak (403) |

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (admin/editor) |
| posts | user_id, title, slug (unik), body, image_path, published_at |
| announcements | title, slug (unik), body, published_at |
| artworks | title, slug (unik), artist_name, category, year, description, image_path, is_featured |
| exhibitions | title, slug (unik), description, location, start_date, end_date, poster_path |
| artwork_exhibition | artwork_id, exhibition_id |
| study_programs | name, slug (unik), degree, description |
| facilities | name, description, image_path |
| settings | key (unik), value |

Status pameran dihitung dari tanggal: akan datang (start_date > hari ini), selesai (end_date < hari ini), selain itu berlangsung.

## 6. Kebutuhan teknis
- Laravel 13, Blade, Tailwind CSS, Alpine.js.
- MySQL di lokal; PostgreSQL Supabase dan Vercel untuk online. Data API dinonaktifkan.
- Gambar online disimpan di Supabase Storage. Format jpg, png, webp, maksimal 2 MB.
- Validasi di server, paginasi, slug unik.
- Rapi pada lebar 360 px dan 1366 px.

## 7. Kriteria selesai
1. Semua halaman publik tampil dengan data dari database.
2. Admin bisa menambah, mengubah, dan menghapus semua modul; karya bisa dikaitkan ke pameran.
3. Editor mendapat 403 pada manajemen pengguna.
4. Minimal 5 feature test lulus: halaman publik terbuka; tamu diarahkan ke login; admin bisa membuat karya; input karya tidak valid ditolak; editor 403 pada manajemen pengguna.
5. `migrate --seed` berhasil di MySQL dan PostgreSQL.
6. Fitur publik dan admin berjalan di URL Vercel.
7. Tidak ada .env, API key, atau password di GitHub.
