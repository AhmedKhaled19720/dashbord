@extends('dashboard.layouts.app')
@section('title', 'Roles')

@section('breadcrumb')
<nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
  <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item">
      <a href="{{ route('dashboard.home') }}">{{__('Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{__('Roles') }}</li>
  </ol>
  <button type="button" 
          class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" 
          data-bs-toggle="collapse" 
          data-bs-target="#filtersCollapse" 
          aria-expanded="{{ request()->hasAny(['search', 'date_from', 'date_to']) ? 'true' : 'false' }}"
          id="filtersToggle">
    <i class="bx bx-filter-alt"></i>
    <span>{{ __('Filters') }}</span>
    @if(request()->hasAny(['search', 'date_from', 'date_to']))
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

@include('dashboard.roles.filters')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">{{__('Roles') }}</h4>
                @can('roles.create')
                <a href="{{ route('dashboard.roles.create') }}" class="btn btn-primary">
                  <i class="bx bx-plus me-1"></i>{{__('Add Role') }}
                </a>
                @endcan
            </div>
            <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>{{__('Name') }}</th>
                            <th>{{__('Permissions Count') }}</th>
                            <th>{{__('Created At') }}</th>
                            <th>{{__('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr>
                                <td>
                                  <div class="d-flex justify-content-start align-items-center">
                                    <div class="avatar-wrapper">
                                      <div class="avatar avatar-sm me-3">
                                        <span class="avatar-initial rounded-circle bg-label-primary">{{ substr($role->name, 0, 1) }}</span>
                                      </div>
                                    </div>
                                    <div class="d-flex flex-column">
                                      <span class="fw-medium">{{ $role->name }}</span>
                                    </div>
                                  </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $role->permissions_count }}</span>
                                </td>
                                <td>{{ $role->created_at->format('Y-m-d H:i:s') }}</td>
                                <td>
                                    <div class="dropdown">
                                      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                      </button>
                                      <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('dashboard.roles.show', $role) }}">
                                          <i class="bx bx-show me-1"></i> {{__('View') }}
                                        </a>
                                        @can('roles.edit')
                                        <a class="dropdown-item" href="{{ route('dashboard.roles.edit', $role) }}">
                                          <i class="bx bx-edit-alt me-1"></i> {{__('Edit') }}
                                        </a>
                                        @endcan
                                        @can('roles.delete')
                                        @if($role->name !== 'super_admin')
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('dashboard.roles.destroy', $role) }}" method="POST" class="d-inline">
                                          @csrf
                                          @method('DELETE')
                                          <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{__('Are you sure you want to delete this role?') }}')">
                                            <i class="bx bx-trash me-1"></i> {{__('Delete') }}
                                          </button>
                                        </form>
                                        @endif
                                        @endcan
                                      </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">{{__('No roles found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
                @if($roles->hasPages())
                    <div class="card-footer">
                        {{ $roles->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

