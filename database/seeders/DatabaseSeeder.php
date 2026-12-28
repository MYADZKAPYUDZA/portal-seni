<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seedPassword = config('app.seed_password');

        $admin = User::updateOrCreate(
            ['email' => 'admin@isbn.ac.id'],
            ['name' => 'Administrator ISBN', 'role' => 'admin', 'password' => $seedPassword]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@isbn.ac.id'],
            ['name' => 'Editor Warta ISBN', 'role' => 'editor', 'password' => $seedPassword]
        );

        $settings = [
            'sambutan' => "Di Institut Seni dan Budaya Nusantara, kami percaya bahwa ruang akademik dan galeri bukan sekadar tempat penyimpanan arsip, melainkan laboratorium gagasan. Setiap karya yang lahir dari sivitas akademika adalah wujud refleksi kritis terhadap peradaban dan kemanusiaan.\n\nKami mengundang masyarakat, peneliti, dan calon mahasiswa untuk merawat bersama ingatan kolektif bangsa melalui dialog antara akar tradisi dan keberanian berinovasi.",
            'visi' => 'Menjadi pusat unggulan pendidikan, penciptaan, dan pengkajian seni budaya Nusantara yang berdaya saing global serta berakar kuat pada nilai kemanusiaan.',
            'misi' => "Menyelenggarakan pembelajaran seni berbasis studio dan riset yang menyeimbangkan penguasaan teknik kriya tradisional dengan eksplorasi media kontemporer dan kajian teoritis.\nMendokumentasikan, meneliti, dan mengarsipkan kekayaan seni rupa, tekstil, tari, dan musik Nusantara agar dapat diakses oleh peneliti lintas generasi.\nMembangun jejaring kuratorial dengan museum, galeri, dan perguruan tinggi seni internasional untuk memperluas dialog budaya.\nMemberdayakan komunitas perajin dan seniman daerah melalui program residensi, lokakarya desain, serta pendampingan ekonomi kreatif.",
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $studyPrograms = [
            [
                'name' => 'Seni Rupa Murni',
                'degree' => 'Sarjana (S.Sn.)',
                'description' => "Eksplorasi mendalam dalam seni lukis, patung, seni grafis, dan instalasi kontemporer dengan pendekatan konseptual dan kuratorial.\n\nMahasiswa dibimbing untuk menemukan bahasa visualnya sendiri melalui riset studio, kritik karya rutin, dan praktik pameran langsung di galeri kampus maupun ruang publik.",
            ],
            [
                'name' => 'Kriya Seni & Tekstil',
                'degree' => 'Sarjana (S.Sn.)',
                'description' => "Pengembangan teknik batik, tenun, keramik, dan kriya kayu yang memadukan presisi tradisi dengan inovasi material berkelanjutan.\n\nStudio kriya menjadi ruang temu antara perajin maestro dan desainer muda untuk meriset pewarna alam, struktur tenun, dan pembakaran tanah liat.",
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'degree' => 'Sarjana (S.Ds.)',
                'description' => "Perancangan identitas visual, tipografi, ilustrasi, dan media interaktif yang berorientasi pada narasi budaya serta komunikasi strategis.\n\nKurikulum menekankan penelitian desain, kepekaan konteks sosial, dan penguasaan teknologi visual untuk merespons tantangan industri kreatif.",
            ],
            [
                'name' => 'Seni Tari & Karawitan',
                'degree' => 'Sarjana (S.Sn.)',
                'description' => "Kajian koreografi, pertunjukan tari klasik maupun kontemporer, serta komposisi musik gamelan Nusantara dalam perspektif lintas budaya.\n\nPembelajaran berlangsung di pendopo terbuka dan panggung pertunjukan dengan pendekatan etnografi seni pertunjukan.",
            ],
            [
                'name' => 'Film & Media Baru',
                'degree' => 'Sarjana (S.Sn.)',
                'description' => "Produksi film dokumenter, sinematografi eksperimental, animasi, dan seni instalasi digital berbasis riset sosial-budaya.\n\nMahasiswa memadukan penguasaan tata kamera, suara, dan pemrograman kreatif untuk menghadirkan karya media yang relevan dengan isu kontemporer.",
            ],
        ];

        foreach ($studyPrograms as $program) {
            StudyProgram::firstOrCreate(['name' => $program['name']], $program);
        }

        $facilities = [
            [
                'name' => 'Galeri Utama Nusantara',
                'description' => 'Ruang pamer seluas 1.200 m² dengan sistem kontrol iklim dan tata cahaya museum untuk pameran tetap maupun biennale.',
                'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDm_Thzb2DPv3Hd8mXtocQ75qgYOZ0gba3gB523OJf28HvmCaeMaibzZTEYxzyuUkKZSEeRtkyH6wfD_WsbDpEovc2jKfJD83sHpIHAULschEL2UaXVQwji2PDoQdHJnoB8iXvsxg2VHdy13BV64Fo3n6hTkDO90ib6k8UYRkczNkk7NGLqPBZ0xL6XnvOb1TUvzk36dRs6GrAJV2Xy1jRT8R5dWdavaWdynkFm-2M',
            ],
            [
                'name' => 'Studio Patung & Keramik',
                'description' => 'Dilengkapi tungku pembakaran suhu tinggi, area pahat batu, serta bengkel pengecoran logam.',
                'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBcqbGhTgTGh5TbzcH22Ib8sA_Zz05L01sZ1j_6KvNjKdZcFO_rfjbAH_ImclmYp3gRGVOxn2NeyiOf3nEUBP6FIRu8EohUziCD8k9VJDCG4ciQQEN6-51piMDs6SV1YVPiFG0KUFM_83oWlZAbKF9SObCEbubSfN7k2eXoeI0C9l2XxVnUQk00RrKqOVtfthdXLKja9xIiBJETB3bJKPCvD-QA53w_Qv4rxxrC4No',
            ],
            [
                'name' => 'Studio Tekstil & Pewarnaan Alam',
                'description' => 'Laboratorium tenun ATBM, canting batik tulis, serta kebun riset tanaman pewarna alami Nusantara.',
                'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAJVyrk9k_25i21l-5l8C7CXKyo3mJg6YhHdjzc5sQh3Tk_n4asE8-3Pq8EmaIwrpmqNRwgzMCZ3q3yH8pdvy24wFE5kJFN1d_KjoaQxG3XZC6iaS1xHoNQyIOz8H3764IYS5G56ZIAzeMOCRF_XxLaUEEX_wPTvk8WNuDKW9P52UjRd_IKIJN8CTDF5c1daNwl3zAfk5I-pwhhgGFwN2-Muk6ShVLF1hbdasm1f1E',
            ],
            [
                'name' => 'Perpustakaan & Pusat Arsip Seni',
                'description' => 'Menyimpan lebih dari 28.000 katalog pameran, manuskrip budaya, dan koleksi jurnal seni internasional.',
                'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDENpLPvrppytpuqSIz3rCh6U5t9JWPdEbAwrRN5DT8q5OuJGpGP2h_IWhTi0fT5vz4DyppQbGYV29EzT2pQdsmRYJBBxsvdIhB9EOH3MjZI60Bk7nXEE75c5wBM4Hn224b0knv8DDKondzN7JmboCtJrErqWZ2UUTiMckLztzYKHya8AMaIO9KZaOGABlmyrcfu1VSf4dW-uCjiHMeVlVydTXb12UZtqBfh_8iuDk',
            ],
            [
                'name' => 'Auditorium Pertunjukan',
                'description' => 'Gedung teater berkapasitas 450 kursi dengan tata akustik presisi untuk pementasan tari, karawitan, dan pemutaran film.',
                'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDpLFsnW6Q1K1Dczxzi_E3k8grhjwJkAb9KYydyvOuMC8LSjq0zwiI2fZIyMNH9q3mq0oe5nGwWne4HsEtN6rqlQ1nJKluXXnFjP1U1dVRIkNhwpWGCby1a9tXAJeUbA47PoiQZsQhHBUcBV4gXijX7CSryf8uUQJh0Fby_bpoAf5wI06YSaS_shktCv3tv74hOKlVun8DliVIJJyR-dq1RvN575kGxXzytAhCXjks',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(['name' => $facility['name']], $facility);
        }

        $artworks = [
            ['title' => 'Topografi Senja', 'artist_name' => 'Raden Saleh Pratama', 'category' => 'Seni Lukis', 'year' => 2024, 'is_featured' => true, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCVsdvWVB3rHmeGTyMdL2UxmrHZbORCF5lppiwefa0cKnH2Z_vUBpjlENpCSQwgwhuSi66vcVvCbORl_PC-4ctXm7v-m3TvI8UoD0YjGX9kxD11ci3VRwLqXLRzIxDs4tbmTWK5jeBe_zSFpYk3XHC0huObxXGJHjFhGuEMfbhcBlrT_4o1_J1dmV_-qfmEnerapjC6o7sYH929vmp5q6-VM7MQwHovCG7G8D0UE5Q', 'description' => "Lukisan abstrak cat minyak di atas kanvas linen ini menggambarkan lekuk perbukitan vulkanik Jawa ketika matahari terbenam. Sapuan kuas berlapis dalam warna terakota, oker mentah, dan arang menghadirkan tekstur tanah yang terasa hidup.\n\nKarya ini lahir dari serangkaian riset lapangan di lereng Merapi mengenai bagaimana manusia membaca memori lanskap melalui warna dan garis."],
            ['title' => 'Bejana Ruang Sunyi', 'artist_name' => 'Ni Luh Sariani', 'category' => 'Kriya & Tekstil', 'year' => 2024, 'is_featured' => true, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA15ovqaSHPN7vGfp1veRe8BUaza7OE3BrWq9fq1g6fvDMFumeI5YwV7n_pmw2URgApcydZWAc6oEh2Ae8tuvyUcpqQf1MUr7HL1N-BRJphwEJnzl1gAlDfUVy5UGHoLP0cyK3TKq7HU2nRVTk6ZTWmfvITGc5MuLnAEFb6FwvGrvEJehAoSIJv8FXaGnpGGx38ax7wW3M5_yaWfXOS0Q6q7aT82xTN32f0V3XgBZ8', 'description' => "Bejana keramik stoneware dengan glasir abu vulkanik yang dibentuk dengan teknik pilin tangan. Permukaannya yang tidak seragam merayakan bekas tekanan jari dan kehangatan pembakaran kayu.\n\nBejana ini mengajak penikmat untuk menemukan ketenangan dalam benda sehari-hari."],
            ['title' => 'Batu & Kabut Pagi', 'artist_name' => 'Bagus Wijaya', 'category' => 'Fotografi', 'year' => 2023, 'is_featured' => true, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC0eBRFGuhhTZkvv9keRHqkWSR_ShitjYImMiKDVPIk_f2Zc3N-iP9W67Ce1w-swIb6TROYkiBn8LTSVhQhwfUc3fZX2HucTmc86LG7eRkfilRKF_b_hcwda9v-DvBRjzTWf1KIUmQH0l756iLLndyFGYRvGAOcrljXajJ_z9Vkgr9HySbmTx7KufT9qNXdQnK8PYYlOLudWKR5fgkkW2D6cvfcuJdQ8wEJlK0NzrU', 'description' => "Fotografi analog hitam putih bernuansa sepia yang merekam relief purba di Pulau Bali pada pukul lima pagi. Kabut tipis menciptakan gradasi tonal yang lembut di antara ukiran batu.\n\nProses cetak dilakukan secara manual di kamar gelap menggunakan kertas fiber berlapis perak."],
            ['title' => 'Ritme Sogan', 'artist_name' => 'Sekar Larasati', 'category' => 'Kriya & Tekstil', 'year' => 2025, 'is_featured' => true, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCDzSssFVEw6EukLXx5WZr2W9r51RbJH_BTDiatBBDWLrMB4e9miCQQF9Zipi1taAULk7Y9OJc9pvYSn0uXQIkv-zq39lsteChzy-b9pM7a_E8m4KnJmqk6jxbDz3W7qL3AGi_v8RtAU_YWkbiIVRA4ly7wcg53lEz8nwp2g7mVBy7L_oHcSyiYQgSBfMH_iQUGm7mjySfohuwqAw1rI3FxcK4TnTBf-N-bOdh6nq0', 'description' => "Cetakan saring (screen printing) terinspirasi geometri batik sogan klasik dengan palet nila, terakota, dan putih gading di atas kertas serat murbei buatan tangan.\n\nPengulangan motif dipecah secara ritmis untuk merepresentasikan denyut gaya hidup urban masa kini."],
            ['title' => 'Gema Tanah Merah', 'artist_name' => 'Raden Ayu Larasati', 'category' => 'Seni Lukis', 'year' => 2024, 'is_featured' => true, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBqotAGN2YXUcc93g5otxvbydu30qA_obBCF9hEHlcDR1V_3gpidwBC-ybH32gtTYKE4AU4r7jJ0ewJ3iCDgmhU4ot2BsewELyIjBaR7RfKMWkdwSWk19AmH6ha2NP5AfRu4JgG6hMAPxL3yKOM90H3PQOUYVNSxzvc-YXTKbVTh8nGzESqX6jbcEMjQ99PqJ-7LQugRVJJ-u3uYUyM2zGKI2a77lweZo8-3VTVFsg', 'description' => "Ekspresi abstrak tentang kesuburan tanah laterit Sumatra. Lapisan pigmen ochre dan sienna dibakar dipadukan dengan medium organik menghasilkan permukaan yang kaya dan berkarakter."],
            ['title' => 'Fragmen Kesunyian II', 'artist_name' => 'Bagus Prasetyo', 'category' => 'Seni Patung', 'year' => 2024, 'is_featured' => true, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCjDedy0A6PPaIEUhd6nAT4eS4HFoMwureXwzd9qyXp1QKgUHSRN1Was7fFSjIxhgfrk_9r9-BzukxC_-rJE3jX3800wpLuxQVKApyS1ku6tnGYZO1NsQo3OKMl54EuSBdd9NDhuwUpiu9KA7nZippUpB7INnRJEcVOsgH-m0_QABC7rQ06gr9SffzfXuzH0d6gtLHvqfY9LXNKvQmam_wBI6eS-vVcJTh7wFCK_Do', 'description' => "Patung minimalis dari batu vulkanik pucat dan perunggu berpatina. Komposisinya yang seimbang menciptakan ketegangan visual antara kestabilan massa dan ruang kosong."],
            ['title' => 'Tenun Aksara Pesisir', 'artist_name' => 'Siti Nurhaliza Putri', 'category' => 'Kriya & Tekstil', 'year' => 2023, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBInwa2ELSIM2uA_aFMw18RnfmMJOsNuDvJWFD_NkGzP4Fy3zEPsg0CBHkqLCzo8Siz3HfQ8YO3kW5s89K5BboRAz12f7Z4mMvlMr-7KwsTHZ3mSuUaCJnSD1iCetd6FDukzE9aVhnITn7z4cyf8VvF1lVFULzHh85zKzCHiw36Hc1zpw8IrNZLbWQYUIHOvjACvG-owUKTC767xy76FE5Wn0PQGGrBPv_EK7fidMI', 'description' => "Kain tenun ikat kontemporer dengan benang katun organik, pewarna indigo alami dan soga terakota. Motif geometrisnya terinspirasi dari aksara pesisir yang hampir punah."],
            ['title' => 'Kabut di Pelabuhan Sunda', 'artist_name' => 'Dimas Wijaya', 'category' => 'Fotografi', 'year' => 2024, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDeOyCTnDzZyQgk-Bf6rBipwsvQPqyQlbUn6a1nGDMs5oVvqCebg1k_NzEHrni6Ap4MGTPUjfK2It8qVVaa4F7sMCGLN5DF-ZdKiFRD-CJgoymvRIm6z0DXaCYWFyK53RaWlHLhg1v7NWrbGJmtS5rCBJZbPTnuhT2MryCh85yXAcPdDJx2jlRg1Pw01HcNd5Xke2gsQl4fysdEdFTDXhwMQH7KA8L39f8-WXnqaU8', 'description' => "Potret pelabuhan tradisional dengan pinisi kayu yang diselimuti kabut pagi. Kamera format medium menangkap keheningan aktivitas nelayan sebelum matahari terbit."],
            ['title' => 'Resonansi Algorhythm', 'artist_name' => 'Nadia Kusuma', 'category' => 'Media Baru', 'year' => 2025, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDJf4ajB7Ty8FHptk-pycylFIjAT3DUyxLjRlA2hC4XCHlSzzhZAoy-fXshZDYMj75FBTJI2J2HKN6tdRIn2Z6-71JWgXSdd-6X5tARBL3jhg7j1GwlytWjE0Kvv4M-OkAN-CXX9AefwF9gtnphilpjAN3VgD-07DkV-nrqRcfW_51QXS6hDBd0bTeDtpQBnNhqQ7BHPPjeaJ2neB_Uyxf-IEQggDeLSD0sMLDRN4k', 'description' => "Instalasi cahaya generatif yang merespons frekuensi suara gamelan secara waktu nyata. Gelombang visual terakota dan amber memproyeksikan dialog antara tradisi musik dan komputasi."],
            ['title' => 'Di Balik Jendela Pendopo', 'artist_name' => 'Hendra Gunawan Putra', 'category' => 'Seni Lukis', 'year' => 2023, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDcyBVu5GjftyJYS_sDNV-6DbUiTCLKPRWxjZp8ZzvAJnpBuGk0yyHeM-iLLx5iStgTL2fT09SEy50h3fLA-N0HIEcE7ycZ06t-YmIwo4lPOJtlLTDwMVHXv1AaVu6QYINT47eBwXTyiGshSWlCUJEYh9EeDyls46QPZOLHM61GJe6SedswT73_5pCpsgSk1WQD-hX9xWdNtVwXj4RAkrQqLjVm2yJJRuHoGeMXMIk', 'description' => "Lukisan akrilik dan arang yang menangkap permainan bayangan jendela kayu tradisional di lantai batu. Komposisi mengajak penikmat merenung tentang ruang dan waktu."],
            ['title' => 'Bejana Tanah Liat', 'artist_name' => 'Maya Kartika', 'category' => 'Kriya & Tekstil', 'year' => 2024, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD5mXlQmigdxNs_P3cO-YHDgGpYBhiRlff_CU2xp1oZWn3ME6PN8SJxWIxfJXYONa2NfTvuuAIMdFscw5WNiaRyGQt_hPp30NqcsEkdUI5nF-nw9mdr4m-u57azPNw15I8YonkvHQTXezw3KczCWxaYXiuGerHKSxkHdeALFqrMkgL7y5y1-adfBIGcNGoRldxRCclRrJtkI-op4ppuVfRvR8OOVC4hoVeUK1t5Dfg', 'description' => "Tiga bejana tanah liat bakar tanpa glasir dengan aksen abu alami. Tekstur organiknya menonjolkan keindahan material mentah dari bumi Nusantara."],
            ['title' => 'Keseimbangan Bambu', 'artist_name' => 'I Wayan Sudarma', 'category' => 'Seni Patung', 'year' => 2025, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCOO1Rl2C3soLE6t6Yib6rw8kRdI1sfSquuwQ-5NL5Cv6QkrvEjNXn8KFnahUuUWjDwz3Sj0EvtYS32H-qQufTI-Qlg53U34ppy4vnG_XUh_qKIqsPbB6tFBGctvz3IiWOa79o7CIUIse4K6of3lk0IFszbLNMuGDNPmB0IlnjRXbLhnd5XHR3VFWwVVdPIo7XHK_qvAuHdGQ9b7PZMEX_M0gaG1HtPX168v8xsEoQ', 'description' => "Patung kinetik dari bambu asap yang dibengkokkan dengan uap dan kawat kuningan halus. Bergerak pelan mengikuti sirkulasi udara ruang pamer."],
            ['title' => 'Arsip Ruang Sunyi', 'artist_name' => 'Rizky Ramadhan', 'category' => 'Fotografi', 'year' => 2023, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAsPT1KKa3fdNvMsN2VOqtYNM-2IGJl5JUpLgIaesfAmeCqYO6vr50KncGt7PUbzmk34W6jDpytLuhEOco99FR_Ikj3_fc5eG0365qz2y80LpWBwwSnde-JxGN7v8X52m5KaCniOtfSL7rGv_Gnmb1SNt8yVJPnHNw23ouBSq0_YX1DXsQnfqEc5AlEJ2NTPJJdWGnR98LYLzQoylWFQ2mGFgyhCQefwAp7B9XE8n0', 'description' => "Fotografi arsitektural perpustakaan kolonial dengan rak kayu jati dan berkas cahaya sore yang memperlihatkan partikel debu melayang di udara."],
            ['title' => 'Senja di Lembah Megalitikum', 'artist_name' => 'Raden Wijaya Kusuma', 'category' => 'Seni Lukis', 'year' => 2024, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBk1zaYjXmVEVUzm6h9OCjLxkYJUtppsmBmrNcecJbRAgzjRJEOGfJOcdc5XwJJtj6xrCAzDG7hJr7G2f-_9BBzCfjQYtZoNREqgX1hMOu7Ja7aSyxyWdDcTtbyWL4XVv_SXYv5L3299q7T8mNB-47QoKXqb37NnOx9uAy_8SDtNBHcDxNzcAGZv7dhKvI1B978f21ZjOUGUMhL09RUdYQ5QsnsA4Tn_ll7jWjE3rw', 'description' => "Lukisan lanskap puitis yang merefleksikan dialog sunyi antara ingatan kolektif Nusantara dan lanskap geologis purba. Pigmen tanah olahan manual menghadirkan kedalaman tekstur serupa relief batu vulkanik."],
            ['title' => 'Tenun Waktu di Atas Kanvas', 'artist_name' => 'Siti Aminah Pratama', 'category' => 'Seni Lukis', 'year' => 2023, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAvHCRTOyCYc9-BRAG5Gcce_ya5MeTtZyt4iiSIyoGwoU65fUf_LG3Un5eAKrFjDpTkAZcAIp7IzvA0AwsQIqSSoYtI-QdugfelvY0QgtqJVyLyDi6G-Fe-u8wJXzioHYr-L6xwk3hIurhcYtAj_h0m-Rk2lDLtcmOwp4AcitigO_PBbkpXIQjiMS1VWfXDTOiID9xLCJXa-kA8F6pyFeeEzmhDzPnA7ljEskF2h5Y', 'description' => "Eksplorasi abstrak geometris garis tenun ikat di atas kanvas kasar. Palet krem hangat dan terakota pudar menenangkan pandangan."],
            ['title' => 'Bejana Tanah Leluhur', 'artist_name' => 'Budi Santoso', 'category' => 'Kriya & Tekstil', 'year' => 2024, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB5wwpsqflswCLHCC3FDsEUt3-5FflJzSS7CHgaM10QyH6vB1q_CWjpsHSVNzxmvE9jTLrYV4-srpfe7JvyO7YyPVLM4W9sXOEL4F3JRgjIk1_oXqVfW3kb_KoyQ2HfTmDPAiPMciAOhFqHYeLu9Hl3RFHbTEp3AmMD2S77xp3owNWCXJU0G3dJjvMQ98z4wziOMy1U6NB6syPOW-0KlkTw_g7NfSz73BC1cp6Q7O4', 'description' => "Karya patung keramik kontemporer dari tanah liat terakota mentah yang dibentuk secara organik menyerupai bejana kuno Nusantara, dibakar pada suhu tinggi."],
            ['title' => 'Bayangan Pendopo', 'artist_name' => 'Raden Wijaya Kusuma', 'category' => 'Media Baru', 'year' => 2025, 'is_featured' => false, 'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC_CV1UyjWudTwwFFUc4NmA8LpDz0mWlZ12BOaS-bj8xS9KdM-pPDDxzPlLIiG1PWAjVNUrsHyM1Yemj4iZcfCpFNWjrTfz6FglxWtxEzTkTEEIyFpa9wF7G9njJ4d9cijLJT1NWwQT6l7NImKmKmNVGiYTuKYkEHYim9F9Q4R72JSpShXQHRnCR3rjGTjbRL67UYfBrSVSTHT_e1Rf9yPNzmHQSH2-v3EtH1w7LHg', 'description' => "Instalasi proyeksi bayangan arsitektur joglo dan pepohonan menggunakan cahaya sorot terarah dan sensor gerak penonton."],
        ];

        foreach ($artworks as $artwork) {
            Artwork::updateOrCreate(['title' => $artwork['title']], $artwork);
        }

        $allArtworks = Artwork::pluck('id')->all();

        $exhibitions = [
            [
                'title' => 'Biennale Seni Rupa Nusantara: Ruang & Ingatan',
                'description' => "Pameran retrospektif dan karya baru dari perupa lintas generasi yang menelusuri jejak materialitas alam Nusantara dalam praktik seni kontemporer.\n\nKuratorium ISBN merangkai karya lukis, patung, tekstil, dan instalasi media baru untuk membaca ulang hubungan antara ruang hidup, ingatan, dan ekologi kepulauan.",
                'location' => 'Paviliun Utama ISBN, Sayap Timur',
                'start_date' => now()->addDays(21)->toDateString(),
                'end_date' => now()->addDays(100)->toDateString(),
                'poster_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBhEdxYjwY_VzVAQdeaFSutGISu-4Bv7gun74Uj4oTN4Wgtv2OrhZtb9ju9GLJnl-ukVqp8BQrp7ALpcYJW7F-TVKq3FOzrleD3XS6pmjafB9eVl7JmmQqxePVqFUwUCYpXUcu6pKLt9AwEMBLzqJ1khWPX64DfBMlnYEimuSjICpHOoaOZWUJEd70fk1YC4UiRaUBPAuquX5KCnP3LaTf-k8j-9ZivyUwfZKA2yAQ',
            ],
            [
                'title' => 'Jejak Aksara & Tenun Nusantara',
                'description' => "Pameran yang mempertemukan arsip tekstil tradisional dengan praktik tenun kontemporer. Benang, warna, dan pola dibaca sebagai sistem tulisan yang tumbuh di pesisir kepulauan.",
                'location' => 'Galeri Utama ISBN',
                'start_date' => now()->addDays(10)->toDateString(),
                'end_date' => now()->addDays(55)->toDateString(),
                'poster_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDkdpz7Gp6NJ8qovy5qCW32IdCaluAaEcEKusPfvEG-AnrayBsDCOeK9NPIeWC_pLllY5aT6leWo0dC_RhYSEYMlnCJRFdVWmPzI3PEMJVNBblUDzv1Y7wGl2qZdc524KxjW7K3gWpLMhljFwU6zln35XkiOuJMpS-bVn2YkxXn7RtC4wa-2_e57V_eoLwg6J4sWEXB9H2MyKYd36jvRzIsTg0VtPZjtnSD1tyG69s',
            ],
            [
                'title' => 'Tanah & Api: Retrospektif Patung Kontemporer',
                'description' => "Menelusuri perjalanan seni patung dan keramik Indonesia dari bengkel tradisi hingga eksplorasi bentuk murni di galeri masa kini.",
                'location' => 'Ruang Pamer Timur',
                'start_date' => now()->addDays(45)->toDateString(),
                'end_date' => now()->addDays(105)->toDateString(),
                'poster_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBIWKD0LVS4--uuZKDjArp6y981VPlFg0w-A9C9TmdkdSweuJuH4DT-W5o8Q2dLydtEyaur-zyy22OQNr8qTu45pwnkAn2oRqgTSTf8TdJGa2v8gYWuDVMK_c56yFWvLaMdie006mBFyg9MXZZ855fBbcZQHe12IjdUTZIhY2a0R4utPtclNJSXP2__DeRpXf5E7VqhwH98ofsHVdq3fWlKkeA-dxC8mv50KN5LE_s',
            ],
            [
                'title' => 'Cahaya di Balik Kanvas: Era Kemerdekaan',
                'description' => "Pameran kuratorial yang menyoroti perkembangan bahasa lukis modern Indonesia, dari realisme sosial hingga abstraksi lyris pascakemerdekaan.",
                'location' => 'Galeri Utama ISBN',
                'start_date' => now()->subDays(20)->toDateString(),
                'end_date' => now()->addDays(15)->toDateString(),
                'poster_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCg-04bY6Tlkt78INo0FYpMCHA-ZOSsq6ozWhiFfMePcuD2U7kKJgT_Aaq-ACWVLG5CkpVNEXLprT6NYnprkGhUtZAFdMnQzPz4b16ZaU-2ETNeTj3SCvdReUJ6s-srHCX18SQtbZUjpK8y-FZSB_Wg5kC2r3sa0r7eWtVyJoI_rxuXjH7vjZBycVSUr-EJ_KMgTTfw8kEL3tw_KoZssAEF8Mi5sYarbdsY_0h4wxM',
            ],
            [
                'title' => 'Gema Ruang: Instalasi Bunyi & Gamelan',
                'description' => "Instalasi seni bunyi dan ruang yang menghadirkan instrumen perunggu gamelan dalam komposisi arsitektural meditatif.",
                'location' => 'Ruang Pamer Barat',
                'start_date' => now()->subDays(30)->toDateString(),
                'end_date' => now()->addDays(40)->toDateString(),
                'poster_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDOYGYoUcnGcLGkFgeFCJtFeSdJxae0BnNQ_K3Ow8CL4xc7lvVHb-My2LiauHpuxWfUtKek--88Rs7SKbEMfdesY-0LXd8oi3b6-pnzpAm0siC5Wbxb3OZhanIumiUqkBI4_CLRjqsy2X8sI7C0JwHBHqQE5clKLvV5Nqwtz_uldTsfeSWIfUhPBoZtIWXhH9NhnNcXVgG5ony7bsYoNmIQYcjRRXMr-UBvDiv3gaQ',
            ],
            [
                'title' => 'Pameran Tugas Akhir Seni Rupa Murni',
                'description' => "Pameran karya akhir mahasiswa Program Studi Seni Rupa Murni sebagai bukti kematangan konsep dan praktik studio selama masa studi.",
                'location' => 'Ruang Pamer Timur',
                'start_date' => now()->subDays(90)->toDateString(),
                'end_date' => now()->subDays(50)->toDateString(),
                'poster_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCA3R2SF5K1f9fYLhIG-eVBYU6Bzwa_9m1TOt_X8ZEYZwEE4dNAtgeTpPxolmJSPtcENPyBcjmbB3nejTggTzry7uySZML0tiWdSv01kFBvUEyatqA9eHNpSwJTr_2B3PvWMGA-PYtht42fnyfWRP5qT6eaDByjyVLPudKciMBomFm2lysSxUyzPpIhvOEW81qdR_IDZmm6fIdFJF9l4ZSb34kQJIS0vn2A6r_g368',
            ],
            [
                'title' => 'Bayang-Bayang Epik: Arsip Wayang Kulit',
                'description' => "Pameran arsip pertunjukan bayang yang memadukan koleksi wayang kulit, sketsa pakem, dan dokumenter pementasan klasik.",
                'location' => 'Paviliun Arsip Nusantara',
                'start_date' => now()->subDays(160)->toDateString(),
                'end_date' => now()->subDays(110)->toDateString(),
                'poster_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuASonc3Pf4-qKylVHwDb-g09GYlv09T2mlqvtcJkxbouGs-VVRBhzk3kdi_GrqHFLJtzPtsXLeCHLnVyD0hoJo4EErQHPsu2828Iw5fBQthlJizUrkyDh2eAU0m7UWiTNRANrYT0WNlXI1-PCN3pDQhes43MYbcVUnh_bctluQDmb_6k07b6xi3RaqTrV3XGvEIgSxP97Mf0_VMpFUlVTAvoQtIZa28l-F71qWvIlQ',
            ],
        ];

        foreach ($exhibitions as $index => $exhibition) {
            $model = Exhibition::updateOrCreate(['title' => $exhibition['title']], $exhibition);
            $count = count($allArtworks) > 0 ? min(6, count($allArtworks)) : 0;
            $selected = collect($allArtworks)->slice($index * 2, $count)->values()->all();
            $model->artworks()->sync($selected);
        }

        $postImages = [
            'https://lh3.googleusercontent.com/aida-public/AB6AXuBZn1CB1ZRZKGHBGtOg2gbJiffiJNZCohpmn0T81oDi0v8MwGap8KwCJCQzTbY3_VlAOKNaVBf5R07jKG-qztYAfJSq8OvKGI5DYUJWTVrb6UIkLwDITB-GleAISGCpMsn1F1FDCkgZOmUW26Hh8Vbkz1_2uutvOcxFmkpsZfcRR_2nQT-CUHE_qzvC-ALBq8cGhopJr-vSFTVRZgMV3kQ_6gW8JjDaTSq-KxV-_dQ',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuAGhJt1SoL-K9bQsA-YA1qUtTsJMo7eBnIUQH8LBnc6V-QyIf3lpn6jisE1xqfAFOz-cTApbC7EPLWU105dFsFAvXDk2qAAtmUWPPC3WWOhc8nn76w6tDs8OUL_GHTPz98HdQmK6XqhwShPzF3CeHoUqtvC0T0o59SY_F_7ReCKkBalx7viHrUo3D6IQx3p4ru40ol6hvensVTWTCU1fr9rsD3KdpxVaeGKCwgF538',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuCv-rbPMqnPt2ilsRg86bHo4euoEkFNFYP1kZLogzwxGqwJtJHYrmnEC0_5i2fdUijVocSOyBRIc61mG8TWQUrfm30su-5krcqXLHIVvrp5j4QqQPsCn9Ll5HTAUzJSqGrNyfCG67ELtM6S7jz3_uUy7_pCzdh_HdptkRg-cztVLfsp8-8MNxnUsc7KqVqG8jTU7Ty-8uySYhgmEva4A-074jBRqBvsetZkUN5Ice0',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuCMe6WqVufolsrlubZQbJM3ErcrwYlmrHAYTS_rwU7QObYvj8pMpxCoKCu05-buOZ-C5TZZJaXnpoHr99Y7T0uJkcIq8EkCTZo0Pz_KHFMRISU56kUTF2m-vUUnqQh7CxIeP6VOPouaAdN5NrCMcqppEgTMWXD525wbFV_kVAIOiZos8-YCPLRw8lfieN5hhNcUN5asJmWp9Lxk1lJAoviQrJq1mzFjdiR68SKNGFY',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuDNK0mmmn_m3zFx6yRq8RH-qwO1C8mxcZ-827Faf8AtoctSOUWqUa6X6Dtz2q0JwUs7y2hxsoS8HHUTRY3l-I76jUd8LYaFAtwz9ptj66op8my3PWwE35Q3mltrec-wlL4wU0qebwcjEHYV2e-wQDl7ogl_jCvxCgKfxfuNN7dgVtEveDUtBtUdmPWKwq0PPa5aHlPojMVHfbo58jEwG5mzLVjMCa-frXxK1VDdjhc',
            'https://lh3.googleusercontent.com/aida-public/AB6AXuC9pgMhPbB1Tbs3IRMPzkyAcJL9rAFcxYkVUnTTF8eQAPgmcjxOiMOKyx_EXuHRNgTNH8cJiE0ahOxPn_8TSn9387d1wHO6_cOuqqhJ6Prz3Bfa4A4Cf8snQ--yWVMe8MummVfN8nCqyMhYuyuaKxmQwD0T8cbwIiMJJULPuGdJr4Ps9z4hFTW3CnX8PrxYSQ_0zdpDdQ3tuDwMQ9aWoOWv6zgxzpAgatEROt6KJ7Q',
        ];

        $posts = [
            ['title' => 'Simposium Internasional Seni Tekstil Nusantara: Merajut Tradisi dalam Wacana Kontemporer', 'image_index' => 0, 'days_ago' => 1],
            ['title' => 'Simposium Internasional Seni Rupa Asia Tenggara Bahas Arsip Visual Maritim', 'image_index' => 1, 'days_ago' => 4],
            ['title' => 'Residensi Seniman Keramik Jepang-Indonesia Hasilkan 24 Karya Eksperimental', 'image_index' => 2, 'days_ago' => 8],
            ['title' => 'Pembukaan Residensi Kriya Keramik Nusantara di Studio Utama', 'image_index' => 3, 'days_ago' => 13],
            ['title' => 'Program Studi Seni Tari Raih Apresiasi di Festival Seni Asia', 'image_index' => 4, 'days_ago' => 18],
            ['title' => 'Digitalisasi 1.500 Manuskrip Seni Rupa Klasik Kini Dapat Diakses Publik', 'image_index' => 5, 'days_ago' => 24],
            ['title' => 'Kolaborasi Riset Pewarna Alam Bersama Komunitas Perajin Pesisir', 'image_index' => 0, 'days_ago' => 31],
            ['title' => 'Lokakarya Kuratorial Muda: Membaca Ulang Koleksi Museum Kampus', 'image_index' => 1, 'days_ago' => 38],
            ['title' => 'Pentas Kolaborasi Gamelan Kontemporer dan Seni Media Baru', 'image_index' => 4, 'days_ago' => 46],
            ['title' => 'Perpustakaan Seni Tambah Koleksi Katalog Pameran Langka Asia Tenggara', 'image_index' => 5, 'days_ago' => 55],
            ['title' => 'Studio Patung ISBN Gelar Pameran Terbuka Karya Mahasiswa Angkatan Baru', 'image_index' => 2, 'days_ago' => 64],
            ['title' => 'Pengabdian Masyarakat: Pendampingan Desain bagi Perajin Kecil di Yogyakarta', 'image_index' => 3, 'days_ago' => 75],
        ];

        foreach ($posts as $item) {
            Post::updateOrCreate(
                ['title' => $item['title']],
                [
                    'user_id' => $item['days_ago'] % 2 === 0 ? $admin->id : $editor->id,
                    'image_path' => $postImages[$item['image_index']],
                    'published_at' => now()->subDays($item['days_ago'])->setTime(9, 0),
                    'body' => "Institut Seni dan Budaya Nusantara terus memperkuat perannya sebagai ruang pertemuan akademisi, perupa, dan masyarakat melalui agenda \"{$item['title']}\".\n\nKegiatan ini mempertemukan sivitas akademika dan praktisi lintas disiplin dalam diskusi kritis, lokakarya praktik, serta presentasi karya terbuka di lingkungan kampus. Pendekatan berbasis studio dan riset menjadi benang merah yang menghubungkan setiap sesi.\n\nSeluruh hasil kegiatan akan didokumentasikan ke dalam arsip digital ISBN sebagai referensi terbuka bagi peneliti dan publik yang tertarik mengkaji perkembangan seni budaya Nusantara kontemporer.",
                ]
            );
        }

        $announcements = [
            ['title' => 'Jadwal Seleksi Portofolio Jalur Prestasi Gelombang II Tahun Akademik', 'days_ago' => 2],
            ['title' => 'Pengumuman Pemenang Hibah Riset Kuratorial & Penciptaan Seni Budaya', 'days_ago' => 5],
            ['title' => 'Penyesuaian Jam Operasional Galeri Utama Selama Persiapan Pameran Tahunan', 'days_ago' => 9],
            ['title' => 'Pendaftaran Ujian Keterampilan Seni Mahasiswa Baru Jalur Reguler', 'days_ago' => 14],
            ['title' => 'Beasiswa Karya Seni & Riset Budaya Nusantara Semester Ganjil', 'days_ago' => 20],
            ['title' => 'Open Call Pameran Tahunan Galeri ISBN: Ekologi & Materialitas', 'days_ago' => 26],
            ['title' => 'Jadwal Bimbingan Tugas Akhir dan Ujian Studio Semester Gasal', 'days_ago' => 33],
            ['title' => 'Pembaruan Tata Tertib Penggunaan Studio Keramik dan Bengkel Patung', 'days_ago' => 40],
            ['title' => 'Panggilan Relawan Dokumentasi Festival Seni Budaya Kampus', 'days_ago' => 47],
            ['title' => 'Libur Operasional Perpustakaan dan Pusat Arsip Menjelang Akhir Tahun', 'days_ago' => 54],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(
                ['title' => $item['title']],
                [
                    'published_at' => now()->subDays($item['days_ago'])->setTime(8, 0),
                    'body' => "Bersama ini Biro Akademik dan Kuratorial Institut Seni dan Budaya Nusantara menyampaikan pengumuman resmi mengenai \"{$item['title']}\" kepada seluruh sivitas akademika dan masyarakat umum.\n\nSeluruh informasi teknis, jadwal pelaksanaan, serta persyaratan dapat dilihat pada lembar edaran yang dipasang di papan informasi kampus dan meja layanan administrasi. Peserta diharapkan mengikuti ketentuan yang berlaku dengan cermat.\n\nDemikian pengumuman ini disampaikan untuk diperhatikan dan dilaksanakan dengan sebaik-baiknya. Atas perhatian dan partisipasinya, kami ucapkan terima kasih.",
                ]
            );
        }
    }
}
