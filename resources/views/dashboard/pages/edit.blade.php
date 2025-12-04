@extends('dashboard.layouts.app')
@section('title', __('Edit Page'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.pages.index') }}">{{ __('Pages') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Edit') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Edit Page') }}</h4></div>
                <div class="card-body">
                    <form action="{{ route('dashboard.pages.update', $page) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.select', [
                                'name' => 'page_type',
                                'label' => __('Page Type'),
                                'isRequired' => true,
                                'width' => 6,
                                'options' => collect($pageTypes)->mapWithKeys(fn($type) => [$type->value => ucfirst($type->value)]),
                                'value' => old('page_type', $page->page_type->value)
                            ])
                            @include('dashboard.components.inputs.text', ['name' => 'reference_id', 'label' => __('Reference ID'), 'width' => 6, 'type' => 'number', 'value' => old('reference_id', $page->reference_id), 'placeholder' => __('Optional')])
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>{{ __('Update') }}</button>
                            <a href="{{ route('dashboard.pages.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

