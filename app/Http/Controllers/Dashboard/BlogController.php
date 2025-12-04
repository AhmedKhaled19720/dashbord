<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('service');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('slug', 'like', "%{$search}%")
                  ->orWhereJsonContains('title', $search);
            });
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $blogs = $query->latest()->paginate(20)->appends($request->query());
        $services = Service::all();

        return view('dashboard.blogs.index', compact('blogs', 'services'));
    }

    public function create(Request $request)
    {
        $services = Service::all();
        $selectedServiceId = $request->get('service_id');
        return view('dashboard.blogs.create', compact('services', 'selectedServiceId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug',
            'content.ar' => 'nullable|string',
            'content.en' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']['en'] ?? $validated['title']['ar']);
        }

        Blog::create($validated);

        return redirect()->route('dashboard.blogs.index')
            ->with('success', __('Blog created successfully.'));
    }

    public function show(Blog $blog)
    {
        $blog->load('service');
        return view('dashboard.blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        $services = Service::all();
        return view('dashboard.blogs.edit', compact('blog', 'services'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug,' . $blog->id,
            'content.ar' => 'nullable|string',
            'content.en' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']['en'] ?? $validated['title']['ar']);
        }

        $blog->update($validated);

        return redirect()->route('dashboard.blogs.index')
            ->with('success', __('Blog updated successfully.'));
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('dashboard.blogs.index')
            ->with('success', __('Blog deleted successfully.'));
    }
}
