@extends('dashboard.layouts.app')
@section('title', 'Edit Role')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.roles.index') }}">{{ __('Roles') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Edit Role') }}: {{ $role->name }}</li>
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
                    <h4 class="card-title">{{ __('Edit Role') }}: {{ $role->name }}</h4>
                    <div class="d-flex gap-2">
                        @include('dashboard.components.button', [
                            'type' => 'link',
                            'variant' => 'info',
                            'size' => 'sm',
                            'icon' => 'bx bx-show',
                            'label' => __('View'),
                            'href' => route('dashboard.roles.show', $role),
                        ])
                        @include('dashboard.components.button', [
                            'type' => 'link',
                            'variant' => 'secondary',
                            'size' => 'sm',
                            'icon' => 'bx bx-arrow-back',
                            'label' => __('Back'),
                            'href' => route('dashboard.roles.index'),
                        ])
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

                    @include('dashboard.roles._form')
                </div>
            </div>
        </div>
    </div>
@endsection
