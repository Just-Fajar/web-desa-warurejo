<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\GaleriResource;
use App\Http\Responses\ApiResponse;
use App\Jobs\IncrementViewsJob;
use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    /**
     * @OA\Get(
     *     path="/galeri",
     *     summary="Dapatkan daftar galeri foto/kegiatan desa",
     *     description="Mengembalikan daftar galeri kegiatan desa yang dipublikasikan dengan paginasi, pencarian judul/deskripsi, dan filter kategori.",
     *     tags={"Galeri"},
     *
     *     @OA\Parameter(
     *         name="kategori",
     *         in="query",
     *         description="Filter berdasarkan kategori galeri",
     *         required=false,
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Cari galeri berdasarkan judul atau deskripsi",
     *         required=false,
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Jumlah item per halaman",
     *         required=false,
     *
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Daftar galeri berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object")),
     *             @OA\Property(property="meta", type="object"),
     *             @OA\Property(property="links", type="object")
     *         )
     *     )
     * )
     *
     * Display a listing of galeri
     */
    public function index(Request $request)
    {
        $query = Galeri::with('images')
            ->published()
            ->orderBy('tanggal', 'desc');

        // Filter by kategori
        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $galeri = $query->paginate($perPage);

        return ApiResponse::paginate($galeri, GaleriResource::class);
    }

    /**
     * @OA\Get(
     *     path="/galeri/{id}",
     *     summary="Dapatkan detail galeri berdasarkan ID",
     *     description="Mengembalikan detail lengkap satu item galeri (termasuk kumpulan gambar di dalamnya) berdasarkan ID, serta memicu background job untuk menaikkan views counter.",
     *     tags={"Galeri"},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID unik galeri",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Detail galeri berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Galeri tidak ditemukan"
     *     )
     * )
     *
     * Display the specified galeri
     */
    public function show(int $id)
    {
        $galeri = Galeri::with('images')
            ->published()
            ->findOrFail($id);

        // Increment views in background
        IncrementViewsJob::dispatch($galeri)->afterResponse();

        return ApiResponse::success(new GaleriResource($galeri));
    }

    /**
     * @OA\Get(
     *     path="/galeri/latest",
     *     summary="Dapatkan galeri kegiatan desa terbaru",
     *     description="Mengembalikan beberapa galeri teranyar yang baru saja dipublikasikan berdasarkan tanggal.",
     *     tags={"Galeri"},
     *
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Batas jumlah data galeri yang dikembalikan",
     *         required=false,
     *
     *         @OA\Schema(type="integer", default=6)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Daftar galeri terbaru berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     *
     * Get latest galeri
     */
    public function latest(Request $request)
    {
        $limit = $request->get('limit', 6);

        $galeri = Galeri::with('images')
            ->published()
            ->orderBy('tanggal', 'desc')
            ->limit($limit)
            ->get();

        return ApiResponse::success(GaleriResource::collection($galeri));
    }

    /**
     * @OA\Get(
     *     path="/galeri/categories",
     *     summary="Dapatkan semua kategori unik galeri",
     *     description="Mengembalikan daftar string nama-nama kategori unik yang digunakan pada galeri yang sudah diterbitkan.",
     *     tags={"Galeri"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Daftar kategori berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="string", example="Kegiatan Desa"))
     *         )
     *     )
     * )
     *
     * Get galeri categories
     */
    public function categories()
    {
        $categories = Galeri::select('kategori')
            ->published()
            ->groupBy('kategori')
            ->get()
            ->pluck('kategori');

        return ApiResponse::success($categories);
    }
}
