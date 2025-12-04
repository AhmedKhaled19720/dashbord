@extends('dashboard.layouts.app')
@section('title', __('Create Blog'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.blogs.index') }}">{{ __('Blogs') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Create') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Create Blog') }}</h4></div>
                <div class="card-body">
                    <form action="{{ route('dashboard.blogs.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.select', [
                                'name' => 'service_id',
                                'label' => __('Service'),
                                'width' => 12,
                                'options' => $services->mapWithKeys(fn($s) => [$s->id => $s->getTranslation('title', app()->getLocale())])->prepend(__('Select Service'), ''),
                                'value' => old('service_id', $selectedServiceId ?? null)
                            ])
                            @include('dashboard.components.inputs.translatable', ['name' => 'title', 'label' => __('Title'), 'isRequired' => true, 'width' => 12, 'layout' => 'side-by-side', 'value' => old('title')])
                            @include('dashboard.components.inputs.text', ['name' => 'slug', 'label' => __('Slug'), 'width' => 12, 'value' => old('slug'), 'placeholder' => __('Auto-generated if empty')])
                            @include('dashboard.components.inputs.translatable', ['name' => 'content', 'label' => __('Content'), 'width' => 12, 'type' => 'textarea', 'rows' => 10, 'layout' => 'side-by-side', 'value' => old('content')])
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>{{ __('Create') }}</button>
                            <a href="{{ route('dashboard.blogs.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

