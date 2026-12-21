<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BeritaResource;
use App\Http\Responses\ApiResponse;
use App\Jobs\IncrementViewsJob;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * @OA\Get(
     *     path="/berita",
     *     summary="Dapatkan daftar berita desa",
     *     description="Mengembalikan daftar berita desa yang telah diterbitkan (published) dengan paginasi, pencarian judul/konten, dan filter rentang tanggal terbit.",
     *     tags={"Berita"},
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Cari berita berdasarkan judul atau konten",
     *         required=false,
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="from_date",
     *         in="query",
     *         description="Filter tanggal mulai terbit (YYYY-MM-DD)",
     *         required=false,
     *
     *         @OA\Schema(type="string", format="date")
     *     ),
     *
     *     @OA\Parameter(
     *         name="to_date",
     *         in="query",
     *         description="Filter tanggal akhir terbit (YYYY-MM-DD)",
     *         required=false,
     *
     *         @OA\Schema(type="string", format="date")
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
     *         description="Daftar berita berhasil dimuat",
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
     * Display a listing of berita
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = Berita::with('admin')
            ->where('status', 'published')
            ->orderBy('published_at', 'desc');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->has('from_date')) {
            $query->whereDate('published_at', '>=', $request->from_date);
        }
        if ($request->has('to_date')) {
            $query->whereDate('published_at', '<=', $request->to_date);
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $berita = $query->paginate($perPage);

        return ApiResponse::paginate($berita, BeritaResource::class);
    }

    /**
     * @OA\Get(
     *     path="/berita/{slug}",
     *     summary="Dapatkan detail berita desa berdasarkan slug",
     *     description="Mengembalikan detail lengkap satu berita berdasarkan slug, serta memicu background job untuk menaikkan views counter.",
     *     tags={"Berita"},
     *
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         description="Slug unik berita",
     *         required=true,
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Detail berita berhasil dimuat",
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
     *         description="Berita tidak ditemukan"
     *     )
     * )
     *
     * Display the specified berita
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $slug)
    {
        $berita = Berita::with('admin')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Increment views in background
        IncrementViewsJob::dispatch($berita)->afterResponse();

        return ApiResponse::success(new BeritaResource($berita));
    }

    /**
     * @OA\Get(
     *     path="/berita/latest",
     *     summary="Dapatkan daftar berita desa terbaru",
     *     description="Mengembalikan beberapa berita terbaru yang baru saja diterbitkan.",
     *     tags={"Berita"},
     *
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Batas jumlah berita yang dikembalikan",
     *         required=false,
     *
     *         @OA\Schema(type="integer", default=5)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Daftar berita terbaru berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     *
     * Get latest berita
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function latest(Request $request)
    {
        $limit = $request->get('limit', 5);

        $berita = Berita::with('admin')
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();

        return ApiResponse::success(BeritaResource::collection($berita));
    }

    /**
     * @OA\Get(
     *     path="/berita/popular",
     *     summary="Dapatkan daftar berita desa terpopuler",
     *     description="Mengembalikan berita yang memiliki jumlah tayang (views) terbanyak.",
     *     tags={"Berita"},
     *
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Batas jumlah berita terpopuler yang dikembalikan",
     *         required=false,
     *
     *         @OA\Schema(type="integer", default=5)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Daftar berita terpopuler berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     *
     * Get popular berita
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function popular(Request $request)
    {
        $limit = $request->get('limit', 5);

        $berita = Berita::with('admin')
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->limit($limit)
            ->get();

        return ApiResponse::success(BeritaResource::collection($berita));
    }
}
