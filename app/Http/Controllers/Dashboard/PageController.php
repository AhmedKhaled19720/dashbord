<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $query = Page::with('pageSections');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('page_type', 'like', "%{$search}%");
        }

        if ($request->filled('page_type')) {
            $query->where('page_type', $request->page_type);
        }

        $pages = $query->latest()->paginate(20)->appends($request->query());
        $pageTypes = PageType::cases();

        return view('dashboard.pages.index', compact('pages', 'pageTypes'));
    }

    public function create()
    {
        $pageTypes = PageType::cases();
        return view('dashboard.pages.create', compact('pageTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_type' => 'required|string|in:service,blog,general',
            'reference_id' => 'nullable|integer',
        ]);

        Page::create($validated);

        return redirect()->route('dashboard.pages.index')
            ->with('success', __('Page created successfully.'));
    }

    public function show(Page $page)
    {
        $page->load('pageSections');
        return view('dashboard.pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        $pageTypes = PageType::cases();
        return view('dashboard.pages.edit', compact('page', 'pageTypes'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'page_type' => 'required|string|in:service,blog,general',
            'reference_id' => 'nullable|integer',
        ]);

        $page->update($validated);

        return redirect()->route('dashboard.pages.index')
            ->with('success', __('Page updated successfully.'));
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('dashboard.pages.index')
            ->with('success', __('Page deleted successfully.'));
    }
}
