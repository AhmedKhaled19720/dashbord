<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceMethodology;
use Illuminate\Http\Request;

class ServiceMethodologyController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceMethodology::with('service');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereJsonContains('title', $search)
                  ->orWhere('step_number', $search);
            });
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $methodology = $query->orderBy('step_number')->paginate(20)->appends($request->query());
        $services = Service::all();

        return view('dashboard.service-methodology.index', compact('methodology', 'services'));
    }

    public function create(Request $request)
    {
        $services = Service::all();
        $selectedServiceId = $request->get('service_id');
        return view('dashboard.service-methodology.create', compact('services', 'selectedServiceId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'step_number' => 'nullable|integer',
        ]);

        ServiceMethodology::create($validated);

        return redirect()->route('dashboard.service-methodology.index')
            ->with('success', __('Service Methodology created successfully.'));
    }

    public function show(ServiceMethodology $serviceMethodology)
    {
        $serviceMethodology->load('service');
        return view('dashboard.service-methodology.show', compact('serviceMethodology'));
    }

    public function edit(ServiceMethodology $serviceMethodology)
    {
        $services = Service::all();
        return view('dashboard.service-methodology.edit', compact('serviceMethodology', 'services'));
    }

    public function update(Request $request, ServiceMethodology $serviceMethodology)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'step_number' => 'nullable|integer',
        ]);

        $serviceMethodology->update($validated);

        return redirect()->route('dashboard.service-methodology.index')
            ->with('success', __('Service Methodology updated successfully.'));
    }

    public function destroy(ServiceMethodology $serviceMethodology)
    {
        $serviceMethodology->delete();

        return redirect()->route('dashboard.service-methodology.index')
            ->with('success', __('Service Methodology deleted successfully.'));
    }
}
