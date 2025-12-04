@extends('dashboard.layouts.app')
@section('title', __('Service Details'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.services.index') }}">{{ __('Services') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.services.edit', $service) }}" class="btn btn-primary">
                <i class="bx bx-edit me-1"></i>{{ __('Edit Service') }}
            </a>
            <a href="{{ route('dashboard.services.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
            </a>
        </div>
    </nav>
@endsection

@section('content')
    @include('dashboard.components.errors')

    <!-- Service Info Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ $service->getTranslation('title', app()->getLocale()) }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>{{ __('Title (Arabic)') }}:</strong>
                            <p>{{ $service->getTranslation('title', 'ar') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>{{ __('Title (English)') }}:</strong>
                            <p>{{ $service->getTranslation('title', 'en') }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <strong>{{ __('Slug') }}:</strong>
                            <p><code>{{ $service->slug }}</code></p>
                        </div>
                        <div class="col-md-6">
                            <strong>{{ __('Description') }}:</strong>
                            <p>{{ $service->getTranslation('description', app()->getLocale()) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs for Related Items -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="projects-tab" data-bs-toggle="tab" data-bs-target="#projects" type="button" role="tab">
                                <i class="bx bx-briefcase me-1"></i>{{ __('Projects') }}
                                <span class="badge bg-primary ms-1">{{ $service->projects->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="blogs-tab" data-bs-toggle="tab" data-bs-target="#blogs" type="button" role="tab">
                                <i class="bx bx-news me-1"></i>{{ __('Blogs') }}
                                <span class="badge bg-primary ms-1">{{ $service->blogs->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="faqs-tab" data-bs-toggle="tab" data-bs-target="#faqs" type="button" role="tab">
                                <i class="bx bx-help-circle me-1"></i>{{ __('FAQs') }}
                                <span class="badge bg-primary ms-1">{{ $service->faqs->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="outputs-tab" data-bs-toggle="tab" data-bs-target="#outputs" type="button" role="tab">
                                <i class="bx bx-list-check me-1"></i>{{ __('Service Outputs') }}
                                <span class="badge bg-primary ms-1">{{ $service->serviceOutputs->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="methodology-tab" data-bs-toggle="tab" data-bs-target="#methodology" type="button" role="tab">
                                <i class="bx bx-list-ol me-1"></i>{{ __('Methodology') }}
                                <span class="badge bg-primary ms-1">{{ $service->serviceMethodology->count() }}</span>
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Projects Tab -->
                        <div class="tab-pane fade show active" id="projects" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Projects') }}</h5>
                                <a href="{{ route('dashboard.projects.create', ['service_id' => $service->id]) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-plus me-1"></i>{{ __('Add Project') }}
                                </a>
                            </div>
                            @if($service->projects->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Title') }}</th>
                                                <th>{{ __('Client') }}</th>
                                                <th>{{ __('Location') }}</th>
                                                <th>{{ __('Project ID') }}</th>
                                                <th>{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($service->projects as $project)
                                                <tr>
                                                    <td>{{ $project->getTranslation('title', app()->getLocale()) }}</td>
                                                    <td>{{ $project->getTranslation('client', app()->getLocale()) }}</td>
                                                    <td>{{ $project->getTranslation('location', app()->getLocale()) }}</td>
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
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bx bx-info-circle me-1"></i>{{ __('No projects found.') }}
                                    <a href="{{ route('dashboard.projects.create', ['service_id' => $service->id]) }}" class="alert-link">{{ __('Add one now') }}</a>
                                </div>
                            @endif
                        </div>

                        <!-- Blogs Tab -->
                        <div class="tab-pane fade" id="blogs" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Blogs') }}</h5>
                                <a href="{{ route('dashboard.blogs.create', ['service_id' => $service->id]) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-plus me-1"></i>{{ __('Add Blog') }}
                                </a>
                            </div>
                            @if($service->blogs->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Title') }}</th>
                                                <th>{{ __('Slug') }}</th>
                                                <th>{{ __('Created At') }}</th>
                                                <th>{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($service->blogs as $blog)
                                                <tr>
                                                    <td>{{ $blog->getTranslation('title', app()->getLocale()) }}</td>
                                                    <td><code>{{ $blog->slug }}</code></td>
                                                    <td>{{ $blog->created_at->format('Y-m-d H:i') }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="bx bx-dots-vertical-rounded"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item" href="{{ route('dashboard.blogs.show', $blog) }}"><i class="bx bx-show me-1"></i>{{ __('View') }}</a>
                                                                <a class="dropdown-item" href="{{ route('dashboard.blogs.edit', $blog) }}"><i class="bx bx-edit-alt me-1"></i>{{ __('Edit') }}</a>
                                                                <form action="{{ route('dashboard.blogs.destroy', $blog) }}" method="POST" class="d-inline">
                                                                    @csrf @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{ __('Are you sure?') }}')">
                                                                        <i class="bx bx-trash me-1"></i>{{ __('Delete') }}
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bx bx-info-circle me-1"></i>{{ __('No blogs found.') }}
                                    <a href="{{ route('dashboard.blogs.create', ['service_id' => $service->id]) }}" class="alert-link">{{ __('Add one now') }}</a>
                                </div>
                            @endif
                        </div>

                        <!-- FAQs Tab -->
                        <div class="tab-pane fade" id="faqs" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('FAQs') }}</h5>
                                <a href="{{ route('dashboard.faqs.create', ['service_id' => $service->id]) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-plus me-1"></i>{{ __('Add FAQ') }}
                                </a>
                            </div>
                            @if($service->faqs->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Question') }}</th>
                                                <th>{{ __('Created At') }}</th>
                                                <th>{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($service->faqs as $faq)
                                                <tr>
                                                    <td>{{ Str::limit($faq->getTranslation('question', app()->getLocale()), 60) }}</td>
                                                    <td>{{ $faq->created_at->format('Y-m-d H:i') }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="bx bx-dots-vertical-rounded"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item" href="{{ route('dashboard.faqs.show', $faq) }}"><i class="bx bx-show me-1"></i>{{ __('View') }}</a>
                                                                <a class="dropdown-item" href="{{ route('dashboard.faqs.edit', $faq) }}"><i class="bx bx-edit-alt me-1"></i>{{ __('Edit') }}</a>
                                                                <form action="{{ route('dashboard.faqs.destroy', $faq) }}" method="POST" class="d-inline">
                                                                    @csrf @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{ __('Are you sure?') }}')">
                                                                        <i class="bx bx-trash me-1"></i>{{ __('Delete') }}
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bx bx-info-circle me-1"></i>{{ __('No FAQs found.') }}
                                    <a href="{{ route('dashboard.faqs.create', ['service_id' => $service->id]) }}" class="alert-link">{{ __('Add one now') }}</a>
                                </div>
                            @endif
                        </div>

                        <!-- Service Outputs Tab -->
                        <div class="tab-pane fade" id="outputs" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Service Outputs') }}</h5>
                                <a href="{{ route('dashboard.service-outputs.create', ['service_id' => $service->id]) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-plus me-1"></i>{{ __('Add Output') }}
                                </a>
                            </div>
                            @if($service->serviceOutputs->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Number') }}</th>
                                                <th>{{ __('Title') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($service->serviceOutputs->sortBy('number') as $output)
                                                <tr>
                                                    <td><span class="badge bg-primary">{{ $output->number }}</span></td>
                                                    <td>{{ $output->getTranslation('title', app()->getLocale()) }}</td>
                                                    <td>{{ Str::limit($output->getTranslation('description', app()->getLocale()), 50) }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="bx bx-dots-vertical-rounded"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item" href="{{ route('dashboard.service-outputs.show', $output) }}"><i class="bx bx-show me-1"></i>{{ __('View') }}</a>
                                                                <a class="dropdown-item" href="{{ route('dashboard.service-outputs.edit', $output) }}"><i class="bx bx-edit-alt me-1"></i>{{ __('Edit') }}</a>
                                                                <form action="{{ route('dashboard.service-outputs.destroy', $output) }}" method="POST" class="d-inline">
                                                                    @csrf @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{ __('Are you sure?') }}')">
                                                                        <i class="bx bx-trash me-1"></i>{{ __('Delete') }}
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bx bx-info-circle me-1"></i>{{ __('No outputs found.') }}
                                    <a href="{{ route('dashboard.service-outputs.create', ['service_id' => $service->id]) }}" class="alert-link">{{ __('Add one now') }}</a>
                                </div>
                            @endif
                        </div>

                        <!-- Service Methodology Tab -->
                        <div class="tab-pane fade" id="methodology" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Service Methodology') }}</h5>
                                <a href="{{ route('dashboard.service-methodology.create', ['service_id' => $service->id]) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-plus me-1"></i>{{ __('Add Step') }}
                                </a>
                            </div>
                            @if($service->serviceMethodology->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Step') }}</th>
                                                <th>{{ __('Title') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($service->serviceMethodology->sortBy('step_number') as $step)
                                                <tr>
                                                    <td><span class="badge bg-primary">{{ $step->step_number }}</span></td>
                                                    <td>{{ $step->getTranslation('title', app()->getLocale()) }}</td>
                                                    <td>{{ Str::limit($step->getTranslation('description', app()->getLocale()), 50) }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                <i class="bx bx-dots-vertical-rounded"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item" href="{{ route('dashboard.service-methodology.show', $step) }}"><i class="bx bx-show me-1"></i>{{ __('View') }}</a>
                                                                <a class="dropdown-item" href="{{ route('dashboard.service-methodology.edit', $step) }}"><i class="bx bx-edit-alt me-1"></i>{{ __('Edit') }}</a>
                                                                <form action="{{ route('dashboard.service-methodology.destroy', $step) }}" method="POST" class="d-inline">
                                                                    @csrf @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('{{ __('Are you sure?') }}')">
                                                                        <i class="bx bx-trash me-1"></i>{{ __('Delete') }}
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bx bx-info-circle me-1"></i>{{ __('No methodology steps found.') }}
                                    <a href="{{ route('dashboard.service-methodology.create', ['service_id' => $service->id]) }}" class="alert-link">{{ __('Add one now') }}</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@php
    use Illuminate\Support\Str;
@endphp
