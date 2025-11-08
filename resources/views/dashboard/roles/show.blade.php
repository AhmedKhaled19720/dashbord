@extends('dashboard.layouts.app')
@section('title', 'View Role')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.roles.index') }}">{{ __('Roles') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('View Role') }}: {{ $role->name }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">{{ __('Role Details') }}: {{ $role->name }}</h4>
                    <div class="d-flex gap-2">
                        @can('roles.edit')
                        <a href="{{ route('dashboard.roles.edit', $role) }}" class="btn btn-primary btn-sm">
                            <i class="bx bx-edit-alt me-1"></i>{{ __('Edit') }}
                        </a>
                        @endcan
                        <a href="{{ route('dashboard.roles.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>{{ __('Role Name') }}:</strong>
                            <p class="mb-0">{{ $role->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>{{ __('Created At') }}:</strong>
                            <p class="mb-0">{{ $role->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>{{ __('Permissions') }} ({{ $role->permissions->count() }}):</strong>
                        <div class="row mt-2">
                            @if($role->permissions->count() > 0)
                                @foreach($role->permissions->groupBy(function($permission) {
                                    $parts = explode('.', $permission->name);
                                    return $parts[0] ?? 'other';
                                }) as $group => $groupPermissions)
                                    <div class="col-md-6 mb-3">
                                        <div class="card border">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0 text-capitalize">{{ str_replace('_', ' ', $group) }}</h6>
                                            </div>
                                            <div class="card-body">
                                                <ul class="list-unstyled mb-0">
                                                    @foreach($groupPermissions as $permission)
                                                        <li class="mb-1">
                                                            <span class="badge bg-label-primary">{{ $permission->name }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <p class="text-muted">{{ __('No permissions assigned to this role.') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

