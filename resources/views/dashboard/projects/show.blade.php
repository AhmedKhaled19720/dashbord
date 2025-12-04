@extends('dashboard.layouts.app')
@section('title', __('Project Details'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.projects.index') }}">{{ __('Projects') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.projects.edit', $project) }}" class="btn btn-primary"><i class="bx bx-edit me-1"></i>{{ __('Edit') }}</a>
            <a href="{{ route('dashboard.projects.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
        </div>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Project Details') }}</h4></div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Title (Arabic)') }}:</strong><p>{{ $project->getTranslation('title', 'ar') }}</p></div>
                        <div class="col-md-6"><strong>{{ __('Title (English)') }}:</strong><p>{{ $project->getTranslation('title', 'en') }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Client') }}:</strong><p>{{ $project->getTranslation('client', app()->getLocale()) }}</p></div>
                        <div class="col-md-6"><strong>{{ __('Location') }}:</strong><p>{{ $project->getTranslation('location', app()->getLocale()) }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Project ID') }}:</strong><p><code>{{ $project->project_id }}</code></p></div>
                        <div class="col-md-6"><strong>{{ __('Service') }}:</strong><p>{{ $project->service ? $project->service->getTranslation('title', app()->getLocale()) : '-' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12"><strong>{{ __('Short Description') }}:</strong><p>{{ $project->getTranslation('short_description', app()->getLocale()) }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12"><strong>{{ __('Project Details') }}:</strong><p>{{ $project->project_details }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12"><strong>{{ __('Description') }}:</strong><p>{{ $project->getTranslation('description', app()->getLocale()) }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

