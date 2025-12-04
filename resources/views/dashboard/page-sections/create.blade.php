@extends('dashboard.layouts.app')
@section('title', __('Create Page Section'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.page-sections.index') }}">{{ __('Page Sections') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Create') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Create Page Section') }}</h4></div>
                <div class="card-body">
                    <form action="{{ route('dashboard.page-sections.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.select', [
                                'name' => 'page_id',
                                'label' => __('Page'),
                                'isRequired' => true,
                                'width' => 12,
                                'options' => $pages->mapWithKeys(fn($p) => [$p->id => ucfirst($p->page_type->value) . ' #' . $p->id . ($p->reference_id ? ' (Ref: ' . $p->reference_id . ')' : '')]),
                                'value' => old('page_id', request('page_id'))
                            ])
                            @include('dashboard.components.inputs.text', ['name' => 'section_key', 'label' => __('Section Key'), 'isRequired' => true, 'width' => 6, 'value' => old('section_key')])
                            @include('dashboard.components.inputs.text', ['name' => 'order', 'label' => __('Order'), 'width' => 6, 'type' => 'number', 'value' => old('order', 0)])
                            <div class="col-md-12">
                                <label for="data" class="form-label">{{ __('Data (JSON)') }}</label>
                                <textarea 
                                    class="form-control @error('data') is-invalid @enderror" 
                                    id="data" 
                                    name="data" 
                                    rows="10"
                                    placeholder='{"key": "value"}'
                                >{{ old('data') }}</textarea>
                                <small class="form-text text-muted">{{ __('Enter valid JSON format') }}</small>
                                @error('data')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>{{ __('Create') }}</button>
                            <a href="{{ route('dashboard.page-sections.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

