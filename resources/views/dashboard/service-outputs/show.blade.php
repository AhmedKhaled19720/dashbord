@extends('dashboard.layouts.app')
@section('title', __('Service Output Details'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.service-outputs.index') }}">{{ __('Service Outputs') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.service-outputs.edit', $serviceOutput) }}" class="btn btn-primary"><i class="bx bx-edit me-1"></i>{{ __('Edit') }}</a>
            <a href="{{ route('dashboard.service-outputs.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
        </div>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Service Output Details') }}</h4></div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Title (Arabic)') }}:</strong><p>{{ $serviceOutput->getTranslation('title', 'ar') }}</p></div>
                        <div class="col-md-6"><strong>{{ __('Title (English)') }}:</strong><p>{{ $serviceOutput->getTranslation('title', 'en') }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Description (Arabic)') }}:</strong><p>{{ $serviceOutput->getTranslation('description', 'ar') }}</p></div>
                        <div class="col-md-6"><strong>{{ __('Description (English)') }}:</strong><p>{{ $serviceOutput->getTranslation('description', 'en') }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Number') }}:</strong><p><span class="badge bg-primary">{{ $serviceOutput->number }}</span></p></div>
                        <div class="col-md-6"><strong>{{ __('Service') }}:</strong><p>{{ $serviceOutput->service->getTranslation('title', app()->getLocale()) }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

