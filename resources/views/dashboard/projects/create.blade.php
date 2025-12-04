@extends('dashboard.layouts.app')
@section('title', __('Create Project'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.projects.index') }}">{{ __('Projects') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Create') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Create Project') }}</h4></div>
                <div class="card-body">
                    <form action="{{ route('dashboard.projects.store') }}" method="POST">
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
                            @include('dashboard.components.inputs.translatable', ['name' => 'client', 'label' => __('Client'), 'width' => 6, 'layout' => 'side-by-side', 'value' => old('client')])
                            @include('dashboard.components.inputs.translatable', ['name' => 'location', 'label' => __('Location'), 'width' => 6, 'layout' => 'side-by-side', 'value' => old('location')])
                            @include('dashboard.components.inputs.translatable', ['name' => 'short_description', 'label' => __('Short Description'), 'width' => 12, 'type' => 'textarea', 'rows' => 3, 'layout' => 'side-by-side', 'value' => old('short_description')])
                            @include('dashboard.components.inputs.textarea', ['name' => 'project_details', 'label' => __('Project Details'), 'width' => 12, 'rows' => 5, 'value' => old('project_details')])
                            @include('dashboard.components.inputs.text', ['name' => 'project_id', 'label' => __('Project ID'), 'width' => 6, 'value' => old('project_id')])
                            @include('dashboard.components.inputs.translatable', ['name' => 'description', 'label' => __('Description'), 'width' => 12, 'type' => 'textarea', 'rows' => 5, 'layout' => 'side-by-side', 'value' => old('description')])
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>{{ __('Create') }}</button>
                            <a href="{{ route('dashboard.projects.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

