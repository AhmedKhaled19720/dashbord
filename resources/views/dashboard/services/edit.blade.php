@extends('dashboard.layouts.app')
@section('title', __('Edit Service'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.services.index') }}">{{ __('Services') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Edit') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ __('Edit Service') }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.services.update', $service) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.select', [
                                'name' => 'parent_id',
                                'label' => __('Parent Service'),
                                'width' => 12,
                                'options' => $mainServices->mapWithKeys(fn($s) => [$s->id => $s->getTranslation('title', app()->getLocale())])->prepend(__('Main Service (No Parent)'), ''),
                                'value' => old('parent_id', $service->parent_id),
                                'placeholder' => __('Select parent service (leave empty for main service)')
                            ])

                            @include('dashboard.components.inputs.translatable', [
                                'name' => 'title',
                                'label' => __('Title'),
                                'isRequired' => true,
                                'width' => 12,
                                'type' => 'text',
                                'layout' => 'side-by-side',
                                'value' => old('title', [
                                    'ar' => $service->getTranslation('title', 'ar'),
                                    'en' => $service->getTranslation('title', 'en')
                                ])
                            ])

                            @include('dashboard.components.inputs.text', [
                                'name' => 'slug',
                                'label' => __('Slug'),
                                'isRequired' => false,
                                'width' => 12,
                                'value' => old('slug', $service->slug),
                                'placeholder' => __('Auto-generated from title if left empty')
                            ])

                            @include('dashboard.components.inputs.translatable', [
                                'name' => 'description',
                                'label' => __('Description'),
                                'isRequired' => false,
                                'width' => 12,
                                'type' => 'textarea',
                                'rows' => 5,
                                'layout' => 'side-by-side',
                                'value' => old('description', [
                                    'ar' => $service->getTranslation('description', 'ar'),
                                    'en' => $service->getTranslation('description', 'en')
                                ])
                            ])
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>
                                {{ __('Update') }}
                            </button>
                            <a href="{{ route('dashboard.services.index') }}" class="btn btn-secondary">
                                <i class="bx bx-arrow-back me-1"></i>
                                {{ __('Back') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

