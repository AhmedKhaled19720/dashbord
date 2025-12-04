<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceOutput;
use Illuminate\Http\Request;

class ServiceOutputController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceOutput::with('service');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereJsonContains('title', $search)
                  ->orWhere('number', $search);
            });
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $outputs = $query->orderBy('number')->paginate(20)->appends($request->query());
        $services = Service::all();

        return view('dashboard.service-outputs.index', compact('outputs', 'services'));
    }

    public function create(Request $request)
    {
        $services = Service::all();
        $selectedServiceId = $request->get('service_id');
        return view('dashboard.service-outputs.create', compact('services', 'selectedServiceId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'number' => 'nullable|integer',
        ]);

        ServiceOutput::create($validated);

        return redirect()->route('dashboard.service-outputs.index')
            ->with('success', __('Service Output created successfully.'));
    }

    public function show(ServiceOutput $serviceOutput)
    {
        $serviceOutput->load('service');
        return view('dashboard.service-outputs.show', compact('serviceOutput'));
    }

    public function edit(ServiceOutput $serviceOutput)
    {
        $services = Service::all();
        return view('dashboard.service-outputs.edit', compact('serviceOutput', 'services'));
    }

    public function update(Request $request, ServiceOutput $serviceOutput)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',
            'number' => 'nullable|integer',
        ]);

        $serviceOutput->update($validated);

        return redirect()->route('dashboard.service-outputs.index')
            ->with('success', __('Service Output updated successfully.'));
    }

    public function destroy(ServiceOutput $serviceOutput)
    {
        $serviceOutput->delete();

        return redirect()->route('dashboard.service-outputs.index')
            ->with('success', __('Service Output deleted successfully.'));
    }
}
