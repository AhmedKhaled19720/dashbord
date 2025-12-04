@extends('dashboard.layouts.app')
@section('title', __('Blog Details'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.blogs.index') }}">{{ __('Blogs') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.blogs.edit', $blog) }}" class="btn btn-primary"><i class="bx bx-edit me-1"></i>{{ __('Edit') }}</a>
            <a href="{{ route('dashboard.blogs.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
        </div>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Blog Details') }}</h4></div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Title (Arabic)') }}:</strong><p>{{ $blog->getTranslation('title', 'ar') }}</p></div>
                        <div class="col-md-6"><strong>{{ __('Title (English)') }}:</strong><p>{{ $blog->getTranslation('title', 'en') }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Slug') }}:</strong><p><code>{{ $blog->slug }}</code></p></div>
                        <div class="col-md-6"><strong>{{ __('Service') }}:</strong><p>{{ $blog->service ? $blog->service->getTranslation('title', app()->getLocale()) : '-' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Content (Arabic)') }}:</strong><p>{{ $blog->getTranslation('content', 'ar') }}</p></div>
                        <div class="col-md-6"><strong>{{ __('Content (English)') }}:</strong><p>{{ $blog->getTranslation('content', 'en') }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

