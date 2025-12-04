<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('service');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('project_id', 'like', "%{$search}%")
                  ->orWhereJsonContains('title', $search);
            });
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $projects = $query->latest()->paginate(20)->appends($request->query());
        $services = Service::all();

        return view('dashboard.projects.index', compact('projects', 'services'));
    }

    public function create(Request $request)
    {
        $services = Service::all();
        $selectedServiceId = $request->get('service_id');
        return view('dashboard.projects.create', compact('services', 'selectedServiceId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'client.ar' => 'nullable|string|max:255',
            'client.en' => 'nullable|string|max:255',
            'location.ar' => 'nullable|string|max:255',
            'location.en' => 'nullable|string|max:255',
            'short_description.ar' => 'nullable|string',
            'short_description.en' => 'nullable|string',
            'project_details' => 'nullable|string',
            'project_id' => 'nullable|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
        ]);

        Project::create($validated);

        return redirect()->route('dashboard.projects.index')
            ->with('success', __('Project created successfully.'));
    }

    public function show(Project $project)
    {
        $project->load('service');
        return view('dashboard.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $services = Service::all();
        return view('dashboard.projects.edit', compact('project', 'services'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'client.ar' => 'nullable|string|max:255',
            'client.en' => 'nullable|string|max:255',
            'location.ar' => 'nullable|string|max:255',
            'location.en' => 'nullable|string|max:255',
            'short_description.ar' => 'nullable|string',
            'short_description.en' => 'nullable|string',
            'project_details' => 'nullable|string',
            'project_id' => 'nullable|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
        ]);

        $project->update($validated);

        return redirect()->route('dashboard.projects.index')
            ->with('success', __('Project updated successfully.'));
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('dashboard.projects.index')
            ->with('success', __('Project deleted successfully.'));
    }
}
