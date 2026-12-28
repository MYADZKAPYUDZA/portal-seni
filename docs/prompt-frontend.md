# Prompt frontend (OpenCode / Antigravity)

Jalankan SETELAH prompt backend langkah 1 (database) selesai.

Baca AGENTS.md, docs/PRD.md, dan isi folder design/. Bangun halaman publik dengan Blade, Tailwind CSS, dan Alpine.js mengikuti desain tersebut.

1. Buat layout publik (navbar, menu drawer mobile dengan Alpine.js, footer) dan komponen Blade untuk kartu karya, pameran, dan berita.
2. Buat halaman: beranda, profil, program studi (daftar, detail), fasilitas, berita (daftar, detail), pengumuman (daftar, detail), galeri karya (pencarian, filter kategori, paginasi, detail), agenda pameran (filter akan datang/berlangsung/selesai, detail beserta karyanya).
3. Data diambil dari database lewat controller, bukan ditulis langsung di view. Sediakan tampilan saat data kosong.
4. Pakai Tailwind lewat Vite, bukan CDN. Rapi pada lebar 360 px dan 1366 px.
5. Jangan menambah fitur di luar PRD (abaikan media, dimensi, dan tombol tambahan di desain).

Setelah selesai, sebutkan file yang dibuat dan jelaskan alur route, controller, view.
