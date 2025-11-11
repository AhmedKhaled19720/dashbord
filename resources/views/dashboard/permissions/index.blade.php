@extends('dashboard.layouts.app')
@section('title', 'Permissions')

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Permissions') }}</li>
        </ol>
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

    @include('dashboard.permissions.filters')

    <div class="row">
        <div class="col-12">
            <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">{{ __('Permissions') }}</h4>
                <small class="text-muted">{{ __('Permissions are managed through seeders') }}</small>
            </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Guard') }}</th>
                                    <th>{{ __('Roles Count') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($permissions as $permission)
                                    <tr>
                                        <td>
                                            <div class="d-flex justify-content-start align-items-center">
                                                <div class="avatar-wrapper">
                                                    <div class="avatar avatar-sm me-3">
                                                        <span
                                                            class="avatar-initial rounded-circle bg-label-success">{{ substr($permission->name, 0, 1) }}</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-medium">{{ $permission->name }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $permission->guard_name }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $permission->roles_count }}</span>
                                        </td>
                                        <td>{{ $permission->created_at->format('Y-m-d H:i:s') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.permissions.show', $permission) }}">
                                                        <i class="bx bx-show me-1"></i> {{ __('View') }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">{{ __('No permissions found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($permissions->hasPages())
                        <div class="card-footer">
                            {{ $permissions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
