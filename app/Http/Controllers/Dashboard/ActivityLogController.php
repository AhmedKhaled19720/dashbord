<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of activity logs.
     */
    public function index(Request $request)
    {
        // Only super admin can view logs
        $user = Auth::user();
        if (!$user || !$user->hasRole('super_admin')) {
            return redirect()->route('dashboard.home')
                ->with('error', __('You do not have permission to access this page.'));
        }

        $query = Activity::with('causer')
            ->where(function($q) {
                $q->where('subject_type', 'App\Models\User')
                  ->orWhere(function($q2) {
                      $q2->where('description', 'like', '%logged%')
                         ->whereNotNull('causer_id');
                  });
            })
            ->latest();

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('causer_id', $request->user_id);
        }

        // Filter by event
        if ($request->filled('event')) {
            if (in_array($request->event, ['login', 'logout'])) {
                // For login/logout, filter by description
                $query->where('description', 'like', '%' . $request->event . '%');
            } else {
                $query->where('event', $request->event);
            }
        }

        // Filter by date from
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter by date to
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search in description
        if ($request->filled('search')) {
            $query->where('description', 'like', "%{$request->search}%");
        }

        $logs = $query->paginate(20)->appends($request->query());
        
        // Get all users for filter dropdown
        $users = \App\Models\User::orderBy('name')->get();

        return view('dashboard.activity-logs.index', compact('logs', 'users'));
    }

    /**
     * Display the specified activity log.
     */
    public function show(Activity $activityLog)
    {
        // Only super admin can view logs
        $user = Auth::user();
        if (!$user || !$user->hasRole('super_admin')) {
            return redirect()->route('dashboard.home')
                ->with('error', __('You do not have permission to access this page.'));
        }

        $activityLog->load('causer', 'subject');

        return view('dashboard.activity-logs.show', compact('activityLog'));
    }
}
