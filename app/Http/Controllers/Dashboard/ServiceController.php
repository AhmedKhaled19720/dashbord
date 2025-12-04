<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get main services (parent_id is null) with their subservices
        $query = Service::with(['subservices' => function($q) {
            $q->withCount([
                'projects',
                'blogs',
                'faqs',
                'serviceOutputs',
                'serviceMethodology'
            ]);
        }])->withCount([
            'projects',
            'blogs',
            'faqs',
            'serviceOutputs',
            'serviceMethodology',
            'subservices'
        ])->whereNull('parent_id');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('slug', 'like', "%{$search}%")
                  ->orWhereJsonContains('title', $search);
            });
        }

        $services = $query->latest()->get();

        return view('dashboard.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get only main services (parent_id is null) for parent selection
        $mainServices = Service::whereNull('parent_id')->get();
        return view('dashboard.services.create', compact('mainServices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'parent_id' => 'nullable|exists:services,id',
        ]);

        // Ensure parent_id is null if empty string
        if (empty($validated['parent_id'])) {
            $validated['parent_id'] = null;
        }

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']['en'] ?? $validated['title']['ar']);
        }

        Service::create($validated);

        return redirect()->route('dashboard.services.index')
            ->with('success', __('Service created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        $service->load([
            'projects' => function($q) { $q->latest(); },
            'blogs' => function($q) { $q->latest(); },
            'faqs' => function($q) { $q->latest(); },
            'serviceOutputs' => function($q) { $q->orderBy('number'); },
            'serviceMethodology' => function($q) { $q->orderBy('step_number'); }
        ]);
        return view('dashboard.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        // Get only main services (parent_id is null) for parent selection, excluding current service
        $mainServices = Service::whereNull('parent_id')
            ->where('id', '!=', $service->id)
            ->get();
        return view('dashboard.services.edit', compact('service', 'mainServices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'parent_id' => 'nullable|exists:services,id|not_in:' . $service->id,
        ]);

        // Ensure parent_id is null if empty string
        if (empty($validated['parent_id'])) {
            $validated['parent_id'] = null;
        }

        // Prevent circular reference: service cannot be its own parent
        if ($validated['parent_id'] == $service->id) {
            return back()->withErrors(['parent_id' => __('A service cannot be its own parent.')])->withInput();
        }

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']['en'] ?? $validated['title']['ar']);
        }

        $service->update($validated);

        return redirect()->route('dashboard.services.index')
            ->with('success', __('Service updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('dashboard.services.index')
            ->with('success', __('Service deleted successfully.'));
    }
}
