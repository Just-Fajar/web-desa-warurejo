<?php

namespace App\Http\Middleware;

use App\Models\DailyVisitorStat;
use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Daftar sempit bot/crawler yang tidak dihitung sebagai pengunjung.
     *
     * @var array<int, string>
     */
    private const BOT_USER_AGENTS = [
        'googlebot',
        'bingbot',
        'yandexbot',
        'duckduckbot',
        'baiduspider',
        'slurp',
        'crawler',
        'spider',
    ];

    private const IPV4_MAPPED_IPV6_PREFIX = "\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\xff\xff";

    /**
     * Handle incoming request - Track visitor otomatis
     * Middleware ini OTOMATIS track semua visitor tanpa user action:
     * - Generate anonymous device fingerprint (SHA-256 hash)
     * - Simpan ke database dengan anonymized IP
     * - Update daily statistics (page_views SETIAP request, unique_visitors hanya baru)
     * - Deteksi section halaman untuk breakdown per-section
     * - Skip route admin dan asset files
     * - Silent fail: error tidak mengganggu user experience
     *
     * PENTING: page_views dihitung SETIAP halaman dibuka (termasuk refresh)
     *          unique_visitors dihitung per device per hari
     *
     * PRIVACY: Tidak simpan data personal, hanya hash anonymous
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip tracking untuk route admin, asset, utilitas sistem, dan bot eksplisit
        if ($this->shouldSkip($request)) {
            return $next($request);
        }

        try {
            // Generate device fingerprint (anonymous, tidak ada data personal)
            $fingerprint = $this->generateFingerprint($request);

            // Check jika sudah visit hari ini
            $today = now()->toDateString();

            $visitor = Visitor::where('device_fingerprint', '=', $fingerprint)
                ->where('visit_date', '=', $today)
                ->first();

            if (! $visitor) {
                // Visitor baru atau belum visit hari ini
                // Langsung create tanpa user interaction
                Visitor::create([
                    'ip_address' => $this->anonymizeIp($request->ip()), // IP di-anonymize
                    'user_agent' => $request->userAgent() ?? 'Unknown',
                    'device_fingerprint' => $fingerprint,
                    'visit_date' => $today,
                    'last_visit_at' => now(),
                    'page_url' => $request->fullUrl(),
                    'referer' => $request->header('referer'),
                ]);
                $this->updateDailyStats($today, true);
            } else {
                // Update last visit dan increment visit_count
                $visitor->increment('visit_count', 1, [
                    'last_visit_at' => now(),
                    'page_url' => $request->fullUrl(),
                ]);
                $this->updateDailyStats($today, false);
            }
        } catch (\Exception $e) {
            // Silent fail - tidak mengganggu user experience
            Log::error('Visitor tracking error: '.$e->getMessage());
        }

        // Lanjutkan request seperti biasa (user tidak tahu ada tracking)
        return $next($request);
    }

    /**
     * Generate anonymous device fingerprint untuk identify unique visitor
     * Kombinasi: IP + User-Agent + Accept-Language
     * Di-hash dengan SHA-256 (tidak bisa di-reverse)
     * TIDAK menyimpan data personal, hanya hash
     */
    private function generateFingerprint(Request $request): string
    {
        // Kombinasi IP + User-Agent + Accept-Language
        $data = ($request->ip() ?? 'unknown')
            .'|'.($request->userAgent() ?? 'unknown')
            .'|'.($request->header('Accept-Language') ?? 'unknown');

        // Hash SHA-256 (tidak bisa di-reverse engineer)
        return hash('sha256', $data);
    }

    /**
     * Tentukan apakah request harus dilewati dari pencatatan pengunjung.
     */
    private function shouldSkip(Request $request): bool
    {
        if ($request->is('admin/*', 'storage/*', 'build/*', 'up', 'robots.txt', 'sitemap.xml')) {
            return true;
        }

        return $this->isBot($request->userAgent());
    }

    /**
     * Deteksi bot/crawler umum dari User-Agent tanpa memblokir request normal/kosong.
     */
    private function isBot(?string $userAgent): bool
    {
        if ($userAgent === null || $userAgent === '') {
            return false;
        }

        $normalized = strtolower($userAgent);
        foreach (self::BOT_USER_AGENTS as $bot) {
            if (str_contains($normalized, $bot)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Anonymize IP address untuk privacy compliance (GDPR):
     * - IPv4 dimask /24 (contoh: 203.0.113.45 → 203.0.113.0)
     * - IPv4-mapped IPv6 dimask oktet terakhir (contoh: ::ffff:192.0.2.1 → ::ffff:192.0.2.0)
     * - IPv6 dimask /64 (contoh: 2001:db8:85a3:1234:5678:8a2e:370:7334 → 2001:db8:85a3:1234::)
     * - null atau string tidak valid fallback ke 0.0.0.0
     */
    private function anonymizeIp(?string $ip): string
    {
        if (! $ip || ! filter_var($ip, FILTER_VALIDATE_IP)) {
            return '0.0.0.0';
        }

        $packed = inet_pton($ip);
        if ($packed === false) {
            return '0.0.0.0';
        }

        if (strlen($packed) === 4) {
            $packed[3] = "\0";

            return inet_ntop($packed) ?: '0.0.0.0';
        }

        if (strlen($packed) === 16) {
            if (str_starts_with($packed, self::IPV4_MAPPED_IPV6_PREFIX)) {
                $packed[15] = "\0";

                return inet_ntop($packed) ?: '0.0.0.0';
            }

            $masked = substr($packed, 0, 8).str_repeat("\0", 8);

            return inet_ntop($masked) ?: '0.0.0.0';
        }

        return '0.0.0.0';
    }

    /**
     * Update daily visitor statistics
     */
    private function updateDailyStats(string $date, bool $isUnique): void
    {
        try {
            $stat = DailyVisitorStat::firstOrCreate(
                ['date' => $date],
                ['unique_visitors' => 0, 'page_views' => 0]
            );

            $stat->increment('page_views');
            if ($isUnique) {
                $stat->increment('unique_visitors');
            }
        } catch (\Exception $e) {
            Log::error('Daily stats update error: '.$e->getMessage());
        }
    }
}
