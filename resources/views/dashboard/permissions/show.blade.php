@extends('dashboard.layouts.app')
@section('title', 'View Permission')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.permissions.index') }}">{{ __('Permissions') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('View Permission') }}: {{ $permission->name }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">{{ __('Permission Details') }}: {{ $permission->name }}</h4>
                    <a href="{{ route('dashboard.permissions.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
                    </a>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>{{ __('Permission Name') }}:</strong>
                            <p class="mb-0">{{ $permission->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>{{ __('Guard Name') }}:</strong>
                            <p class="mb-0"><span class="badge bg-secondary">{{ $permission->guard_name }}</span></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>{{ __('Created At') }}:</strong>
                            <p class="mb-0">{{ $permission->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>{{ __('Updated At') }}:</strong>
                            <p class="mb-0">{{ $permission->updated_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>{{ __('Roles with this Permission') }} ({{ $permission->roles->count() }}):</strong>
                        <div class="mt-2">
                            @if($permission->roles->count() > 0)
                                @foreach($permission->roles as $role)
                                    <span class="badge bg-label-primary me-2 mb-2">{{ $role->name }}</span>
                                @endforeach
                            @else
                                <p class="text-muted">{{ __('No roles have this permission.') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

