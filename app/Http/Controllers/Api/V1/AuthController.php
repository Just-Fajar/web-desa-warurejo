<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * @OA\Post(
     *     path="/login",
     *     summary="Autentikasi admin dan dapatkan token API",
     *     description="Gunakan endpoint ini untuk login ke sistem admin menggunakan email dan password untuk mendapatkan token Bearer.",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"email", "password", "device_name"},
     *
     *             @OA\Property(property="email", type="string", format="email", example="admin@warurejo.desa.id"),
     *             @OA\Property(property="password", type="string", format="password", example="password"),
     *             @OA\Property(property="device_name", type="string", example="Chrome Browser")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Login berhasil",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Login successful"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="admin", type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="nama", type="string", example="Admin Warurejo"),
     *                     @OA\Property(property="email", type="string", example="admin@warurejo.desa.id"),
     *                     @OA\Property(property="username", type="string", example="admin@warurejo.desa.id")
     *                 ),
     *                 @OA\Property(property="token", type="string", example="1|abcdef123456..."),
     *                 @OA\Property(property="token_type", type="string", example="Bearer")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal atau kredensial salah"
     *     )
     * )
     *
     * Create API token for authentication
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (! $admin || ! Hash::check($request->password, $admin->password)) {
            return ApiResponse::error('The provided credentials are incorrect.', 422, [
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Create token with abilities
        $token = $admin->createToken($request->device_name, ['api:read', 'api:write'])->plainTextToken;

        return ApiResponse::success([
            'admin' => [
                'id' => $admin->id,
                'nama' => $admin->name,
                'email' => $admin->email,
                'username' => $admin->email,
            ],
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login successful');
    }

    /**
     * @OA\Post(
     *     path="/logout",
     *     summary="Logout dari sesi saat ini",
     *     description="Mencabut (revoke) token API yang sedang digunakan saat ini.",
     *     tags={"Authentication"},
     *     security={
     *         {"sanctum": {}}
     *     },
     *
     *     @OA\Response(
     *         response=200,
     *         description="Logout berhasil",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Logged out successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi"
     *     )
     * )
     *
     * Revoke current token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        // Revoke current token
        $request->user()->currentAccessToken()->delete();

        return ApiResponse::success(null, 'Logged out successfully');
    }

    /**
     * @OA\Post(
     *     path="/logout-all",
     *     summary="Logout dari semua sesi",
     *     description="Mencabut (revoke) semua token API milik admin yang terautentikasi.",
     *     tags={"Authentication"},
     *     security={
     *         {"sanctum": {}}
     *     },
     *
     *     @OA\Response(
     *         response=200,
     *         description="Semua sesi berhasil di-logout",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="All sessions logged out successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi"
     *     )
     * )
     *
     * Revoke all tokens
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logoutAll(Request $request)
    {
        // Revoke all tokens
        $request->user()->tokens()->delete();

        return ApiResponse::success(null, 'All sessions logged out successfully');
    }

    /**
     * @OA\Get(
     *     path="/me",
     *     summary="Dapatkan info admin terautentikasi",
     *     description="Mengembalikan detail informasi profil dari admin yang saat ini terautentikasi.",
     *     tags={"Authentication"},
     *     security={
     *         {"sanctum": {}}
     *     },
     *
     *     @OA\Response(
     *         response=200,
     *         description="Info admin berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="nama", type="string", example="Admin Warurejo"),
     *                 @OA\Property(property="email", type="string", example="admin@warurejo.desa.id"),
     *                 @OA\Property(property="username", type="string", example="admin@warurejo.desa.id"),
     *                 @OA\Property(property="foto", type="string", example="https://warurejo.desa.id/storage/avatars/admin.jpg"),
     *                 @OA\Property(property="created_at", type="string", format="date-time", example="2026-06-01T00:00:00Z")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi"
     *     )
     * )
     *
     * Get authenticated user info
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me(Request $request)
    {
        $admin = $request->user();

        return ApiResponse::success([
            'id' => $admin->id,
            'nama' => $admin->name,
            'email' => $admin->email,
            'username' => $admin->email,
            'foto' => $admin->avatar_url,
            'created_at' => $admin->created_at->toIso8601String(),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/tokens",
     *     summary="Daftar token API aktif",
     *     description="Mengembalikan seluruh daftar token API aktif yang dimiliki admin saat ini.",
     *     tags={"Authentication"},
     *     security={
     *         {"sanctum": {}}
     *     },
     *
     *     @OA\Response(
     *         response=200,
     *         description="Daftar token berhasil dimuat",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *
     *                 @OA\Items(
     *
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Chrome Browser"),
     *                     @OA\Property(property="abilities", type="array", @OA\Items(type="string", example="api:read")),
     *                     @OA\Property(property="last_used_at", type="string", format="date-time", nullable=true, example="2026-06-15T19:00:00Z"),
     *                     @OA\Property(property="created_at", type="string", format="date-time", example="2026-06-01T00:00:00Z")
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi"
     *     )
     * )
     *
     * List all active tokens
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function tokens(Request $request)
    {
        $tokens = $request->user()->tokens;

        return ApiResponse::success($tokens->map(function ($token) {
            return [
                'id' => $token->id,
                'name' => $token->name,
                'abilities' => $token->abilities,
                'last_used_at' => $token->last_used_at?->toIso8601String(),
                'created_at' => $token->created_at->toIso8601String(),
            ];
        }));
    }
}
