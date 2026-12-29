<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Berita;
use App\Models\PotensiDesa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminFrontendAssetsTest extends TestCase
{
    use RefreshDatabase;

    private const ALPINE_CDN_URL = 'cdn.jsdelivr.net/npm/alpinejs';

    private const SWAL_CDN_URL = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::factory()->create();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function adminIndexRoutes(): array
    {
        return [
            'berita index' => ['admin.berita.index'],
            'galeri index' => ['admin.galeri.index'],
            'potensi index' => ['admin.potensi.index'],
            'publikasi index' => ['admin.publikasi.index'],
            'struktur organisasi index' => ['admin.struktur-organisasi.index'],
        ];
    }

    #[DataProvider('adminIndexRoutes')]
    public function test_admin_index_loads_alpine_without_cdn_and_sweetalert2_once_before_usage(string $routeName): void
    {
        $response = $this->actingAs($this->admin, 'admin')
            ->get(route($routeName));

        $response->assertOk();

        $html = $response->getContent();

        $this->assertStringNotContainsString(self::ALPINE_CDN_URL, $html);
        $this->assertSame(1, substr_count($html, self::SWAL_CDN_URL));
        $this->assertStringNotContainsString('console.log(', $html);

        $swalScriptPos = strpos($html, self::SWAL_CDN_URL);
        $swalUsagePos = strpos($html, 'Swal.fire(');

        $this->assertNotFalse($swalScriptPos);
        if ($swalUsagePos !== false) {
            $this->assertLessThan($swalUsagePos, $swalScriptPos);
        }
    }

    public function test_public_berita_and_potensi_detail_pages_have_no_console_log(): void
    {
        $berita = Berita::factory()->published()->create();
        $potensi = PotensiDesa::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $beritaResponse = $this->get(route('berita.show', $berita->slug));
        $beritaResponse->assertOk();
        $this->assertStringNotContainsString('console.log(', $beritaResponse->getContent());

        $potensiResponse = $this->get(route('potensi.show', $potensi->slug));
        $potensiResponse->assertOk();
        $this->assertStringNotContainsString('console.log(', $potensiResponse->getContent());
    }

    public function test_public_pengaduan_page_keeps_sweetalert2_script(): void
    {
        $response = $this->withSession(['success' => 'Pengaduan berhasil dikirim'])
            ->get(route('pengaduan.index'));

        $response->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), self::SWAL_CDN_URL));
    }
}

