@extends('dashboard.layouts.app')
@section('title', __('Services'))

@php
    use Illuminate\Support\Str;
@endphp

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Services') }}</li>
        </ol>
        <div class="d-flex gap-2">
            <button type="button"
                    class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1"
                    data-bs-toggle="collapse"
                    data-bs-target="#filtersCollapse"
                    aria-expanded="{{ request()->has('search') ? 'true' : 'false' }}"
                    id="filtersToggle">
                <i class="bx bx-filter-alt"></i>
                <span>{{ __('Filters') }}</span>
                @if(request()->has('search'))
                    <span class="badge bg-primary ms-1">{{ __('Active') }}</span>
                @endif
            </button>
            <a href="{{ route('dashboard.services.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i>{{ __('Add Service') }}
            </a>
        </div>
    </nav>
@endsection

@section('content')
    @include('dashboard.components.errors')

    @include('dashboard.services.filters')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">{{ __('Services') }}</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        @include('dashboard.services.list')
                    </div>
                </div>
                @if ($services->hasPages())
                    <div class="card-footer">
                        {{ $services->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
