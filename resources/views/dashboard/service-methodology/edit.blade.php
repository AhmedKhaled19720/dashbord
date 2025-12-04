@extends('dashboard.layouts.app')
@section('title', __('Edit Service Methodology'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.service-methodology.index') }}">{{ __('Service Methodology') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Edit') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Edit Service Methodology') }}</h4></div>
                <div class="card-body">
                    <form action="{{ route('dashboard.service-methodology.update', $serviceMethodology) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.select', [
                                'name' => 'service_id',
                                'label' => __('Service'),
                                'isRequired' => true,
                                'width' => 12,
                                'options' => $services->mapWithKeys(fn($s) => [$s->id => $s->getTranslation('title', app()->getLocale())]),
                                'value' => old('service_id', $serviceMethodology->service_id)
                            ])
                            @include('dashboard.components.inputs.translatable', [
                                'name' => 'title',
                                'label' => __('Title'),
                                'isRequired' => true,
                                'width' => 12,
                                'layout' => 'side-by-side',
                                'value' => old('title', ['ar' => $serviceMethodology->getTranslation('title', 'ar'), 'en' => $serviceMethodology->getTranslation('title', 'en')])
                            ])
                            @include('dashboard.components.inputs.translatable', [
                                'name' => 'description',
                                'label' => __('Description'),
                                'width' => 12,
                                'type' => 'textarea',
                                'rows' => 5,
                                'layout' => 'side-by-side',
                                'value' => old('description', ['ar' => $serviceMethodology->getTranslation('description', 'ar'), 'en' => $serviceMethodology->getTranslation('description', 'en')])
                            ])
                            @include('dashboard.components.inputs.text', ['name' => 'step_number', 'label' => __('Step Number'), 'width' => 6, 'type' => 'number', 'value' => old('step_number', $serviceMethodology->step_number)])
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>{{ __('Update') }}</button>
                            <a href="{{ route('dashboard.service-methodology.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

