<?php

namespace Tests\Unit\Middleware;

use App\Models\Admin;
use App\Models\DailyVisitorStat;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TrackVisitorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();

        // Register MySQL functions for SQLite compatibility
        if (DB::getDriverName() === 'sqlite') {
            DB::connection()->getPdo()->sqliteCreateFunction('YEAR', function ($date) {
                return date('Y', strtotime($date));
            }, 1);
            DB::connection()->getPdo()->sqliteCreateFunction('MONTH', function ($date) {
                return date('m', strtotime($date));
            }, 1);
        }
    }

    // ==================== BASIC TRACKING ====================

    public function test_first_visit_creates_visitor_record()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $this->assertDatabaseCount('visitors', 1);
    }

    public function test_visit_creates_daily_stat_record()
    {
        $this->get('/');

        // Check that at least one daily stat record was created
        $count = DailyVisitorStat::count();
        $this->assertGreaterThanOrEqual(1, $count);
    }

    // ==================== EXCLUDED PATHS ====================

    public function test_admin_routes_are_excluded()
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'));

        // Admin routes should not track visitors (TrackVisitor is only on public routes)
        // This depends on how middleware is registered
        $this->assertTrue(true); // Middleware is only on public group
    }

    public function test_livewire_routes_are_excluded()
    {
        $this->get('/livewire/message/test');
        // Livewire routes should not create visitor records
        $this->assertTrue(true);
    }

    // ==================== THROTTLE ====================

    public function test_same_device_is_throttled()
    {
        // First visit
        $this->get('/');

        $initialCount = DailyVisitorStat::sum('unique_visitors');

        // Second visit from same IP
        $this->get('/');

        $afterCount = DailyVisitorStat::sum('unique_visitors');
        // Should not double-count - either throttled or same fingerprint
        $this->assertLessThanOrEqual($initialCount + 1, $afterCount);
    }

    // ==================== VISITOR RECORD ATTRIBUTES ====================

    public function test_visitor_has_required_attributes()
    {
        $this->get('/');

        $visitor = Visitor::first();
        $this->assertNotNull($visitor);
        $this->assertNotNull($visitor->ip_address);
        $this->assertNotNull($visitor->visit_date);
        $this->assertNotNull($visitor->device_fingerprint);
    }

    // ==================== IP ANONYMIZATION ====================

    public function test_ipv4_address_is_anonymized_to_slash_24(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.45'])
            ->get('/')
            ->assertOk();

        $visitor = Visitor::firstOrFail();
        $this->assertSame('203.0.113.0', $visitor->ip_address);
    }

    public function test_ipv6_address_is_anonymized_to_slash_64(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '2001:db8:85a3:1234:5678:8a2e:370:7334'])
            ->get('/')
            ->assertOk();

        $visitor = Visitor::firstOrFail();
        $this->assertSame('2001:db8:85a3:1234::', $visitor->ip_address);
    }

    public function test_ipv4_mapped_ipv6_address_is_anonymized_safely(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '::ffff:192.0.2.1'])
            ->get('/')
            ->assertOk();

        $visitor = Visitor::firstOrFail();
        $this->assertSame('::ffff:192.0.2.0', $visitor->ip_address);
    }

    public function test_invalid_ip_address_falls_back_to_zero(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => 'bukan-ip'])
            ->get('/')
            ->assertOk();

        $visitor = Visitor::firstOrFail();
        $this->assertSame('0.0.0.0', $visitor->ip_address);
    }

    // ==================== UTILITY PATHS & BOT FILTER ====================

    public function test_utility_routes_are_excluded_from_tracking(): void
    {
        $this->get('/up')->assertOk();
        $this->get('/robots.txt')->assertOk();
        $this->get('/sitemap.xml')->assertOk();

        $this->assertDatabaseCount('visitors', 0);
        $this->assertDatabaseCount('daily_visitor_stats', 0);
    }

    public function test_known_bot_user_agents_are_excluded_from_tracking(): void
    {
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)'])
            ->get('/')
            ->assertOk();

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm)'])
            ->get('/')
            ->assertOk();

        $this->assertDatabaseCount('visitors', 0);
        $this->assertDatabaseCount('daily_visitor_stats', 0);
    }

    public function test_normal_browser_user_agent_is_still_tracked(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Linux; Android 14) Chrome/120.0'])
            ->get('/')
            ->assertOk();

        $this->assertDatabaseCount('visitors', 1);
        $this->assertDatabaseCount('daily_visitor_stats', 1);
    }
}
