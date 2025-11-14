<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visitor extends Model
{
    protected $fillable = [
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'os',
        'country',
        'city',
        'referrer',
        'endpoint',
        'method',
        'status_code',
        'response_time',
        'request_data',
        'response_data',
        'is_api',
        'api_key',
        'user_id',
        'visited_at',
    ];

    protected $casts = [
        'request_data' => 'array',
        'response_data' => 'array',
        'is_api' => 'boolean',
        'visited_at' => 'datetime',
    ];

    /**
     * Get the user that made the visit (if authenticated)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for API requests
     */
    public function scopeApi($query)
    {
        return $query->where('is_api', true);
    }

    /**
     * Scope for web requests
     */
    public function scopeWeb($query)
    {
        return $query->where('is_api', false);
    }

    /**
     * Scope for today's visits
     */
    public function scopeToday($query)
    {
        return $query->whereDate('visited_at', today());
    }

    /**
     * Scope for this week's visits
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('visited_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    /**
     * Scope for this month's visits
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('visited_at', now()->month)
            ->whereYear('visited_at', now()->year);
    }

    /**
     * Scope for date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('visited_at', [$startDate, $endDate]);
    }

    /**
     * Scope for specific IP
     */
    public function scopeByIp($query, $ipAddress)
    {
        return $query->where('ip_address', $ipAddress);
    }

    /**
     * Scope for specific endpoint
     */
    public function scopeByEndpoint($query, $endpoint)
    {
        return $query->where('endpoint', $endpoint);
    }
}
