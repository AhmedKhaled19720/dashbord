<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Service;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $query = Faq::with('service');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereJsonContains('question', $search)
                  ->orWhereJsonContains('answer', $search);
            });
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $faqs = $query->latest()->paginate(20)->appends($request->query());
        $services = Service::all();

        return view('dashboard.faqs.index', compact('faqs', 'services'));
    }

    public function create(Request $request)
    {
        $services = Service::all();
        $selectedServiceId = $request->get('service_id');
        return view('dashboard.faqs.create', compact('services', 'selectedServiceId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'question.ar' => 'required|string',
            'question.en' => 'required|string',
            'answer.ar' => 'nullable|string',
            'answer.en' => 'nullable|string',
        ]);

        Faq::create($validated);

        return redirect()->route('dashboard.faqs.index')
            ->with('success', __('FAQ created successfully.'));
    }

    public function show(Faq $faq)
    {
        $faq->load('service');
        return view('dashboard.faqs.show', compact('faq'));
    }

    public function edit(Faq $faq)
    {
        $services = Service::all();
        return view('dashboard.faqs.edit', compact('faq', 'services'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'question.ar' => 'required|string',
            'question.en' => 'required|string',
            'answer.ar' => 'nullable|string',
            'answer.en' => 'nullable|string',
        ]);

        $faq->update($validated);

        return redirect()->route('dashboard.faqs.index')
            ->with('success', __('FAQ updated successfully.'));
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('dashboard.faqs.index')
            ->with('success', __('FAQ deleted successfully.'));
    }
}
