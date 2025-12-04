<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;

class PageSectionController extends Controller
{
    public function index(Request $request)
    {
        $query = PageSection::with('page');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('section_key', 'like', "%{$search}%");
            });
        }

        if ($request->filled('page_id')) {
            $query->where('page_id', $request->page_id);
        }

        $sections = $query->orderBy('order')->paginate(20)->appends($request->query());
        $pages = Page::all();

        return view('dashboard.page-sections.index', compact('sections', 'pages'));
    }

    public function create()
    {
        $pages = Page::all();
        return view('dashboard.page-sections.create', compact('pages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_id' => 'required|exists:pages,id',
            'section_key' => 'required|string|max:255',
            'data' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        // Parse JSON string to array if provided
        if (!empty($validated['data'])) {
            $decoded = json_decode($validated['data'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $validated['data'] = $decoded;
            } else {
                return back()->withErrors(['data' => __('Invalid JSON format')])->withInput();
            }
        } else {
            $validated['data'] = null;
        }

        PageSection::create($validated);

        return redirect()->route('dashboard.page-sections.index')
            ->with('success', __('Page Section created successfully.'));
    }

    public function show(PageSection $pageSection)
    {
        $pageSection->load('page');
        return view('dashboard.page-sections.show', compact('pageSection'));
    }

    public function edit(PageSection $pageSection)
    {
        $pages = Page::all();
        return view('dashboard.page-sections.edit', compact('pageSection', 'pages'));
    }

    public function update(Request $request, PageSection $pageSection)
    {
        $validated = $request->validate([
            'page_id' => 'required|exists:pages,id',
            'section_key' => 'required|string|max:255',
            'data' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        // Parse JSON string to array if provided
        if (!empty($validated['data'])) {
            $decoded = json_decode($validated['data'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $validated['data'] = $decoded;
            } else {
                return back()->withErrors(['data' => __('Invalid JSON format')])->withInput();
            }
        } else {
            $validated['data'] = null;
        }

        $pageSection->update($validated);

        return redirect()->route('dashboard.page-sections.index')
            ->with('success', __('Page Section updated successfully.'));
    }

    public function destroy(PageSection $pageSection)
    {
        $pageSection->delete();

        return redirect()->route('dashboard.page-sections.index')
            ->with('success', __('Page Section deleted successfully.'));
    }
}
