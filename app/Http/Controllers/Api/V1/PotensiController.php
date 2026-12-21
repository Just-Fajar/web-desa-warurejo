<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\PotensiDesaResource;
use App\Http\Responses\ApiResponse;
use App\Jobs\IncrementViewsJob;
use App\Models\PotensiDesa;
use Illuminate\Http\Request;

class PotensiController extends Controller
{
    /**
     * @OA\Get(
     *     path="/potensi",
     *     summary="Dapatkan daftar potensi desa",
     *     description="Mengembalikan daftar potensi desa (UMKM, pariwisata, pertanian, dsb) yang telah dipublikasikan dengan paginasi, pencarian, dan filter kategori.",
     *     tags={"Potensi Desa"},
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Cari potensi berdasarkan nama atau deskripsi",
     *         required=false,
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="kategori",
     *         in="query",
     *         description="Filter berdasarkan kategori potensi desa",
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
     *         description="Daftar potensi berhasil dimuat",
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
     * Display a listing of potensi
     */
    public function index(Request $request)
    {
        $query = PotensiDesa::published()
            ->orderBy('created_at', 'desc');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter by kategori
        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $potensi = $query->paginate($perPage);

        return ApiResponse::paginate($potensi, PotensiDesaResource::class);
    }

    /**
     * @OA\Get(
     *     path="/potensi/{slug}",
     *     summary="Dapatkan detail potensi desa berdasarkan slug",
     *     description="Mengembalikan detail lengkap satu potensi desa berdasarkan slug, serta memicu background job untuk menaikkan views counter.",
     *     tags={"Potensi Desa"},
     *
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         description="Slug unik potensi desa",
     *         required=true,
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Detail potensi desa berhasil dimuat",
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
     *         description="Potensi desa tidak ditemukan"
     *     )
     * )
     *
     * Display the specified potensi
     */
    public function show(string $slug)
    {
        $potensi = PotensiDesa::where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Increment views in background
        IncrementViewsJob::dispatch($potensi)->afterResponse();

        return ApiResponse::success(new PotensiDesaResource($potensi));
    }

    /**
     * @OA\Get(
     *     path="/potensi/featured",
     *     summary="Dapatkan daftar potensi desa pilihan/populer",
     *     description="Mengembalikan daftar potensi desa terpopuler berdasarkan jumlah kunjungan (views).",
     *     tags={"Potensi Desa"},
     *
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Batas jumlah data yang dikembalikan",
     *         required=false,
     *
     *         @OA\Schema(type="integer", default=6)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Daftar potensi pilihan berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     *
     * Get featured potensi
     */
    public function featured(Request $request)
    {
        $limit = $request->get('limit', 6);

        $potensi = PotensiDesa::published()
            ->orderBy('views', 'desc')
            ->limit($limit)
            ->get();

        return ApiResponse::success(PotensiDesaResource::collection($potensi));
    }
}
