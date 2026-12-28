<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_public_pages_open_and_display_database_content(): void
    {
        $this->seed();

        $pages = [
            '/' => 'Merawat Tradisi, Merayakan Seni Kontemporer.',
            '/profil' => 'Visi Institusi',
            '/program-studi' => 'Program Studi',
            '/fasilitas' => 'Fasilitas Kampus',
            '/berita' => 'Arsip Warta',
            '/pengumuman' => 'Pengumuman Resmi',
            '/galeri-karya' => 'Galeri Karya',
            '/pameran' => 'Agenda Pameran',
        ];

        foreach ($pages as $uri => $expectedText) {
            $this->get($uri)
                ->assertOk()
                ->assertSeeText($expectedText);
        }

        $sambutanFirstLine = trim(explode("\n", (string) Setting::where('key', 'sambutan')->value('value'))[0]);

        $this->get('/')
            ->assertSeeText($sambutanFirstLine)
            ->assertSeeText(Post::published()->latest('published_at')->value('title'))
            ->assertSeeText(Announcement::published()->latest('published_at')->value('title'))
            ->assertSeeText(Exhibition::upcoming()->orderBy('start_date')->value('title'));

        $this->get('/fasilitas')->assertSeeText(Facility::first()->name);
    }

    public function test_detail_pages_resolve_by_slug_and_return_404_for_missing_slug(): void
    {
        $post = Post::factory()->create(['published_at' => now()->subDay(), 'title' => 'Berita Simposium Uji']);
        $announcement = Announcement::factory()->create(['published_at' => now()->subDay(), 'title' => 'Pengumuman Beasiswa Uji']);
        $artwork = Artwork::factory()->create(['title' => 'Lukisan Pesisir Uji', 'description' => 'Deskripsi karya uji.']);
        $exhibition = Exhibition::factory()->create(['title' => 'Pameran Retrospektif Uji']);
        $program = StudyProgram::factory()->create(['name' => 'Seni Patung Klasik Uji']);

        $this->get(route('posts.show', $post->slug))
            ->assertOk()
            ->assertSeeText('Berita Simposium Uji');
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();

        $this->get(route('announcements.show', $announcement->slug))
            ->assertOk()
            ->assertSeeText('Pengumuman Beasiswa Uji');
        $this->get('/pengumuman/slug-yang-tidak-ada')->assertNotFound();

        $this->get(route('artworks.show', $artwork->slug))
            ->assertOk()
            ->assertSeeText('Lukisan Pesisir Uji')
            ->assertSeeText('Deskripsi karya uji.')
            ->assertDontSeeText('Dimensi');
        $this->get('/galeri-karya/slug-yang-tidak-ada')->assertNotFound();

        $this->get(route('exhibitions.show', $exhibition->slug))
            ->assertOk()
            ->assertSeeText('Pameran Retrospektif Uji')
            ->assertSeeText('Karya yang Dipamerkan');
        $this->get('/pameran/slug-yang-tidak-ada')->assertNotFound();

        $this->get(route('study-programs.show', $program->slug))
            ->assertOk()
            ->assertSeeText('Seni Patung Klasik Uji');
        $this->get('/program-studi/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_unpublished_posts_and_announcements_are_not_visible_publicly(): void
    {
        $draftPost = Post::factory()->draft()->create(['title' => 'Draf Berita Rahasia']);
        $draftAnnouncement = Announcement::factory()->draft()->create(['title' => 'Draf Pengumuman Rahasia']);

        $this->get('/berita')->assertOk()->assertDontSeeText('Draf Berita Rahasia');
        $this->get(route('posts.show', $draftPost->slug))->assertNotFound();

        $this->get('/pengumuman')->assertOk()->assertDontSeeText('Draf Pengumuman Rahasia');
        $this->get(route('announcements.show', $draftAnnouncement->slug))->assertNotFound();

        $this->get('/')->assertOk()
            ->assertDontSeeText('Draf Berita Rahasia')
            ->assertDontSeeText('Draf Pengumuman Rahasia');
    }

    public function test_gallery_search_category_filter_and_pagination_work(): void
    {
        Artwork::factory()->create([
            'title' => 'Topografi Terakota Unik',
            'artist_name' => 'Seniman Alpha',
            'category' => 'Seni Lukis',
        ]);
        Artwork::factory()->create([
            'title' => 'Patung Perunggu Utara',
            'artist_name' => 'Seniman Beta',
            'category' => 'Seni Patung',
        ]);
        Artwork::factory()->create([
            'title' => 'Kain Sogan Pesisir',
            'artist_name' => 'Raden Saleh Penguji',
            'category' => 'Kriya & Tekstil',
        ]);

        $this->get(route('artworks.index', ['search' => 'Terakota Unik']))
            ->assertOk()
            ->assertSeeText('Topografi Terakota Unik')
            ->assertDontSeeText('Patung Perunggu Utara');

        $this->get(route('artworks.index', ['search' => 'Raden Saleh Penguji']))
            ->assertOk()
            ->assertSeeText('Kain Sogan Pesisir')
            ->assertDontSeeText('Topografi Terakota Unik');

        $this->get(route('artworks.index', ['category' => 'Seni Patung']))
            ->assertOk()
            ->assertSeeText('Patung Perunggu Utara')
            ->assertDontSeeText('Kain Sogan Pesisir');

        $this->get(route('artworks.index', ['search' => 'Kata Kunci Tidak Ada Sama Sekali']))
            ->assertOk()
            ->assertSeeText('Karya tidak ditemukan');

        Artwork::factory()->count(10)->create([
            'category' => 'Seni Lukis',
            'title' => 'Seri Lukis Pengujian',
        ]);

        $response = $this->get(route('artworks.index', ['category' => 'Seni Lukis', 'search' => 'Seri Lukis Pengujian']))
            ->assertOk()
            ->assertSee('page=2', false);

        preg_match('/href="([^"]*page=2[^"]*)"/', $response->getContent(), $matches);
        $this->assertNotEmpty($matches);
        parse_str((string) parse_url(html_entity_decode($matches[1]), PHP_URL_QUERY), $queryParams);

        $this->assertSame('Seni Lukis', $queryParams['category'] ?? null);
        $this->assertSame('Seri Lukis Pengujian', $queryParams['search'] ?? null);
        $this->assertSame('2', $queryParams['page'] ?? null);

        $this->get(route('artworks.index', ['category' => 'Seni Lukis', 'search' => 'Seri Lukis Pengujian', 'page' => 2]))
            ->assertOk()
            ->assertDontSeeText('Karya tidak ditemukan');
    }

    public function test_exhibition_status_filter_and_artworks_on_detail(): void
    {
        $upcoming = Exhibition::factory()->create([
            'title' => 'Pameran Masa Depan Uji',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
        ]);
        $ongoing = Exhibition::factory()->ongoing()->create([
            'title' => 'Pameran Sedang Aktif Uji',
        ]);
        $finished = Exhibition::factory()->finished()->create([
            'title' => 'Pameran Arsip Lampau Uji',
        ]);

        $this->get(route('exhibitions.index'))
            ->assertOk()
            ->assertSeeText('Pameran Masa Depan Uji')
            ->assertDontSeeText('Pameran Sedang Aktif Uji')
            ->assertDontSeeText('Pameran Arsip Lampau Uji');

        $this->get(route('exhibitions.index', ['status' => Exhibition::STATUS_ONGOING]))
            ->assertOk()
            ->assertSeeText('Pameran Sedang Aktif Uji')
            ->assertDontSeeText('Pameran Masa Depan Uji');

        $this->get(route('exhibitions.index', ['status' => Exhibition::STATUS_FINISHED]))
            ->assertOk()
            ->assertSeeText('Pameran Arsip Lampau Uji')
            ->assertDontSeeText('Pameran Sedang Aktif Uji');

        $attachedOne = Artwork::factory()->create(['title' => 'Karya Terpajang Satu']);
        $attachedTwo = Artwork::factory()->create(['title' => 'Karya Terpajang Dua']);
        $unattached = Artwork::factory()->create(['title' => 'Karya Luar Pameran']);

        $upcoming->artworks()->attach([$attachedOne->id, $attachedTwo->id]);

        $this->get(route('exhibitions.show', $upcoming->slug))
            ->assertOk()
            ->assertSeeText('Karya Terpajang Satu')
            ->assertSeeText('Karya Terpajang Dua')
            ->assertDontSeeText('Karya Luar Pameran')
            ->assertSeeText($upcoming->location)
            ->assertSeeText($upcoming->date_range_label);

        $this->get(route('exhibitions.show', $finished->slug))
            ->assertOk()
            ->assertSeeText('Belum ada karya yang dipamerkan');

        $this->assertTrue($ongoing->fresh()->status === Exhibition::STATUS_ONGOING);
    }

    public function test_public_pages_render_empty_states_when_database_has_no_data(): void
    {
        $checks = [
            '/' => ['Sambutan belum tersedia', 'Belum ada berita', 'Belum ada pengumuman', 'Belum ada karya pilihan', 'Belum ada pameran mendatang'],
            '/profil' => ['Visi belum tersedia', 'Misi belum tersedia'],
            '/program-studi' => ['Program studi belum tersedia'],
            '/fasilitas' => ['Fasilitas belum tersedia'],
            '/berita' => ['Belum ada berita'],
            '/pengumuman' => ['Belum ada pengumuman'],
            '/galeri-karya' => ['Galeri belum memiliki karya'],
            '/pameran' => ['Belum ada pameran yang akan datang'],
        ];

        foreach ($checks as $uri => $messages) {
            $response = $this->get($uri)->assertOk();
            foreach ($messages as $message) {
                $response->assertSeeText($message);
            }
        }
    }

    public function test_slug_generation_is_unique_automatically(): void
    {
        $first = Artwork::factory()->create(['title' => 'Judul Sama']);
        $second = Artwork::factory()->create(['title' => 'Judul Sama']);

        $this->assertNotSame($first->slug, $second->slug);
        $this->assertStringStartsWith('judul-sama', $second->slug);
    }

    public function test_pagination_links_work_on_posts(): void
    {
        Post::factory()->count(12)->create(['published_at' => now()->subDay()]);

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('page=2', false);

        $this->get(route('posts.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSee('page=1', false);
    }
}
