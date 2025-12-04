@extends('dashboard.layouts.app')
@section('title', __('Projects'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Projects') }}</li>
        </ol>
        <a href="{{ route('dashboard.projects.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i>{{ __('Add Project') }}
        </a>
    </nav>
@endsection

@section('content')
    @include('dashboard.components.errors')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ __('Projects') }}</h4>
                </div>
                <div class="card-body">
                    <form method="GET" class="mb-3">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="{{ __('Search...') }}" value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select name="service_id" class="form-select">
                                    <option value="">{{ __('All Services') }}</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>
                                            {{ $service->getTranslation('title', app()->getLocale()) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary me-2"><i class="bx bx-search me-1"></i>{{ __('Search') }}</button>
                                <a href="{{ route('dashboard.projects.index') }}" class="btn btn-secondary"><i class="bx bx-refresh me-1"></i>{{ __('Reset') }}</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Title') }}</th>
                                    <th>{{ __('Client') }}</th>
                                    <th>{{ __('Location') }}</th>
                                    <th>{{ __('Service') }}</th>
                                    <th>{{ __('Project ID') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $project)
                                    <tr>
                                        <td>{{ $project->getTranslation('title', app()->getLocale()) }}</td>
                                        <td>{{ $project->getTranslation('client', app()->getLocale()) }}</td>
                                        <td>{{ $project->getTranslation('location', app()->getLocale()) }}</td>
                                        <td>{{ $project->service ? $project->service->getTranslation('title', app()->getLocale()) : '-' }}</td>
                                        <td><code>{{ $project->project_id }}</code></td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('dashboard.projects.show', $project) }}"><i class="bx bx-show me-1"></i>{{ __('View') }}</a>
                                                    <a class="dropdown-item" href="{{ route('dashboard.projects.edit', $project) }}"><i class="bx bx-edit-alt me-1"></i>{{ __('Edit') }}</a>
                                                    <form action="{{ route('dashboard.projects.destroy', $project) }}" method="POST" class="d-inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{ __('Are you sure?') }}')">
                                                            <i class="bx bx-trash me-1"></i>{{ __('Delete') }}
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">{{ __('No projects found') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($projects->hasPages())
                        <div class="card-footer">{{ $projects->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

