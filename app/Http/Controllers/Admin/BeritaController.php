<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BeritaRequest;
use App\Services\BeritaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BeritaController extends Controller
{
    protected $beritaService;

    /**
     * Constructor - Inject BeritaService
     * Controller untuk handle HTTP requests berita di admin panel
     */
    public function __construct(BeritaService $beritaService)
    {
        $this->beritaService = $beritaService;
    }

    /**
     * Tampilkan list semua berita dengan pagination
     * Route: GET /admin/berita
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        $berita = $this->beritaService->getPaginatedBerita(10, $filters);

        return view('admin.berita.index', compact('berita'));
    }

    /**
     * Tampilkan form create berita baru
     * Route: GET /admin/berita/create
     */
    public function create()
    {
        return view('admin.berita.create');
    }

    /**
     * Simpan berita baru ke database
     * - Validate input via BeritaRequest
     * - Set admin_id dari user yang login
     * - Clear cache homepage dan profil desa
     * Route: POST /admin/berita
     */
    public function store(BeritaRequest $request)
    {
        try {
            $data = $request->validated();
            $data['admin_id'] = auth()->guard('admin')->id();

            $this->beritaService->createBerita($data);

            return redirect()
                ->route('admin.berita.index')
                ->with('success', 'Berita berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan berita', ['exception' => $e]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan berita. Silakan coba lagi.');
        }
    }

    /**
     * Tampilkan detail berita (preview)
     * Route: GET /admin/berita/{id}
     */
    public function show($id)
    {
        $berita = $this->beritaService->getBeritaById($id);

        return view('admin.berita.show', compact('berita'));
    }

    /**
     * Tampilkan form edit berita
     * Route: GET /admin/berita/{id}/edit
     */
    public function edit($id)
    {
        $berita = $this->beritaService->getBeritaById($id);

        return view('admin.berita.edit', compact('berita'));
    }

    /**
     * Update berita yang sudah ada
     * - Validate input via BeritaRequest
     * - Handle image upload/delete di service layer
     * - Clear cache setelah update
     * Route: PUT /admin/berita/{id}
     */
    public function update(BeritaRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $this->beritaService->updateBerita($id, $data);

            return redirect()
                ->route('admin.berita.index')
                ->with('success', 'Berita berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui berita', ['id' => $id, 'exception' => $e]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui berita. Silakan coba lagi.');
        }
    }

    /**
     * Delete berita beserta gambarnya
     * Clear cache setelah delete
     * Route: DELETE /admin/berita/{id}
     */
    public function destroy($id)
    {
        try {
            $this->beritaService->deleteBerita($id);

            return redirect()
                ->route('admin.berita.index')
                ->with('success', 'Berita berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus berita', ['id' => $id, 'exception' => $e]);

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menghapus berita. Silakan coba lagi.');
        }
    }

    /**
     * Bulk delete multiple berita sekaligus
     * - Terima array ids dari request
     * - Delete satu per satu (include gambar)
     * - Return JSON response untuk AJAX
     * Route: POST /admin/berita/bulk-delete
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|distinct',
        ], [
            'ids.required' => 'Tidak ada berita yang dipilih.',
            'ids.array' => 'Format daftar ID tidak valid.',
            'ids.min' => 'Tidak ada berita yang dipilih.',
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

            $count = 0;
            foreach ($ids as $id) {
                $this->beritaService->deleteBerita((int) $id);
                $count++;
            }

            return response()->json([
                'success' => true,
                'message' => "{$count} berita berhasil dihapus.",
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus beberapa berita', ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus berita terpilih. Silakan coba lagi.',
            ], 500);
        }
    }
}
