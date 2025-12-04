@extends('dashboard.layouts.app')
@section('title', __('Edit Service Output'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.service-outputs.index') }}">{{ __('Service Outputs') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Edit') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Edit Service Output') }}</h4></div>
                <div class="card-body">
                    <form action="{{ route('dashboard.service-outputs.update', $serviceOutput) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.select', [
                                'name' => 'service_id',
                                'label' => __('Service'),
                                'isRequired' => true,
                                'width' => 12,
                                'options' => $services->mapWithKeys(fn($s) => [$s->id => $s->getTranslation('title', app()->getLocale())]),
                                'value' => old('service_id', $serviceOutput->service_id)
                            ])
                            @include('dashboard.components.inputs.translatable', [
                                'name' => 'title',
                                'label' => __('Title'),
                                'isRequired' => true,
                                'width' => 12,
                                'layout' => 'side-by-side',
                                'value' => old('title', ['ar' => $serviceOutput->getTranslation('title', 'ar'), 'en' => $serviceOutput->getTranslation('title', 'en')])
                            ])
                            @include('dashboard.components.inputs.translatable', [
                                'name' => 'description',
                                'label' => __('Description'),
                                'width' => 12,
                                'type' => 'textarea',
                                'rows' => 5,
                                'layout' => 'side-by-side',
                                'value' => old('description', ['ar' => $serviceOutput->getTranslation('description', 'ar'), 'en' => $serviceOutput->getTranslation('description', 'en')])
                            ])
                            @include('dashboard.components.inputs.text', ['name' => 'number', 'label' => __('Number'), 'width' => 6, 'type' => 'number', 'value' => old('number', $serviceOutput->number)])
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>{{ __('Update') }}</button>
                            <a href="{{ route('dashboard.service-outputs.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

