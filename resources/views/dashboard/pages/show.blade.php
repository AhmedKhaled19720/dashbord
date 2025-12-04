@extends('dashboard.layouts.app')
@section('title', __('Page Details'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.pages.index') }}">{{ __('Pages') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.pages.edit', $page) }}" class="btn btn-primary"><i class="bx bx-edit me-1"></i>{{ __('Edit') }}</a>
            <a href="{{ route('dashboard.page-sections.index', ['page_id' => $page->id]) }}" class="btn btn-info"><i class="bx bx-list-ul me-1"></i>{{ __('View Sections') }}</a>
            <a href="{{ route('dashboard.pages.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
        </div>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ __('Page Details') }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Page Type') }}:</strong><p><span class="badge bg-info">{{ ucfirst($page->page_type->value) }}</span></p></div>
                        <div class="col-md-6"><strong>{{ __('Reference ID') }}:</strong><p>{{ $page->reference_id ?? '-' }}</p></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>{{ __('Created At') }}:</strong><p>{{ $page->created_at->format('Y-m-d H:i:s') }}</p></div>
                        <div class="col-md-6"><strong>{{ __('Updated At') }}:</strong><p>{{ $page->updated_at->format('Y-m-d H:i:s') }}</p></div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5>{{ __('Page Sections') }} ({{ $page->pageSections->count() }})</h5>
                        <a href="{{ route('dashboard.page-sections.create', ['page_id' => $page->id]) }}" class="btn btn-sm btn-primary">
                            <i class="bx bx-plus me-1"></i>{{ __('Add Section') }}
                        </a>
                    </div>

                    @if($page->pageSections->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Order') }}</th>
                                        <th>{{ __('Section Key') }}</th>
                                        <th>{{ __('Data') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($page->pageSections->sortBy('order') as $section)
                                        <tr>
                                            <td><span class="badge bg-primary">{{ $section->order }}</span></td>
                                            <td><code>{{ $section->section_key }}</code></td>
                                            <td>
                                                <pre class="mb-0" style="max-width: 300px; overflow: auto;">{{ json_encode($section->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('dashboard.page-sections.show', $section) }}"><i class="bx bx-show me-1"></i>{{ __('View') }}</a>
                                                        <a class="dropdown-item" href="{{ route('dashboard.page-sections.edit', $section) }}"><i class="bx bx-edit-alt me-1"></i>{{ __('Edit') }}</a>
                                                        <form action="{{ route('dashboard.page-sections.destroy', $section) }}" method="POST" class="d-inline">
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
                            <i class="bx bx-info-circle me-1"></i>{{ __('No sections found for this page.') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

