<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorApiController extends Controller
{
    /**
     * Get visitor statistics
     */
    public function stats(Request $request)
    {
        // Date range filter
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        // Base query
        $query = Visitor::dateRange($startDate, $endDate);
        
        // Filter by type
        if ($request->filled('type')) {
            if ($request->type === 'api') {
                $query->api();
            } elseif ($request->type === 'web') {
                $query->web();
            }
        }
        
        // Get statistics
        $totalVisits = (clone $query)->count();
        $apiVisits = (clone $query)->api()->count();
        $webVisits = (clone $query)->web()->count();
        $uniqueIPs = (clone $query)->distinct('ip_address')->count('ip_address');
        $avgResponseTime = (clone $query)->whereNotNull('response_time')->avg('response_time');
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_visits' => $totalVisits,
                'api_visits' => $apiVisits,
                'web_visits' => $webVisits,
                'unique_ips' => $uniqueIPs,
                'average_response_time_ms' => $avgResponseTime ? round($avgResponseTime, 2) : null,
                'date_range' => [
                    'start' => $startDate,
                    'end' => $endDate,
                ],
            ],
        ]);
    }

    /**
     * Get list of visitors
     */
    public function index(Request $request)
    {
        // Date range filter
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        // Base query
        $query = Visitor::dateRange($startDate, $endDate);
        
        // Filter by type
        if ($request->filled('type')) {
            if ($request->type === 'api') {
                $query->api();
            } elseif ($request->type === 'web') {
                $query->web();
            }
        }
        
        // Filter by IP
        if ($request->filled('ip')) {
            $query->byIp($request->ip);
        }
        
        // Filter by endpoint
        if ($request->filled('endpoint')) {
            $query->where('endpoint', 'like', '%' . $request->endpoint . '%');
        }
        
        // Pagination
        $perPage = min($request->input('per_page', 20), 100); // Max 100 per page
        $visitors = $query->orderBy('visited_at', 'desc')
            ->paginate($perPage);
        
        return response()->json([
            'success' => true,
            'data' => $visitors->items(),
            'pagination' => [
                'current_page' => $visitors->currentPage(),
                'last_page' => $visitors->lastPage(),
                'per_page' => $visitors->perPage(),
                'total' => $visitors->total(),
            ],
        ]);
    }

    /**
     * Get visitor details by IP
     */
    public function show(Request $request, $ip)
    {
        $visitor = Visitor::byIp($ip)
            ->orderBy('visited_at', 'desc')
            ->first();
        
        if (!$visitor) {
            return response()->json([
                'success' => false,
                'message' => 'Visitor not found',
            ], 404);
        }
        
        $stats = [
            'total_visits' => Visitor::byIp($ip)->count(),
            'api_visits' => Visitor::byIp($ip)->api()->count(),
            'web_visits' => Visitor::byIp($ip)->web()->count(),
            'first_visit' => Visitor::byIp($ip)->orderBy('visited_at', 'asc')->first()?->visited_at,
            'last_visit' => Visitor::byIp($ip)->orderBy('visited_at', 'desc')->first()?->visited_at,
        ];
        
        // Get recent visits
        $recentVisits = Visitor::byIp($ip)
            ->orderBy('visited_at', 'desc')
            ->limit(10)
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => [
                'ip_address' => $ip,
                'visitor' => $visitor,
                'statistics' => $stats,
                'recent_visits' => $recentVisits,
            ],
        ]);
    }
}
