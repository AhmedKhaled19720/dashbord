<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorController extends Controller
{
    /**
     * Display visitor statistics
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

        // Get statistics
        $totalVisits = (clone $query)->count();
        $apiVisits = (clone $query)->api()->count();
        $webVisits = (clone $query)->web()->count();
        $uniqueIPs = (clone $query)->distinct('ip_address')->count('ip_address');

        // Average response time
        $avgResponseTime = (clone $query)->whereNotNull('response_time')->avg('response_time');

        // Top IPs
        $topIPs = (clone $query)
            ->select('ip_address', DB::raw('count(*) as visits'))
            ->groupBy('ip_address')
            ->orderBy('visits', 'desc')
            ->limit(10)
            ->get();

        // Top endpoints
        $topEndpoints = (clone $query)
            ->select('endpoint', DB::raw('count(*) as visits'))
            ->whereNotNull('endpoint')
            ->groupBy('endpoint')
            ->orderBy('visits', 'desc')
            ->limit(10)
            ->get();

        // Device statistics
        $deviceStats = (clone $query)
            ->select('device_type', DB::raw('count(*) as count'))
            ->whereNotNull('device_type')
            ->groupBy('device_type')
            ->get();

        // Browser statistics
        $browserStats = (clone $query)
            ->select('browser', DB::raw('count(*) as count'))
            ->whereNotNull('browser')
            ->groupBy('browser')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // OS statistics
        $osStats = (clone $query)
            ->select('os', DB::raw('count(*) as count'))
            ->whereNotNull('os')
            ->groupBy('os')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Daily visits chart data
        $dailyVisits = (clone $query)
            ->select(DB::raw('DATE(visited_at) as date'), DB::raw('count(*) as visits'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Hourly visits (for today)
        $hourlyVisits = Visitor::today()
            ->select(DB::raw('HOUR(visited_at) as hour'), DB::raw('count(*) as visits'))
            ->groupBy('hour')
            ->orderBy('hour', 'asc')
            ->get();

        // Recent visits
        $recentVisits = (clone $query)
            ->with('user')
            ->orderBy('visited_at', 'desc')
            ->limit(50)
            ->get();

        return view('dashboard.visitors.index', compact(
            'totalVisits',
            'apiVisits',
            'webVisits',
            'uniqueIPs',
            'avgResponseTime',
            'topIPs',
            'topEndpoints',
            'deviceStats',
            'browserStats',
            'osStats',
            'dailyVisits',
            'hourlyVisits',
            'recentVisits',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Show details for a specific visitor/IP
     */
    public function show($ip)
    {
        $visitor = Visitor::byIp($ip)
            ->with('user')
            ->orderBy('visited_at', 'desc')
            ->first();

        if (!$visitor) {
            return redirect()->route('dashboard.visitors.index')
                ->with('error', __('Visitor not found'));
        }

        $visits = Visitor::byIp($ip)
            ->orderBy('visited_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_visits' => Visitor::byIp($ip)->count(),
            'api_visits' => Visitor::byIp($ip)->api()->count(),
            'web_visits' => Visitor::byIp($ip)->web()->count(),
            'first_visit' => Visitor::byIp($ip)->orderBy('visited_at', 'asc')->first(),
            'last_visit' => Visitor::byIp($ip)->orderBy('visited_at', 'desc')->first(),
        ];

        return view('dashboard.visitors.show', compact('visitor', 'visits', 'stats', 'ip'));
    }
}
