<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Galeri;
use App\Services\ImageUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaleriCrudTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::factory()->create();
    }

    // ==================== GUEST PROTECTION ====================

    public function test_guest_cannot_access_admin_galeri(): void
    {
        $response = $this->get(route('admin.galeri.index'));
        $response->assertRedirect(route('admin.login'));
    }

    // ==================== INDEX ====================

    public function test_admin_can_view_galeri_list(): void
    {
        $this->actingAs($this->admin, 'admin');
        Galeri::factory()->count(5)->create();

        $response = $this->get(route('admin.galeri.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.galeri.index');
        $response->assertViewHas('galeri');
    }

    // ==================== CREATE ====================

    public function test_admin_can_view_create_galeri_form(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->get(route('admin.galeri.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.galeri.create');
    }

    public function test_admin_can_create_galeri_with_single_image(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $data = [
            'judul' => 'Galeri Test',
            'deskripsi' => 'Deskripsi galeri test',
            'kategori' => 'kegiatan',
            'images' => [
                UploadedFile::fake()->image('galeri.jpg', 1920, 1080),
            ],
            'status' => 'published',
            'tanggal' => now()->format('Y-m-d'),
        ];

        $response = $this->post(route('admin.galeri.store'), $data);

        $response->assertRedirect(route('admin.galeri.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('galeri', [
            'judul' => 'Galeri Test',
            'kategori' => 'kegiatan',
        ]);
    }

    public function test_admin_can_create_galeri_with_multiple_images(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $data = [
            'judul' => 'Galeri Multiple',
            'deskripsi' => 'Test multiple images',
            'kategori' => 'pembangunan',
            'images' => [
                UploadedFile::fake()->image('img1.jpg'),
                UploadedFile::fake()->image('img2.jpg'),
                UploadedFile::fake()->image('img3.jpg'),
            ],
            'status' => 'published',
            'tanggal' => now()->format('Y-m-d'),
        ];

        $response = $this->post(route('admin.galeri.store'), $data);

        $response->assertRedirect(route('admin.galeri.index'));

        $galeri = Galeri::first();
        $this->assertNotNull($galeri);
        $this->assertEquals('Galeri Multiple', $galeri->judul);
    }

    // ==================== UPDATE ====================

    public function test_admin_can_update_galeri(): void
    {
        $this->actingAs($this->admin, 'admin');

        $galeri = Galeri::factory()->create(['judul' => 'Original Title']);

        $response = $this->put(route('admin.galeri.update', $galeri), [
            'judul' => 'Updated Title',
            'deskripsi' => 'Updated description',
            'kategori' => $galeri->kategori,
            'status' => 'published',
            'tanggal' => $galeri->tanggal->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('admin.galeri.index'));

        $this->assertDatabaseHas('galeri', [
            'id' => $galeri->id,
            'judul' => 'Updated Title',
        ]);
    }

    // ==================== DELETE ====================

    public function test_admin_can_delete_galeri(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();

        $response = $this->delete(route('admin.galeri.destroy', $galeri));

        $response->assertRedirect(route('admin.galeri.index'));
        $this->assertDatabaseMissing('galeri', ['id' => $galeri->id]);
    }

    public function test_admin_can_bulk_delete_galeri(): void
    {
        $this->actingAs($this->admin, 'admin');

        $galeri1 = Galeri::factory()->create();
        $galeri2 = Galeri::factory()->create();
        $galeri3 = Galeri::factory()->create();

        $response = $this->postJson(route('admin.galeri.bulk-delete'), [
            'ids' => [$galeri1->id, $galeri2->id],
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseMissing('galeri', ['id' => $galeri1->id]);
        $this->assertDatabaseMissing('galeri', ['id' => $galeri2->id]);
        $this->assertDatabaseHas('galeri', ['id' => $galeri3->id]);
    }

    // ==================== VALIDATION ====================

    public function test_galeri_validation_requires_judul(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.galeri.store'), [
            'deskripsi' => 'Test',
            'kategori' => 'kegiatan',
            'status' => 'draft',
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('judul');
    }

    public function test_galeri_validation_requires_kategori(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.galeri.store'), [
            'judul' => 'Test Galeri',
            'status' => 'draft',
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('kategori');
    }

    public function test_galeri_image_validation(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.galeri.store'), [
            'judul' => 'Test',
            'kategori' => 'kegiatan',
            'images' => [
                UploadedFile::fake()->create('document.pdf', 1000),
            ],
            'status' => 'draft',
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('images.0');
    }

    public function test_only_published_galeri_shown_on_public_page(): void
    {
        $active = Galeri::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);
        $inactive = Galeri::factory()->create([
            'status' => 'draft',
        ]);

        $response = $this->get(route('galeri.index'));

        $response->assertSee($active->judul);
        $response->assertDontSee($inactive->judul);
    }

    public function test_galeri_kategori_enum_validation(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.galeri.store'), [
            'judul' => 'Test',
            'kategori' => 'invalid_category',
            'status' => 'draft',
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('kategori');
    }

    /**
     * Test admin can view galeri show page
     */
    public function test_admin_can_view_galeri_show_page(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();

        $response = $this->get(route('admin.galeri.show', $galeri));

        $response->assertStatus(200);
        $response->assertViewIs('admin.galeri.show');
        $response->assertViewHas('galeri');
    }

    /**
     * Test admin can view galeri edit page
     */
    public function test_admin_can_view_galeri_edit_page(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();

        $response = $this->get(route('admin.galeri.edit', $galeri));

        $response->assertStatus(200);
        $response->assertViewIs('admin.galeri.edit');
        $response->assertViewHas('galeri');
    }

    /**
     * Test admin can update galeri with a new image
     */
    public function test_admin_can_update_galeri_with_new_image(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $galeri = Galeri::factory()->create([
            'gambar' => 'old_image.jpg',
        ]);

        $response = $this->put(route('admin.galeri.update', $galeri), [
            'judul' => 'Updated Title',
            'deskripsi' => 'Updated description',
            'kategori' => $galeri->kategori,
            'status' => 'published',
            'tanggal' => $galeri->tanggal->format('Y-m-d'),
            'images' => [UploadedFile::fake()->image('new_image.jpg')],
        ]);

        $response->assertRedirect(route('admin.galeri.index'));
        $this->assertDatabaseHas('galeri', [
            'id' => $galeri->id,
            'judul' => 'Updated Title',
        ]);
    }

    /**
     * Test bulk delete validation with empty ids
     */
    public function test_admin_bulk_delete_galeri_requires_ids(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->postJson(route('admin.galeri.bulk-delete'), ['ids' => []]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Tidak ada galeri yang dipilih.',
        ]);
        $response->assertJsonStructure(['errors']);
    }

    public function test_admin_bulk_delete_galeri_rejects_invalid_ids(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();

        foreach (['bukan-array', ['abc'], [$galeri->id, $galeri->id]] as $invalidIds) {
            $response = $this->postJson(route('admin.galeri.bulk-delete'), ['ids' => $invalidIds]);

            $response->assertStatus(422)
                ->assertJson(['success' => false])
                ->assertJsonStructure(['message', 'errors']);
        }

        $this->assertDatabaseHas('galeri', ['id' => $galeri->id]);
    }

    public function test_admin_bulk_delete_galeri_reports_actual_deleted_count(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();

        $response = $this->postJson(route('admin.galeri.bulk-delete'), [
            'ids' => [$galeri->id, 999999],
        ]);

        $response->assertOk()->assertJson([
            'success' => true,
            'message' => '1 galeri berhasil dihapus.',
        ]);
    }

    /**
     * Test store exception rollbacks database
     */
    public function test_store_exception_rolls_back(): void
    {
        $this->actingAs($this->admin, 'admin');

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('upload')->andThrow(new \Exception('Upload failed'));
        });

        $data = [
            'judul' => 'Galeri Exception',
            'deskripsi' => 'Deskripsi',
            'kategori' => 'kegiatan',
            'images' => [
                UploadedFile::fake()->image('galeri.jpg'),
            ],
            'status' => 'published',
            'tanggal' => now()->format('Y-m-d'),
        ];

        Log::spy();
        $response = $this->post(route('admin.galeri.store'), $data);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Terjadi kesalahan saat menambahkan galeri. Silakan coba lagi.');
        Log::shouldHaveReceived('error')->once();

        $this->assertDatabaseMissing('galeri', [
            'judul' => 'Galeri Exception',
        ]);
    }

    /**
     * Test update exception is handled
     */
    public function test_update_handles_exception(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('delete')->zeroOrMoreTimes()->andReturn(true);
            $mock->shouldReceive('upload')->andThrow(new \Exception('Upload failed'));
        });

        Log::spy();
        $response = $this->put(route('admin.galeri.update', $galeri), [
            'judul' => 'Updated Title',
            'kategori' => $galeri->kategori,
            'status' => 'published',
            'tanggal' => $galeri->tanggal->format('Y-m-d'),
            'images' => [UploadedFile::fake()->image('new_image.jpg')],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Terjadi kesalahan saat memperbarui galeri. Silakan coba lagi.');
        Log::shouldHaveReceived('error')->once();
    }

    /**
     * Test destroy exception is handled
     */
    public function test_destroy_handles_exception(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create(['gambar' => 'image.jpg']);

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('delete')->andThrow(new \Exception('Delete failed'));
        });

        Log::spy();
        $response = $this->delete(route('admin.galeri.destroy', $galeri));

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Terjadi kesalahan saat menghapus galeri. Silakan coba lagi.');
        Log::shouldHaveReceived('error')->once();
    }

    /**
     * Test bulk delete exception is handled
     */
    public function test_bulk_delete_handles_exception(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create(['gambar' => 'image.jpg']);

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('delete')->andThrow(new \Exception('Delete failed'));
        });

        Log::spy();
        $response = $this->postJson(route('admin.galeri.bulk-delete'), ['ids' => [$galeri->id]]);

        $response->assertStatus(500);
        $response->assertJson([
            'success' => false,
            'message' => 'Terjadi kesalahan saat menghapus galeri terpilih. Silakan coba lagi.',
        ]);
        $this->assertStringNotContainsString('Delete failed', $response->json('message'));
        Log::shouldHaveReceived('error')->once();
    }

    public function test_destroy_deletes_images_and_thumbnails(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        Storage::disk('public')->put('galeri/legacy.webp', 'legacy');
        Storage::disk('public')->put('thumbnails/galeri/legacy.webp', 'legacy-thumb');
        Storage::disk('public')->put('galeri/item.webp', 'item');
        Storage::disk('public')->put('thumbnails/galeri/item.webp', 'item-thumb');

        $galeri = Galeri::factory()->create(['gambar' => 'galeri/legacy.webp']);
        $galeri->images()->create(['image_path' => 'galeri/item.webp', 'urutan' => 1]);

        $response = $this->delete(route('admin.galeri.destroy', $galeri));

        $response->assertRedirect(route('admin.galeri.index'));
        Storage::disk('public')->assertMissing('galeri/legacy.webp');
        Storage::disk('public')->assertMissing('thumbnails/galeri/legacy.webp');
        Storage::disk('public')->assertMissing('galeri/item.webp');
        Storage::disk('public')->assertMissing('thumbnails/galeri/item.webp');
    }

    public function test_bulk_delete_deletes_images_and_thumbnails(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        Storage::disk('public')->put('galeri/legacy1.webp', 'legacy1');
        Storage::disk('public')->put('thumbnails/galeri/legacy1.webp', 'legacy1-thumb');
        Storage::disk('public')->put('galeri/item1.webp', 'item1');
        Storage::disk('public')->put('thumbnails/galeri/item1.webp', 'item1-thumb');

        $galeri = Galeri::factory()->create(['gambar' => 'galeri/legacy1.webp']);
        $galeri->images()->create(['image_path' => 'galeri/item1.webp', 'urutan' => 1]);

        $response = $this->postJson(route('admin.galeri.bulk-delete'), ['ids' => [$galeri->id]]);

        $response->assertOk()->assertJson(['success' => true]);
        Storage::disk('public')->assertMissing('galeri/legacy1.webp');
        Storage::disk('public')->assertMissing('thumbnails/galeri/legacy1.webp');
        Storage::disk('public')->assertMissing('galeri/item1.webp');
        Storage::disk('public')->assertMissing('thumbnails/galeri/item1.webp');
    }

    public function test_delete_foto_deletes_image_and_thumbnail(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        Storage::disk('public')->put('galeri/single.webp', 'single');
        Storage::disk('public')->put('thumbnails/galeri/single.webp', 'single-thumb');

        $galeri = Galeri::factory()->create();
        $foto = $galeri->images()->create(['image_path' => 'galeri/single.webp', 'urutan' => 1]);

        $response = $this->deleteJson(route('admin.galeri.foto.delete', $foto->id));

        $response->assertOk()->assertJson(['success' => true]);
        Storage::disk('public')->assertMissing('galeri/single.webp');
        Storage::disk('public')->assertMissing('thumbnails/galeri/single.webp');
    }

    public function test_store_galeri_clears_home_total_galeri_cache(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');
        Cache::put('home.galeri', collect(), 10800);
        Cache::put('home.total_galeri', 5, 10800);

        $response = $this->post(route('admin.galeri.store'), [
            'judul' => 'Galeri Cache Store',
            'deskripsi' => 'Deskripsi',
            'kategori' => Galeri::KATEGORI_KEGIATAN,
            'images' => [UploadedFile::fake()->image('galeri.jpg')],
            'status' => Galeri::STATUS_PUBLISHED,
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('admin.galeri.index'));
        $this->assertFalse(Cache::has('home.galeri'));
        $this->assertFalse(Cache::has('home.total_galeri'));
    }

    public function test_update_galeri_clears_home_total_galeri_cache(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();
        Cache::put('home.galeri', collect(), 10800);
        Cache::put('home.total_galeri', 5, 10800);

        $response = $this->put(route('admin.galeri.update', $galeri), [
            'judul' => 'Galeri Cache Update',
            'deskripsi' => 'Deskripsi',
            'kategori' => $galeri->kategori,
            'status' => Galeri::STATUS_PUBLISHED,
            'tanggal' => $galeri->tanggal->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('admin.galeri.index'));
        $this->assertFalse(Cache::has('home.galeri'));
        $this->assertFalse(Cache::has('home.total_galeri'));
    }

    public function test_destroy_galeri_clears_home_total_galeri_cache(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();
        Cache::put('home.galeri', collect(), 10800);
        Cache::put('home.total_galeri', 5, 10800);

        $response = $this->delete(route('admin.galeri.destroy', $galeri));

        $response->assertRedirect(route('admin.galeri.index'));
        $this->assertFalse(Cache::has('home.galeri'));
        $this->assertFalse(Cache::has('home.total_galeri'));
    }

    public function test_bulk_delete_galeri_clears_home_total_galeri_cache(): void
    {
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();
        Cache::put('home.galeri', collect(), 10800);
        Cache::put('home.total_galeri', 5, 10800);

        $response = $this->postJson(route('admin.galeri.bulk-delete'), [
            'ids' => [$galeri->id],
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertFalse(Cache::has('home.galeri'));
        $this->assertFalse(Cache::has('home.total_galeri'));
    }

    public function test_delete_foto_clears_home_total_galeri_cache(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');
        $galeri = Galeri::factory()->create();
        $foto = $galeri->images()->create(['image_path' => 'galeri/cache.webp', 'urutan' => 1]);
        Cache::put('home.galeri', collect(), 10800);
        Cache::put('home.total_galeri', 5, 10800);

        $response = $this->deleteJson(route('admin.galeri.foto.delete', $foto->id));

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertFalse(Cache::has('home.galeri'));
        $this->assertFalse(Cache::has('home.total_galeri'));
    }

    public function test_store_exception_preserves_galeri_cache(): void
    {
        $this->actingAs($this->admin, 'admin');
        Cache::put('home.galeri', collect(), 10800);
        Cache::put('home.total_galeri', 5, 10800);

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('upload')->andThrow(new \Exception('Upload failed'));
        });

        $this->post(route('admin.galeri.store'), [
            'judul' => 'Galeri Cache Exception',
            'deskripsi' => 'Deskripsi',
            'kategori' => Galeri::KATEGORI_KEGIATAN,
            'images' => [UploadedFile::fake()->image('galeri.jpg')],
            'status' => Galeri::STATUS_PUBLISHED,
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $this->assertTrue(Cache::has('home.galeri'));
        $this->assertTrue(Cache::has('home.total_galeri'));
    }
}
