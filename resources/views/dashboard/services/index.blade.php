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
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Title') }}</th>
                                    <th>{{ __('Related Items') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($services as $service)
                                    <tr>
                                        <td>
                                            <strong>{{ $service->getTranslation('title', app()->getLocale()) }}</strong>
                                        </td>
                                        <td>
                                            <div class="related-items-container">
                                                <a href="{{ route('dashboard.projects.index', ['service_id' => $service->id]) }}" class="related-item-card related-item-projects">
                                                    <div class="related-item-icon">
                                                        <i class="bx bx-briefcase"></i>
                                                        <span class="related-item-count">{{ $service->projects_count ?? 0 }}</span>
                                                    </div>
                                                    <span class="related-item-text">{{ __('Projects') }}</span>
                                                </a>
                                                <a href="{{ route('dashboard.blogs.index', ['service_id' => $service->id]) }}" class="related-item-card related-item-blogs">
                                                    <div class="related-item-icon">
                                                        <i class="bx bx-news"></i>
                                                        <span class="related-item-count">{{ $service->blogs_count ?? 0 }}</span>
                                                    </div>
                                                    <span class="related-item-text">{{ __('Blogs') }}</span>
                                                </a>
                                                <a href="{{ route('dashboard.faqs.index', ['service_id' => $service->id]) }}" class="related-item-card related-item-faqs">
                                                    <div class="related-item-icon">
                                                        <i class="bx bx-help-circle"></i>
                                                        <span class="related-item-count">{{ $service->faqs_count ?? 0 }}</span>
                                                    </div>
                                                    <span class="related-item-text">{{ __('FAQs') }}</span>
                                                </a>
                                                <a href="{{ route('dashboard.service-outputs.index', ['service_id' => $service->id]) }}" class="related-item-card related-item-outputs">
                                                    <div class="related-item-icon">
                                                        <i class="bx bx-list-check"></i>
                                                        <span class="related-item-count">{{ $service->service_outputs_count ?? 0 }}</span>
                                                    </div>
                                                    <span class="related-item-text">{{ __('Outputs') }}</span>
                                                </a>
                                                <a href="{{ route('dashboard.service-methodology.index', ['service_id' => $service->id]) }}" class="related-item-card related-item-methodology">
                                                    <div class="related-item-icon">
                                                        <i class="bx bx-list-ol"></i>
                                                        <span class="related-item-count">{{ $service->service_methodology_count ?? 0 }}</span>
                                                    </div>
                                                    <span class="related-item-text">{{ __('Methodology') }}</span>
                                                </a>
                                            </div>
                                        </td>
                                        <td>{{ $service->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.services.show', $service) }}">
                                                        <i class="bx bx-show me-1"></i> {{ __('View') }}
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.services.edit', $service) }}">
                                                        <i class="bx bx-edit-alt me-1"></i> {{ __('Edit') }}
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <h6 class="dropdown-header">{{ __('Add Related Items') }}</h6>
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.projects.create', ['service_id' => $service->id]) }}">
                                                        <i class="bx bx-briefcase me-1"></i> {{ __('Add Project') }}
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.blogs.create', ['service_id' => $service->id]) }}">
                                                        <i class="bx bx-news me-1"></i> {{ __('Add Blog') }}
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.faqs.create', ['service_id' => $service->id]) }}">
                                                        <i class="bx bx-help-circle me-1"></i> {{ __('Add FAQ') }}
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.service-outputs.create', ['service_id' => $service->id]) }}">
                                                        <i class="bx bx-list-check me-1"></i> {{ __('Add Output') }}
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.service-methodology.create', ['service_id' => $service->id]) }}">
                                                        <i class="bx bx-list-ol me-1"></i> {{ __('Add Methodology Step') }}
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('dashboard.services.destroy', $service) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm('{{ __('Are you sure you want to delete this service?') }}')">
                                                            <i class="bx bx-trash me-1"></i> {{ __('Delete') }}
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">{{ __('No services found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($services->hasPages())
                        <div class="card-footer">
                            {{ $services->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
