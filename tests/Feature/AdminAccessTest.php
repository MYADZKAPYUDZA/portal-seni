<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function seedUsers(): array
    {
        $this->seed();

        return [
            'admin' => User::where('role', 'admin')->firstOrFail(),
            'editor' => User::where('role', 'editor')->firstOrFail(),
        ];
    }

    private function fakeImage(string $name): UploadedFile
    {
        $jpeg = '/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAf/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAGf/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABBQJ//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPwF//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPwF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQAGPwJ//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPyF//9oADAMBAAIAAwAAABAf/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPxB//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPxB//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxB//9k=';

        return UploadedFile::fake()->createWithContent($name, base64_decode($jpeg));
    }

    public function test_guest_is_redirected_to_login_and_login_page_renders(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.posts.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Portal Administrasi Kuratorial')
            ->assertSeeText('Email / Nama Pengguna');
    }

    public function test_admin_can_log_in_with_email_or_name_and_log_out(): void
    {
        ['admin' => $admin] = $this->seedUsers();
        $password = config('app.seed_password');

        $this->post(route('login.attempt'), ['identity' => $admin->email, 'password' => $password])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Total Karya')
            ->assertSeeText($admin->name);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.attempt'), ['identity' => $admin->name, 'password' => $password])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.attempt'), ['identity' => $admin->email, 'password' => 'sandi-yang-salah'])
            ->assertSessionHasErrors('identity');
        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $this->seed();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.attempt'), [
                'identity' => 'admin@isbn.ac.id',
                'password' => 'sandi-yang-salah',
            ])->assertSessionHasErrors('identity');
        }

        $this->post(route('login.attempt'), [
            'identity' => 'admin@isbn.ac.id',
            'password' => config('app.seed_password'),
        ])->assertStatus(429);

        $this->assertGuest();
    }

    public function test_editor_can_access_shared_modules_but_is_forbidden_from_admin_only_modules(): void
    {
        ['editor' => $editor] = $this->seedUsers();

        $this->actingAs($editor);

        foreach ([
            route('admin.dashboard'),
            route('admin.posts.index'),
            route('admin.posts.create'),
            route('admin.announcements.index'),
            route('admin.announcements.create'),
            route('admin.artworks.index'),
            route('admin.artworks.create'),
            route('admin.exhibitions.index'),
            route('admin.exhibitions.create'),
        ] as $uri) {
            $this->get($uri)->assertOk();
        }

        foreach ([
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.profile.index'),
            route('admin.users.index'),
            route('admin.users.create'),
        ] as $uri) {
            $this->get($uri)->assertForbidden();
        }

        $this->post(route('admin.study-programs.store'), [
            'name' => 'Program Studi Terlarang',
            'degree' => 'S.Sn.',
            'description' => 'Deskripsi uji.',
        ])->assertForbidden();
        $this->post(route('admin.users.store'), [
            'name' => 'Pengguna Terlarang',
            'email' => 'terlarang@isbn.ac.id',
            'role' => 'admin',
            'password' => 'password-uji',
            'password_confirmation' => 'password-uji',
        ])->assertForbidden();
        $this->put(route('admin.profile.update'), [
            'sambutan' => 'Uji',
            'visi' => 'Uji',
            'misi' => 'Uji',
        ])->assertForbidden();
    }

    public function test_admin_can_create_validate_replace_and_delete_artwork_with_media(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        ['admin' => $admin] = $this->seedUsers();
        $this->actingAs($admin);

        $this->post(route('admin.artworks.store'), [
            'title' => '',
            'artist_name' => 'Seniman Uji',
            'year' => 1750,
            'category' => 'Seni Lukis',
            'description' => 'Deskripsi uji.',
            'image' => UploadedFile::fake()->create('dokumen.txt', 10),
        ])->assertSessionHasErrors(['title', 'year', 'image']);

        $this->post(route('admin.artworks.store'), [
            'title' => 'Karya Uji Unggulan',
            'artist_name' => 'Seniman Uji',
            'year' => 2025,
            'category' => 'Seni Lukis',
            'description' => 'Deskripsi karya uji.',
            'is_featured' => '1',
            'image' => $this->fakeImage('karya-uji.jpg'),
        ])->assertRedirect(route('admin.artworks.index'));

        $artwork = Artwork::where('title', 'Karya Uji Unggulan')->firstOrFail();
        $this->assertTrue((bool) $artwork->is_featured);
        $this->assertNotEmpty($artwork->image_path);
        Storage::disk($disk)->assertExists($artwork->image_path);
        $this->assertStringContainsString($artwork->image_path, $artwork->image_url);
        $this->assertStringStartsWith('karya-uji-unggulan', $artwork->slug);

        $this->get(route('admin.artworks.edit', $artwork))
            ->assertOk()
            ->assertSee('value="Karya Uji Unggulan"', false);

        $oldPath = $artwork->image_path;
        $this->put(route('admin.artworks.update', $artwork), [
            'title' => 'Karya Uji Diperbarui',
            'artist_name' => 'Seniman Uji',
            'year' => 2026,
            'category' => 'Seni Patung',
            'description' => 'Deskripsi diperbarui.',
            'is_featured' => '1',
            'image' => $this->fakeImage('karya-baru.jpg'),
        ])->assertRedirect(route('admin.artworks.index'));

        $artwork->refresh();
        $this->assertSame('Karya Uji Diperbarui', $artwork->title);
        $this->assertTrue((bool) $artwork->is_featured);
        $this->assertNotSame($oldPath, $artwork->image_path);
        Storage::disk($disk)->assertMissing($oldPath);
        Storage::disk($disk)->assertExists($artwork->image_path);

        $newPath = $artwork->image_path;
        $this->delete(route('admin.artworks.destroy', $artwork))
            ->assertRedirect(route('admin.artworks.index'));
        $this->assertDatabaseMissing('artworks', ['id' => $artwork->id]);
        Storage::disk($disk)->assertMissing($newPath);
    }

    public function test_admin_can_create_and_sync_exhibition_artworks(): void
    {
        ['admin' => $admin] = $this->seedUsers();
        $this->actingAs($admin);

        $one = Artwork::factory()->create(['title' => 'Karya Pameran Satu']);
        $two = Artwork::factory()->create(['title' => 'Karya Pameran Dua']);

        $this->post(route('admin.exhibitions.store'), [
            'title' => 'Pameran Uji Kurasi',
            'start_date' => '2026-12-01',
            'end_date' => '2026-11-01',
            'location' => 'Galeri Utama',
            'description' => 'Deskripsi pameran uji.',
        ])->assertSessionHasErrors('end_date');

        $this->post(route('admin.exhibitions.store'), [
            'title' => 'Pameran Uji Kurasi',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-20',
            'location' => 'Galeri Utama',
            'description' => 'Deskripsi pameran uji.',
            'artworks' => [$one->id, $two->id],
        ])->assertRedirect(route('admin.exhibitions.index'));

        $exhibition = Exhibition::where('title', 'Pameran Uji Kurasi')->firstOrFail();
        $this->assertSame(2, $exhibition->artworks()->count());
        $this->assertTrue($exhibition->artworks()->whereKey($one->id)->exists());

        $this->put(route('admin.exhibitions.update', $exhibition), [
            'title' => 'Pameran Uji Diperbarui',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-20',
            'location' => 'Galeri Timur',
            'description' => 'Deskripsi diperbarui.',
            'artworks' => [$two->id],
        ])->assertRedirect(route('admin.exhibitions.index'));

        $this->assertSame(1, $exhibition->fresh()->artworks()->count());
        $this->assertTrue($exhibition->artworks()->whereKey($two->id)->exists());

        $this->delete(route('admin.exhibitions.destroy', $exhibition))
            ->assertRedirect(route('admin.exhibitions.index'));
        $this->assertDatabaseMissing('exhibitions', ['id' => $exhibition->id]);
        $this->assertDatabaseMissing('artwork_exhibition', ['exhibition_id' => $exhibition->id]);
    }

    public function test_admin_can_manage_content_settings_and_users_without_deleting_own_account(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        ['admin' => $admin, 'editor' => $editor] = $this->seedUsers();
        $this->actingAs($admin);

        $this->post(route('admin.posts.store'), [
            'title' => 'Berita Baru Admin',
            'body' => 'Isi berita baru.',
            'published_at' => now()->subHour()->format('Y-m-d\TH:i'),
            'image' => $this->fakeImage('berita-uji.jpg'),
        ])->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', ['title' => 'Berita Baru Admin']);

        $this->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Baru Admin',
            'body' => 'Isi pengumuman baru.',
            'published_at' => now()->subHour()->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseHas('announcements', ['title' => 'Pengumuman Baru Admin']);

        $this->post(route('admin.study-programs.store'), [
            'name' => 'Seni Tari Uji',
            'degree' => 'S.Sn.',
            'description' => 'Deskripsi program studi uji.',
        ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseHas('study_programs', ['name' => 'Seni Tari Uji']);

        $this->post(route('admin.facilities.store'), [
            'name' => 'Studio Uji',
            'description' => 'Deskripsi fasilitas uji.',
            'image' => $this->fakeImage('fasilitas-uji.jpg'),
        ])->assertRedirect(route('admin.facilities.index'));
        $facility = Facility::where('name', 'Studio Uji')->firstOrFail();
        Storage::disk($disk)->assertExists($facility->image_path);

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor-baru@isbn.ac.id',
            'role' => 'editor',
            'password' => 'sandi-uji-123',
            'password_confirmation' => 'sandi-uji-123',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'editor-baru@isbn.ac.id', 'role' => 'editor']);

        $this->put(route('admin.profile.update'), [
            'sambutan' => 'Sambutan hasil pembaruan.',
            'visi' => 'Visi hasil pembaruan.',
            'misi' => 'Misi hasil pembaruan.',
        ])->assertRedirect(route('admin.profile.index'));
        $this->assertSame('Visi hasil pembaruan.', Setting::where('key', 'visi')->value('value'));
        $this->get('/profil')->assertOk()->assertSeeText('Visi hasil pembaruan.');

        $this->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_admin_index_search_and_pagination_work_with_query_string(): void
    {
        Post::factory()->count(11)->create(['title' => 'Berita Halaman Uji']);
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->get(route('admin.posts.index', ['q' => 'Berita Halaman Uji']))
            ->assertOk()
            ->assertSee('page=2', false);

        $this->get(route('admin.posts.index', ['q' => 'Berita Halaman Uji', 'page' => 2]))
            ->assertOk()
            ->assertSeeText('Berita Halaman Uji')
            ->assertSee('page=1', false);
    }
}
