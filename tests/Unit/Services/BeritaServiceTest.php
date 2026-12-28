<?php

namespace Tests\Unit\Services;

use App\Models\Admin;
use App\Models\Berita;
use App\Services\BeritaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BeritaServiceTest extends TestCase
{
    use RefreshDatabase;

    protected BeritaService $beritaService;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->beritaService = app(BeritaService::class);
        $this->admin = Admin::factory()->create();
    }

    /**
     * Test create berita generates slug automatically
     */
    public function test_create_berita_generates_slug_automatically(): void
    {
        $data = [
            'admin_id' => $this->admin->id,
            'judul' => 'Test Berita Slug',
            'konten' => 'Content here',
            'status' => 'draft',
        ];

        $berita = $this->beritaService->createBerita($data);

        $this->assertEquals('test-berita-slug', $berita->slug);
    }

    /**
     * Test create berita sanitizes HTML content
     */
    public function test_create_berita_sanitizes_html_content(): void
    {
        $data = [
            'admin_id' => $this->admin->id,
            'judul' => 'Test Sanitization',
            'konten' => '<p>Safe content</p><script>alert("xss")</script>',
            'status' => 'draft',
        ];

        $berita = $this->beritaService->createBerita($data);

        $this->assertStringNotContainsString('<script>', $berita->konten);
        $this->assertStringContainsString('<p>Safe content</p>', $berita->konten);
    }

    /**
     * Test create berita with image upload
     */
    public function test_create_berita_with_image_upload(): void
    {
        Storage::fake('public');

        $data = [
            'admin_id' => $this->admin->id,
            'judul' => 'Test With Image',
            'konten' => 'Content with image',
            'gambar_utama' => UploadedFile::fake()->image('test.jpg', 800, 600),
            'status' => 'draft',
        ];

        $berita = $this->beritaService->createBerita($data);

        $this->assertNotNull($berita->gambar_utama);
        $this->assertStringContainsString('berita/', $berita->gambar_utama);

        // Verify file was stored
        Storage::disk('public')->assertExists($berita->gambar_utama);
    }

    /**
     * Test update berita preserves existing data
     */
    public function test_update_berita_preserves_existing_data(): void
    {
        $berita = Berita::factory()->create([
            'admin_id' => $this->admin->id,
            'judul' => 'Original Title',
            'gambar_utama' => 'berita/original.jpg',
        ]);

        $updateData = [
            'judul' => 'Updated Title',
            'konten' => $berita->konten,
            'status' => $berita->status,
            // Not updating gambar_utama
        ];

        $updated = $this->beritaService->updateBerita($berita->id, $updateData);

        $this->assertEquals('Updated Title', $updated->judul);
        $this->assertEquals('berita/original.jpg', $updated->gambar_utama);
    }

    /**
     * Test update berita with new image replaces old image
     */
    public function test_update_berita_with_new_image_replaces_old_image(): void
    {
        Storage::fake('public');

        // Create berita with image
        Storage::disk('public')->put('berita/old-image.jpg', 'old content');

        $berita = Berita::factory()->create([
            'admin_id' => $this->admin->id,
            'gambar_utama' => 'berita/old-image.jpg',
        ]);

        $updateData = [
            'judul' => $berita->judul,
            'konten' => $berita->konten,
            'gambar_utama' => UploadedFile::fake()->image('new-image.jpg'),
            'status' => $berita->status,
        ];

        $updated = $this->beritaService->updateBerita($berita->id, $updateData);

        $this->assertNotEquals('berita/old-image.jpg', $updated->gambar_utama);

        // Old image should be deleted
        Storage::disk('public')->assertMissing('berita/old-image.jpg');

        // New image should exist
        Storage::disk('public')->assertExists($updated->gambar_utama);
    }

    /**
     * Test get published berita
     */
    public function test_get_published_berita(): void
    {
        Berita::factory()->published()->count(5)->create();
        Berita::factory()->draft()->count(3)->create();

        $published = $this->beritaService->getPublishedBerita(10);

        $this->assertCount(5, $published);

        foreach ($published as $berita) {
            $this->assertEquals('published', $berita->status);
        }
    }

    /**
     * Test search berita
     */
    public function test_search_berita(): void
    {
        Berita::factory()->published()->create([
            'judul' => 'Pembangunan Jalan Desa',
        ]);

        Berita::factory()->published()->create([
            'judul' => 'Kegiatan Posyandu',
        ]);

        $results = $this->beritaService->searchBerita('Pembangunan', 10);

        $this->assertCount(1, $results);
        $this->assertEquals('Pembangunan Jalan Desa', $results->first()->judul);
    }

    /**
     * Test find berita by slug
     */
    public function test_find_berita_by_slug(): void
    {
        $berita = Berita::factory()->published()->create([
            'slug' => 'test-berita-slug',
        ]);

        $found = $this->beritaService->getBeritaBySlug('test-berita-slug');

        $this->assertNotNull($found);
        $this->assertEquals($berita->id, $found->id);
    }

    /**
     * Test delete berita removes image
     */
    public function test_delete_berita_removes_image(): void
    {
        Storage::fake('public');

        // Create image file
        Storage::disk('public')->put('berita/test-image.jpg', 'test content');

        $berita = Berita::factory()->create([
            'admin_id' => $this->admin->id,
            'gambar_utama' => 'berita/test-image.jpg',
        ]);

        $this->beritaService->deleteBerita($berita->id);

        // Image should be deleted
        Storage::disk('public')->assertMissing('berita/test-image.jpg');

        // Berita should be deleted
        $this->assertDatabaseMissing('berita', ['id' => $berita->id]);
    }

    /**
     * Test get latest berita
     */
    public function test_get_latest_berita(): void
    {
        Berita::factory()->published()->count(3)->create();

        $latest = $this->beritaService->getLatestBerita(3);

        $this->assertCount(3, $latest);
    }

    public function test_create_berita_creates_single_thumbnail_matching_image_filename(): void
    {
        Storage::fake('public');

        $berita = $this->beritaService->createBerita([
            'admin_id' => $this->admin->id,
            'judul' => 'Test Single Thumbnail',
            'konten' => '<p>Konten</p>',
            'gambar_utama' => UploadedFile::fake()->image('cover.jpg', 800, 600),
            'status' => Berita::STATUS_PUBLISHED,
        ]);

        $expectedThumb = 'thumbnails/berita/'.basename($berita->gambar_utama);

        Storage::disk('public')->assertExists($berita->gambar_utama);
        Storage::disk('public')->assertExists($expectedThumb);
        $this->assertCount(1, Storage::disk('public')->allFiles('berita'));
        $this->assertSame([$expectedThumb], Storage::disk('public')->allFiles('thumbnails/berita'));
    }

    public function test_update_berita_with_new_image_deletes_old_thumbnail_and_keeps_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('berita/old-image.webp', 'old image');
        Storage::disk('public')->put('thumbnails/berita/old-image.webp', 'old thumb');

        $berita = Berita::factory()->create([
            'admin_id' => $this->admin->id,
            'gambar_utama' => 'berita/old-image.webp',
        ]);

        $updated = $this->beritaService->updateBerita($berita->id, [
            'judul' => $berita->judul,
            'konten' => $berita->konten,
            'gambar_utama' => UploadedFile::fake()->image('new-image.jpg', 800, 600),
            'status' => $berita->status,
        ]);

        $newThumb = 'thumbnails/berita/'.basename($updated->gambar_utama);

        Storage::disk('public')->assertMissing('berita/old-image.webp');
        Storage::disk('public')->assertMissing('thumbnails/berita/old-image.webp');
        Storage::disk('public')->assertExists($updated->gambar_utama);
        Storage::disk('public')->assertExists($newThumb);
        $this->assertSame([$newThumb], Storage::disk('public')->allFiles('thumbnails/berita'));
    }

    public function test_update_berita_remove_image_deletes_image_and_thumbnail(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('berita/old-image.webp', 'old image');
        Storage::disk('public')->put('thumbnails/berita/old-image.webp', 'old thumb');

        $berita = Berita::factory()->create([
            'admin_id' => $this->admin->id,
            'gambar_utama' => 'berita/old-image.webp',
        ]);

        $updated = $this->beritaService->updateBerita($berita->id, [
            'judul' => $berita->judul,
            'konten' => $berita->konten,
            'remove_image' => true,
            'status' => $berita->status,
        ]);

        $this->assertNull($updated->gambar_utama);
        Storage::disk('public')->assertMissing('berita/old-image.webp');
        Storage::disk('public')->assertMissing('thumbnails/berita/old-image.webp');
    }

    public function test_delete_berita_deletes_thumbnail_with_matching_filename(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('berita/test-image.webp', 'test image');
        Storage::disk('public')->put('thumbnails/berita/test-image.webp', 'test thumb');

        $berita = Berita::factory()->create([
            'admin_id' => $this->admin->id,
            'gambar_utama' => 'berita/test-image.webp',
        ]);

        $this->beritaService->deleteBerita($berita->id);

        Storage::disk('public')->assertMissing('berita/test-image.webp');
        Storage::disk('public')->assertMissing('thumbnails/berita/test-image.webp');
    }

    public function test_create_berita_clears_home_total_berita_cache(): void
    {
        Cache::put('home.total_berita', 10, 3600);
        Cache::put('home.latest_berita', collect(), 3600);

        $this->beritaService->createBerita([
            'admin_id' => $this->admin->id,
            'judul' => 'Berita Cache Create',
            'konten' => '<p>Konten</p>',
            'status' => Berita::STATUS_PUBLISHED,
        ]);

        $this->assertFalse(Cache::has('home.total_berita'));
        $this->assertFalse(Cache::has('home.latest_berita'));
    }

    public function test_update_berita_clears_home_total_berita_cache(): void
    {
        $berita = Berita::factory()->create([
            'admin_id' => $this->admin->id,
        ]);

        Cache::put('home.total_berita', 10, 3600);
        Cache::put('berita.'.$berita->id, $berita, 3600);

        $this->beritaService->updateBerita($berita->id, [
            'judul' => 'Berita Cache Update',
            'konten' => $berita->konten,
            'status' => $berita->status,
        ]);

        $this->assertFalse(Cache::has('home.total_berita'));
        $this->assertFalse(Cache::has('berita.'.$berita->id));
    }

    public function test_delete_berita_clears_home_total_berita_cache(): void
    {
        $berita = Berita::factory()->create([
            'admin_id' => $this->admin->id,
        ]);

        Cache::put('home.total_berita', 10, 3600);
        Cache::put('berita.'.$berita->id, $berita, 3600);

        $this->beritaService->deleteBerita($berita->id);

        $this->assertFalse(Cache::has('home.total_berita'));
        $this->assertFalse(Cache::has('berita.'.$berita->id));
    }
}
