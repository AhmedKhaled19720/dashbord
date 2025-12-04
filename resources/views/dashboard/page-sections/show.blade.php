@extends('dashboard.layouts.app')
@section('title', __('Page Section Details'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.page-sections.index') }}">{{ __('Page Sections') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.page-sections.edit', $pageSection) }}" class="btn btn-primary"><i class="bx bx-edit me-1"></i>{{ __('Edit') }}</a>
            <a href="{{ route('dashboard.page-sections.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
        </div>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Page Section Details') }}</h4></div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Section Key') }}:</strong><p><code>{{ $pageSection->section_key }}</code></p></div>
                        <div class="col-md-6"><strong>{{ __('Order') }}:</strong><p><span class="badge bg-primary">{{ $pageSection->order }}</span></p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Page') }}:</strong><p><span class="badge bg-info">{{ ucfirst($pageSection->page->page_type->value) }}</span> #{{ $pageSection->page->id }}</p></div>
                        <div class="col-md-6"><strong>{{ __('Reference ID') }}:</strong><p>{{ $pageSection->page->reference_id ?? '-' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <strong>{{ __('Data (JSON)') }}:</strong>
                            <pre class="bg-light p-3 rounded" style="max-height: 400px; overflow: auto;"><code>{{ json_encode($pageSection->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

