<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\PotensiDesa;
use App\Models\PotensiDesaFoto;
use App\Services\ImageUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PotensiCrudTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::factory()->create();
    }

    // ==================== GUEST PROTECTION ====================

    public function test_guest_cannot_access_admin_potensi(): void
    {
        $response = $this->get(route('admin.potensi.index'));
        $response->assertRedirect(route('admin.login'));
    }

    // ==================== INDEX ====================

    public function test_admin_can_view_potensi_list(): void
    {
        $this->actingAs($this->admin, 'admin');
        PotensiDesa::factory()->count(3)->create();

        $response = $this->get(route('admin.potensi.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.potensi.index');
        $response->assertViewHas('potensi');
    }

    // ==================== CREATE ====================

    public function test_admin_can_view_create_potensi_form(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->get(route('admin.potensi.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.potensi.create');
    }

    public function test_admin_can_create_potensi(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $data = [
            'nama' => 'Potensi Test',
            'kategori' => 'pertanian',
            'deskripsi' => '<p>Deskripsi potensi lengkap</p>',
            'gambar' => UploadedFile::fake()->image('potensi.jpg'),
            'nama_pengelola' => 'Pak Tani',
            'whatsapp' => '081234567890',
            'status' => 'published',
        ];

        $response = $this->post(route('admin.potensi.store'), $data);

        $response->assertRedirect(route('admin.potensi.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('potensi_desa', [
            'nama' => 'Potensi Test',
            'slug' => 'potensi-test',
        ]);
    }

    // ==================== EDIT ====================

    public function test_admin_can_view_edit_potensi_form(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();

        $response = $this->get(route('admin.potensi.edit', $potensi));

        $response->assertStatus(200);
        $response->assertViewIs('admin.potensi.edit');
        $response->assertViewHas('potensi');
    }

    // ==================== UPDATE ====================

    public function test_admin_can_update_potensi(): void
    {
        $this->actingAs($this->admin, 'admin');

        $potensi = PotensiDesa::factory()->create(['nama' => 'Original Name']);

        $response = $this->put(route('admin.potensi.update', $potensi), [
            'nama' => 'Updated Name',
            'kategori' => $potensi->kategori ?? 'pertanian',
            'deskripsi' => $potensi->deskripsi,
            'nama_pengelola' => $potensi->nama_pengelola ?? 'Pak Admin',
            'whatsapp' => $potensi->whatsapp ?? '081234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.potensi.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('potensi_desa', [
            'id' => $potensi->id,
            'nama' => 'Updated Name',
        ]);
    }

    // ==================== DELETE ====================

    public function test_admin_can_delete_potensi(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();

        $response = $this->delete(route('admin.potensi.destroy', $potensi));

        $response->assertRedirect(route('admin.potensi.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('potensi_desa', ['id' => $potensi->id]);
    }

    public function test_admin_can_bulk_delete_potensi(): void
    {
        $this->actingAs($this->admin, 'admin');

        $potensi1 = PotensiDesa::factory()->create();
        $potensi2 = PotensiDesa::factory()->create();
        $potensi3 = PotensiDesa::factory()->create();

        $response = $this->postJson(route('admin.potensi.bulk-delete'), [
            'ids' => [$potensi1->id, $potensi2->id],
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $this->assertDatabaseMissing('potensi_desa', ['id' => $potensi1->id]);
        $this->assertDatabaseMissing('potensi_desa', ['id' => $potensi2->id]);
        $this->assertDatabaseHas('potensi_desa', ['id' => $potensi3->id]);
    }

    // ==================== VALIDATION ====================

    public function test_potensi_validation_requires_nama(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.potensi.store'), [
            'deskripsi' => 'Test deskripsi',
            'kategori' => 'pertanian',
            'nama_pengelola' => 'Pak Admin',
            'whatsapp' => '081234567890',
            'status' => 'draft',
        ]);

        $response->assertSessionHasErrors('nama');
    }

    public function test_potensi_validation_requires_deskripsi(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.potensi.store'), [
            'nama' => 'Test Potensi',
            'kategori' => 'pertanian',
            'nama_pengelola' => 'Pak Admin',
            'whatsapp' => '081234567890',
            'status' => 'draft',
        ]);

        $response->assertSessionHasErrors('deskripsi');
    }

    // ==================== SLUG ====================

    public function test_slug_is_auto_generated_from_nama(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $data = [
            'nama' => 'Potensi Wisata Alam',
            'kategori' => 'wisata',
            'deskripsi' => '<p>Deskripsi</p>',
            'gambar' => UploadedFile::fake()->image('potensi.jpg'),
            'nama_pengelola' => 'Pak Wisata',
            'whatsapp' => '081234567890',
            'status' => 'published',
        ];

        $this->post(route('admin.potensi.store'), $data);

        $this->assertDatabaseHas('potensi_desa', [
            'nama' => 'Potensi Wisata Alam',
            'slug' => 'potensi-wisata-alam',
        ]);
    }

    // ==================== PUBLIC ====================

    public function test_only_published_potensi_shown_on_public_page(): void
    {
        $active = PotensiDesa::factory()->active()->create();
        $inactive = PotensiDesa::factory()->inactive()->create();

        $response = $this->get(route('potensi.index'));

        $response->assertSee($active->nama);
        $response->assertDontSee($inactive->nama);
    }

    /**
     * Test admin can view potensi show page
     */
    public function test_admin_can_view_potensi_show_page(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();

        $response = $this->get(route('admin.potensi.show', $potensi));

        $response->assertStatus(200);
        $response->assertViewIs('admin.potensi.show');
        $response->assertViewHas('potensi');
    }

    /**
     * Test admin can view edit page with loaded photo galeri
     */
    public function test_admin_can_view_edit_page_with_photos(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();
        PotensiDesaFoto::create([
            'potensi_desa_id' => $potensi->id,
            'foto' => 'foto.jpg',
            'urutan' => 1,
        ]);

        $response = $this->get(route('admin.potensi.edit', $potensi));

        $response->assertStatus(200);
        $response->assertViewIs('admin.potensi.edit');
        $response->assertViewHas('potensi');
    }

    /**
     * Test admin can update potensi with new image & new gallery photos
     */
    public function test_admin_can_update_potensi_with_new_images(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create(['gambar' => 'old.jpg']);

        $response = $this->put(route('admin.potensi.update', $potensi), [
            'nama' => 'Updated Potensi',
            'kategori' => 'pertanian',
            'deskripsi' => '<p>Updated deskripsi</p>',
            'gambar' => UploadedFile::fake()->image('new.jpg'),
            'foto_galeri' => [
                UploadedFile::fake()->image('galeri1.jpg'),
                UploadedFile::fake()->image('galeri2.jpg'),
            ],
            'nama_pengelola' => 'Pak Tani',
            'whatsapp' => '81234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.potensi.index'));
        $this->assertDatabaseHas('potensi_desa', [
            'id' => $potensi->id,
            'nama' => 'Updated Potensi',
        ]);
        $this->assertCount(2, $potensi->fresh()->fotoGaleri);
    }

    /**
     * Test bulk delete requires ids
     */
    public function test_admin_bulk_delete_potensi_requires_ids(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->postJson(route('admin.potensi.bulk-delete'), ['ids' => []]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Tidak ada potensi yang dipilih.',
        ]);
        $response->assertJsonStructure(['errors']);
    }

    public function test_admin_bulk_delete_potensi_rejects_invalid_ids(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();

        foreach (['bukan-array', ['abc'], [$potensi->id, $potensi->id]] as $invalidIds) {
            $response = $this->postJson(route('admin.potensi.bulk-delete'), ['ids' => $invalidIds]);

            $response->assertStatus(422)
                ->assertJson(['success' => false])
                ->assertJsonStructure(['message', 'errors']);
        }

        $this->assertDatabaseHas('potensi_desa', ['id' => $potensi->id]);
    }

    public function test_admin_bulk_delete_potensi_reports_actual_deleted_count(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();

        $response = $this->postJson(route('admin.potensi.bulk-delete'), [
            'ids' => [$potensi->id, 999999],
        ]);

        $response->assertOk()->assertJson([
            'success' => true,
            'message' => '1 potensi berhasil dihapus.',
        ]);
    }

    /**
     * Test admin can delete single gallery photo
     */
    public function test_admin_can_delete_single_galeri_foto(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();
        $foto = PotensiDesaFoto::create([
            'potensi_desa_id' => $potensi->id,
            'foto' => 'foto.jpg',
            'urutan' => 1,
        ]);

        $response = $this->delete(route('admin.potensi.foto.delete', $foto->id));

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $this->assertDatabaseMissing('potensi_desa_foto', ['id' => $foto->id]);
    }

    /**
     * Test store exception handles gracefully
     */
    public function test_store_exception_handles_gracefully(): void
    {
        $this->actingAs($this->admin, 'admin');

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('upload')->andThrow(new \Exception('Upload error'));
        });

        Log::spy();
        $response = $this->post(route('admin.potensi.store'), [
            'nama' => 'Potensi Error',
            'kategori' => 'pertanian',
            'deskripsi' => 'Deskripsi',
            'gambar' => UploadedFile::fake()->image('potensi.jpg'),
            'nama_pengelola' => 'Pak Tani',
            'whatsapp' => '81234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Terjadi kesalahan saat menambahkan potensi. Silakan coba lagi.');
        Log::shouldHaveReceived('error')->once();
    }

    /**
     * Test update exception handles gracefully
     */
    public function test_update_exception_handles_gracefully(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('delete')->zeroOrMoreTimes()->andReturn(true);
            $mock->shouldReceive('upload')->andThrow(new \Exception('Upload error'));
        });

        Log::spy();
        $response = $this->put(route('admin.potensi.update', $potensi), [
            'nama' => 'Updated Potensi',
            'kategori' => 'pertanian',
            'deskripsi' => 'Deskripsi',
            'gambar' => UploadedFile::fake()->image('potensi.jpg'),
            'nama_pengelola' => 'Pak Tani',
            'whatsapp' => '81234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Terjadi kesalahan saat memperbarui potensi. Silakan coba lagi.');
        Log::shouldHaveReceived('error')->once();
    }

    /**
     * Test destroy exception handles gracefully
     */
    public function test_destroy_exception_handles_gracefully(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create(['gambar' => 'potensi.jpg']);

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('delete')->andThrow(new \Exception('Delete error'));
        });

        Log::spy();
        $response = $this->delete(route('admin.potensi.destroy', $potensi));

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Terjadi kesalahan saat menghapus potensi. Silakan coba lagi.');
        Log::shouldHaveReceived('error')->once();
    }

    /**
     * Test delete photo exception handles gracefully
     */
    public function test_delete_foto_exception_handles_gracefully(): void
    {
        $this->actingAs($this->admin, 'admin');

        Log::spy();
        // Delete a non-existent ID to trigger Exception
        $response = $this->deleteJson(route('admin.potensi.foto.delete', 9999));

        $response->assertStatus(500);
        $response->assertJson([
            'success' => false,
            'message' => 'Gagal menghapus foto. Silakan coba lagi.',
        ]);
        $this->assertStringNotContainsString('PotensiDesaFoto', $response->json('message'));
        Log::shouldHaveReceived('error')->once();
    }

    /**
     * Test bulk delete exception handles gracefully
     */
    public function test_bulk_delete_exception_handles_gracefully(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create(['gambar' => 'potensi.jpg']);

        $this->mock(ImageUploadService::class, function ($mock) {
            $mock->shouldReceive('delete')->andThrow(new \Exception('Delete error'));
        });

        Log::spy();
        $response = $this->postJson(route('admin.potensi.bulk-delete'), ['ids' => [$potensi->id]]);

        $response->assertStatus(500);
        $response->assertJson([
            'success' => false,
            'message' => 'Terjadi kesalahan saat menghapus potensi terpilih. Silakan coba lagi.',
        ]);
        $this->assertStringNotContainsString('Delete error', $response->json('message'));
        Log::shouldHaveReceived('error')->once();
    }

    // ==================== HTML SANITIZATION (XSS PROTECTION) ====================

    public function test_store_sanitizes_xss_payload_in_deskripsi(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $payload = '<script>alert(1)</script><iframe src="https://evil.test"></iframe>'
            .'<img src="x" onerror="alert(1)"><a href="javascript:alert(1)">klik</a>'
            .'<p>Konten aman</p>';

        $response = $this->post(route('admin.potensi.store'), [
            'nama' => 'Potensi Aman',
            'kategori' => 'umkm',
            'deskripsi' => $payload,
            'gambar' => UploadedFile::fake()->image('potensi.jpg'),
            'nama_pengelola' => 'Pak UMKM',
            'whatsapp' => '081234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.potensi.index'));

        $potensi = PotensiDesa::where('slug', 'potensi-aman')->firstOrFail();

        $this->assertStringNotContainsString('<script', $potensi->deskripsi);
        $this->assertStringNotContainsString('<iframe', $potensi->deskripsi);
        $this->assertStringNotContainsString('onerror=', $potensi->deskripsi);
        $this->assertStringNotContainsString('javascript:', $potensi->deskripsi);
        $this->assertStringContainsString('<p>Konten aman</p>', $potensi->deskripsi);

        $publicResponse = $this->get(route('potensi.show', $potensi->slug));
        $publicResponse->assertOk();
        $publicResponse->assertDontSee('<script>alert(1)</script>', false);
        $publicResponse->assertDontSee('<iframe', false);
        $publicResponse->assertDontSee('onerror="alert(1)"', false);
        $publicResponse->assertDontSee('javascript:alert(1)', false);
        $publicResponse->assertSee('<p>Konten aman</p>', false);

        $adminResponse = $this->get(route('admin.potensi.show', $potensi));
        $adminResponse->assertOk();
        $adminResponse->assertDontSee('<script>alert(1)</script>', false);
        $adminResponse->assertDontSee('onerror="alert(1)"', false);
    }

    public function test_update_sanitizes_xss_payload_in_deskripsi(): void
    {
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create(['deskripsi' => '<p>Awal</p>']);

        $payload = '<script>alert(2)</script><p onclick="steal()">Diperbarui</p>';

        $response = $this->put(route('admin.potensi.update', $potensi), [
            'nama' => $potensi->nama,
            'kategori' => $potensi->kategori,
            'deskripsi' => $payload,
            'nama_pengelola' => $potensi->nama_pengelola ?: 'Pak Admin',
            'whatsapp' => $potensi->whatsapp ?: '081234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.potensi.index'));

        $potensi->refresh();
        $this->assertStringNotContainsString('<script', $potensi->deskripsi);
        $this->assertStringNotContainsString('onclick=', $potensi->deskripsi);
        $this->assertStringContainsString('Diperbarui', $potensi->deskripsi);
    }

    public function test_store_preserves_safe_rich_text_html_in_deskripsi(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $safeHtml = '<p>Produk <strong>unggulan</strong> desa</p><ul><li>Item 1</li><li>Item 2</li></ul>';

        $response = $this->post(route('admin.potensi.store'), [
            'nama' => 'Potensi Rich Text',
            'kategori' => 'pertanian',
            'deskripsi' => $safeHtml,
            'gambar' => UploadedFile::fake()->image('potensi.jpg'),
            'nama_pengelola' => 'Pak Tani',
            'whatsapp' => '081234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.potensi.index'));

        $potensi = PotensiDesa::where('slug', 'potensi-rich-text')->firstOrFail();
        $this->assertSame($safeHtml, $potensi->deskripsi);
    }

    public function test_store_adds_noopener_noreferrer_to_blank_target_links(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.potensi.store'), [
            'nama' => 'Potensi Tautan',
            'kategori' => 'wisata',
            'deskripsi' => '<p><a href="https://example.com" target="_blank">Kunjungi</a></p>',
            'gambar' => UploadedFile::fake()->image('potensi.jpg'),
            'nama_pengelola' => 'Pak Wisata',
            'whatsapp' => '081234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.potensi.index'));

        $potensi = PotensiDesa::where('slug', 'potensi-tautan')->firstOrFail();
        $this->assertStringContainsString('rel="noopener noreferrer"', $potensi->deskripsi);
    }

    // ==================== FOTO GALERI WEBP & THUMBNAIL ====================

    public function test_store_uploads_foto_galeri_as_webp_with_thumbnail(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.potensi.store'), [
            'nama' => 'Potensi Galeri WebP',
            'kategori' => 'wisata',
            'deskripsi' => '<p>Deskripsi</p>',
            'gambar' => UploadedFile::fake()->image('utama.jpg', 800, 600),
            'foto_galeri' => [
                UploadedFile::fake()->image('galeri1.png', 800, 600),
            ],
            'nama_pengelola' => 'Pak Wisata',
            'whatsapp' => '081234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.potensi.index'));

        $potensi = PotensiDesa::where('slug', 'potensi-galeri-webp')->firstOrFail();
        $foto = $potensi->fotoGaleri()->firstOrFail();

        $this->assertStringStartsWith('potensi/galeri/', $foto->foto);
        $this->assertStringEndsWith('.webp', $foto->foto);
        Storage::disk('public')->assertExists($foto->foto);
        Storage::disk('public')->assertExists('thumbnails/potensi/galeri/'.basename($foto->foto));
    }

    public function test_update_uploads_new_foto_galeri_as_webp_with_thumbnail(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');
        $potensi = PotensiDesa::factory()->create();

        $response = $this->put(route('admin.potensi.update', $potensi), [
            'nama' => $potensi->nama,
            'kategori' => $potensi->kategori,
            'deskripsi' => '<p>Deskripsi update</p>',
            'foto_galeri' => [
                UploadedFile::fake()->image('galeri-baru.jpg', 800, 600),
            ],
            'nama_pengelola' => $potensi->nama_pengelola ?: 'Pak Admin',
            'whatsapp' => $potensi->whatsapp ?: '081234567890',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.potensi.index'));

        $foto = $potensi->fotoGaleri()->firstOrFail();

        $this->assertStringStartsWith('potensi/galeri/', $foto->foto);
        $this->assertStringEndsWith('.webp', $foto->foto);
        Storage::disk('public')->assertExists($foto->foto);
        Storage::disk('public')->assertExists('thumbnails/potensi/galeri/'.basename($foto->foto));
    }

    public function test_destroy_deletes_foto_galeri_and_thumbnail(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        Storage::disk('public')->put('potensi/galeri/item.webp', 'image');
        Storage::disk('public')->put('thumbnails/potensi/galeri/item.webp', 'thumb');

        $potensi = PotensiDesa::factory()->create();
        $potensi->fotoGaleri()->create([
            'foto' => 'potensi/galeri/item.webp',
            'urutan' => 1,
        ]);

        $response = $this->delete(route('admin.potensi.destroy', $potensi));

        $response->assertRedirect(route('admin.potensi.index'));
        Storage::disk('public')->assertMissing('potensi/galeri/item.webp');
        Storage::disk('public')->assertMissing('thumbnails/potensi/galeri/item.webp');
    }

    public function test_delete_foto_deletes_foto_galeri_and_thumbnail(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        Storage::disk('public')->put('potensi/galeri/single.webp', 'image');
        Storage::disk('public')->put('thumbnails/potensi/galeri/single.webp', 'thumb');

        $potensi = PotensiDesa::factory()->create();
        $foto = $potensi->fotoGaleri()->create([
            'foto' => 'potensi/galeri/single.webp',
            'urutan' => 1,
        ]);

        $response = $this->deleteJson(route('admin.potensi.foto.delete', $foto->id));

        $response->assertOk()->assertJson(['success' => true]);
        Storage::disk('public')->assertMissing('potensi/galeri/single.webp');
        Storage::disk('public')->assertMissing('thumbnails/potensi/galeri/single.webp');
    }

    public function test_bulk_delete_deletes_foto_galeri_and_thumbnail(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        Storage::disk('public')->put('potensi/galeri/bulk.webp', 'image');
        Storage::disk('public')->put('thumbnails/potensi/galeri/bulk.webp', 'thumb');

        $potensi = PotensiDesa::factory()->create();
        $potensi->fotoGaleri()->create([
            'foto' => 'potensi/galeri/bulk.webp',
            'urutan' => 1,
        ]);

        $response = $this->postJson(route('admin.potensi.bulk-delete'), [
            'ids' => [$potensi->id],
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        Storage::disk('public')->assertMissing('potensi/galeri/bulk.webp');
        Storage::disk('public')->assertMissing('thumbnails/potensi/galeri/bulk.webp');
    }
}
