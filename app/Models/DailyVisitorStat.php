<?php

namespace App\Models;

use App\Casts\DailyVisitorDateCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DailyVisitorStat extends Model
{
    protected $fillable = [
        'date',
        'unique_visitors',
        'page_views',
    ];

    protected function casts(): array
    {
        return [
            'date' => DailyVisitorDateCast::class,
            'unique_visitors' => 'integer',
            'page_views' => 'integer',
        ];
    }

    /**
     * Scope untuk query stats dalam rentang tanggal
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc');
    }

    /**
     * Get stats untuk hari ini
     */
    public static function todayStats()
    {
        return static::firstOrCreate(
            ['date' => Carbon::today()->toDateString()],
            ['unique_visitors' => 0, 'page_views' => 0]
        );
    }
}
