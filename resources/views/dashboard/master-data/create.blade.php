@extends('dashboard.layouts.app')
@section('title', isset($masterData) ? __('Edit') . ': ' . ucfirst($key) : __('Create') . ': ' . ucfirst($key))

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.master-data.index', $key) }}">{{ ucfirst($key) }}</a>
            </li>
            <li class="breadcrumb-item active">{{ isset($masterData) ? __('Edit') : __('Create') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">
                        {{ isset($masterData) ? __('Edit') : __('Create') }}: {{ ucfirst($key) }}
                        @if(isset($masterData))
                            - {{ $masterData->name }}
                        @endif
                    </h4>
                    <div class="d-flex gap-2">
                        @if(isset($masterData))
                            <a href="{{ route('dashboard.master-data.show', [$key, $masterData]) }}" class="btn btn-info btn-sm">
                                <i class="bx bx-show me-1"></i>{{ __('View') }}
                            </a>
                        @endif
                        <a href="{{ route('dashboard.master-data.index', $key) }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @include('dashboard.master-data._form')
                </div>
            </div>
        </div>
    </div>
@endsection

