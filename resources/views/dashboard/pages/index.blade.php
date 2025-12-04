@extends('dashboard.layouts.app')
@section('title', __('Pages'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Pages') }}</li>
        </ol>
        <a href="{{ route('dashboard.pages.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i>{{ __('Add Page') }}
        </a>
    </nav>
@endsection

@section('content')
    @include('dashboard.components.errors')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ __('Pages') }}</h4>
                </div>
                <div class="card-body">
                    <form method="GET" class="mb-3">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="{{ __('Search...') }}" value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select name="page_type" class="form-select">
                                    <option value="">{{ __('All Types') }}</option>
                                    @foreach($pageTypes as $type)
                                        <option value="{{ $type->value }}" {{ request('page_type') == $type->value ? 'selected' : '' }}>
                                            {{ ucfirst($type->value) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary me-2"><i class="bx bx-search me-1"></i>{{ __('Search') }}</button>
                                <a href="{{ route('dashboard.pages.index') }}" class="btn btn-secondary"><i class="bx bx-refresh me-1"></i>{{ __('Reset') }}</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Page Type') }}</th>
                                    <th>{{ __('Reference ID') }}</th>
                                    <th>{{ __('Sections Count') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pages as $page)
                                    <tr>
                                        <td>{{ $page->id }}</td>
                                        <td><span class="badge bg-info">{{ ucfirst($page->page_type->value) }}</span></td>
                                        <td>{{ $page->reference_id ?? '-' }}</td>
                                        <td><span class="badge bg-primary">{{ $page->pageSections->count() }}</span></td>
                                        <td>{{ $page->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('dashboard.pages.show', $page) }}"><i class="bx bx-show me-1"></i>{{ __('View') }}</a>
                                                    <a class="dropdown-item" href="{{ route('dashboard.pages.edit', $page) }}"><i class="bx bx-edit-alt me-1"></i>{{ __('Edit') }}</a>
                                                    <a class="dropdown-item" href="{{ route('dashboard.page-sections.index', ['page_id' => $page->id]) }}"><i class="bx bx-list-ul me-1"></i>{{ __('Sections') }}</a>
                                                    <form action="{{ route('dashboard.pages.destroy', $page) }}" method="POST" class="d-inline">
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
                                    <tr><td colspan="6" class="text-center">{{ __('No pages found') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($pages->hasPages())
                        <div class="card-footer">{{ $pages->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

