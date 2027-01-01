<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PotensiRequest;
use App\Models\PotensiDesa;
use App\Models\PotensiDesaFoto;
use App\Services\HtmlSanitizerService;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PotensiController extends Controller
{
    protected $imageUploadService;

    protected $htmlSanitizer;

    /**
     * Constructor - Inject ImageUploadService dan HtmlSanitizerService
     * Controller untuk handle HTTP requests potensi desa di admin panel
     */
    public function __construct(
        ImageUploadService $imageUploadService,
        HtmlSanitizerService $htmlSanitizer
    ) {
        $this->imageUploadService = $imageUploadService;
        $this->htmlSanitizer = $htmlSanitizer;
    }

    /**
     * Tampilkan list semua potensi desa
     * Sort by created_at descending (terbaru dulu)
     * Route: GET /admin/potensi
     */
    public function index(Request $request)
    {
        $query = PotensiDesa::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $potensi = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.potensi.index', compact('potensi'));
    }

    /**
     * Tampilkan form create potensi baru
     * Route: GET /admin/potensi/create
     */
    public function create()
    {
        return view('admin.potensi.create');
    }

    /**
     * Simpan potensi baru ke database
     * - Auto-generate slug dari nama
     * - Handle status & published_at
     * - Upload gambar utama
     * - Upload foto galeri (multiple)
     * - Clear cache homepage
     * Route: POST /admin/potensi
     */
    public function store(PotensiRequest $request)
    {
        try {
            $data = $request->validated();

            // Sanitasi deskripsi rich-text di batas simpan untuk mencegah Stored XSS
            if (isset($data['deskripsi'])) {
                $data['deskripsi'] = $this->htmlSanitizer->sanitize($data['deskripsi']);
            }

            if ($data['status'] === 'published' && empty($data['published_at'])) {
                $data['published_at'] = now();
            } elseif ($data['status'] === 'draft') {
                $data['published_at'] = null;
            }

            // Handle image upload
            if ($request->hasFile('gambar')) {
                $data['gambar'] = $this->imageUploadService->upload(
                    $request->file('gambar'),
                    'potensi'
                );
            }

            // Remove foto_galeri from data before creating
            $fotoGaleri = $request->file('foto_galeri', []);
            unset($data['foto_galeri']);

            $potensi = PotensiDesa::create($data);

            // Handle foto galeri upload
            if (! empty($fotoGaleri)) {
                foreach ($fotoGaleri as $index => $file) {
                    $path = $this->imageUploadService->upload($file, 'potensi/galeri');
                    if ($path) {
                        PotensiDesaFoto::create([
                            'potensi_desa_id' => $potensi->id,
                            'foto' => $path,
                            'urutan' => $index + 1,
                        ]);
                    }
                }
            }

            // Clear cache
            Cache::forget('home.potensi');
            Cache::forget('home.total_potensi');
            Cache::forget('profil_desa');

            return redirect()
                ->route('admin.potensi.index')
                ->with('success', 'Potensi berhasil ditambahkan!');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan potensi', ['exception' => $e]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan potensi. Silakan coba lagi.');
        }
    }

    /**
     * Tampilkan detail potensi (preview)
     * Route: GET /admin/potensi/{id}
     */
    public function show(PotensiDesa $potensi)
    {
        $potensi->load('fotoGaleri');

        return view('admin.potensi.show', compact('potensi'));
    }

    /**
     * Tampilkan form edit potensi
     * Route: GET /admin/potensi/{id}/edit
     */
    public function edit(PotensiDesa $potensi)
    {
        $potensi->load('fotoGaleri');

        return view('admin.potensi.edit', compact('potensi'));
    }

    /**
     * Update potensi yang sudah ada
     * - Handle status & published_at
     * - Update slug jika nama berubah
     * - Jika ada gambar baru, delete lama lalu upload baru
     * - Handle foto galeri baru
     * - Clear cache setelah update
     * Route: PUT /admin/potensi/{id}
     */
    public function update(PotensiRequest $request, PotensiDesa $potensi)
    {
        try {
            $data = $request->validated();

            // Sanitasi deskripsi rich-text di batas simpan untuk mencegah Stored XSS
            if (isset($data['deskripsi'])) {
                $data['deskripsi'] = $this->htmlSanitizer->sanitize($data['deskripsi']);
            }

            // Handle status & published_at
            if ($data['status'] === 'published' && ! $potensi->published_at) {
                $data['published_at'] = now();
            } elseif ($data['status'] === 'draft') {
                $data['published_at'] = null;
            }

            if ($request->hasFile('gambar')) {
                // Delete old image
                if ($potensi->gambar) {
                    $this->imageUploadService->delete($potensi->gambar);
                }

                // Upload new image
                $data['gambar'] = $this->imageUploadService->upload(
                    $request->file('gambar'),
                    'potensi'
                );
            }

            // Remove foto_galeri from data before updating
            $fotoGaleri = $request->file('foto_galeri', []);
            unset($data['foto_galeri']);

            $potensi->update($data);

            // Handle foto galeri upload
            if (! empty($fotoGaleri)) {
                $maxUrutan = $potensi->fotoGaleri()->max('urutan') ?? 0;
                foreach ($fotoGaleri as $index => $file) {
                    $path = $this->imageUploadService->upload($file, 'potensi/galeri');
                    if ($path) {
                        PotensiDesaFoto::create([
                            'potensi_desa_id' => $potensi->id,
                            'foto' => $path,
                            'urutan' => $maxUrutan + $index + 1,
                        ]);
                    }
                }
            }

            // Clear cache
            Cache::forget('home.potensi');
            Cache::forget('home.total_potensi');
            Cache::forget('profil_desa');

            return redirect()
                ->route('admin.potensi.index')
                ->with('success', 'Potensi berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui potensi', ['id' => $potensi->id, 'exception' => $e]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui potensi. Silakan coba lagi.');
        }
    }

    /**
     * Delete potensi beserta gambar dan foto galeri dari storage
     * Clear cache setelah delete
     * Route: DELETE /admin/potensi/{id}
     */
    public function destroy(PotensiDesa $potensi)
    {
        try {
            // Delete main image
            if ($potensi->gambar) {
                $this->imageUploadService->delete($potensi->gambar);
            }

            // Delete gallery photos and thumbnails from storage
            foreach ($potensi->fotoGaleri as $foto) {
                $this->deleteFotoFile($foto->foto);
            }

            $potensi->delete();

            // Clear cache
            Cache::forget('home.potensi');
            Cache::forget('home.total_potensi');
            Cache::forget('profil_desa');

            return redirect()
                ->route('admin.potensi.index')
                ->with('success', 'Potensi berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus potensi', ['id' => $potensi->id, 'exception' => $e]);

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menghapus potensi. Silakan coba lagi.');
        }
    }

    /**
     * AJAX: Hapus satu foto galeri
     * Route: DELETE /admin/potensi/foto/{id}
     */
    public function deleteFoto($id)
    {
        try {
            $foto = PotensiDesaFoto::findOrFail($id);
            $this->deleteFotoFile($foto->foto);
            $foto->delete();
            // Clear cache
            Cache::forget('home.potensi');
            Cache::forget('home.total_potensi');
            Cache::forget('profil_desa');

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus foto potensi', ['id' => $id, 'exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus foto. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Bulk delete multiple potensi sekaligus
     * - Loop semua dan delete gambar + foto galeri dari storage
     * - Return JSON response untuk AJAX
     * Route: POST /admin/potensi/bulk-delete
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|distinct',
        ], [
            'ids.required' => 'Tidak ada potensi yang dipilih.',
            'ids.array' => 'Format daftar ID tidak valid.',
            'ids.min' => 'Tidak ada potensi yang dipilih.',
            'ids.*.integer' => 'Setiap ID harus berupa angka.',
            'ids.*.distinct' => 'Daftar ID tidak boleh duplikat.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $ids = $validator->validated()['ids'];

            $potensiList = PotensiDesa::with('fotoGaleri')->whereIn('id', $ids)->get();

            // Delete images & gallery photos
            foreach ($potensiList as $potensi) {
                if ($potensi->gambar) {
                    $this->imageUploadService->delete($potensi->gambar);
                }
                foreach ($potensi->fotoGaleri as $foto) {
                    $this->deleteFotoFile($foto->foto);
                }
            }

            // Delete records (cascade will handle foto)
            $deletedCount = PotensiDesa::whereIn('id', $ids)->delete();

            // Clear cache
            Cache::forget('home.potensi');
            Cache::forget('home.total_potensi');
            Cache::forget('profil_desa');

            return response()->json([
                'success' => true,
                'message' => "{$deletedCount} potensi berhasil dihapus.",
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus beberapa potensi', ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus potensi terpilih. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Hapus foto galeri potensi beserta thumbnail otomatis dari ImageUploadService.
     */
    private function deleteFotoFile(string $imagePath): void
    {
        $this->imageUploadService->delete($imagePath);
        $this->imageUploadService->delete('thumbnails/potensi/galeri/'.basename($imagePath));
    }
}
