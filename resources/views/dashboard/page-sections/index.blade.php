@extends('dashboard.layouts.app')
@section('title', __('Page Sections'))
@php
    use Illuminate\Support\Str;
@endphp

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.pages.index') }}">{{ __('Pages') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Page Sections') }}</li>
        </ol>
        <a href="{{ route('dashboard.page-sections.create', request()->only('page_id')) }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i>{{ __('Add Section') }}
        </a>
    </nav>
@endsection

@section('content')
    @include('dashboard.components.errors')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ __('Page Sections') }}</h4>
                </div>
                <div class="card-body">
                    <form method="GET" class="mb-3">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="{{ __('Search by key...') }}" value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select name="page_id" class="form-select">
                                    <option value="">{{ __('All Pages') }}</option>
                                    @foreach($pages as $page)
                                        <option value="{{ $page->id }}" {{ request('page_id') == $page->id ? 'selected' : '' }}>
                                            {{ ucfirst($page->page_type->value) }} #{{ $page->id }} @if($page->reference_id)(Ref: {{ $page->reference_id }})@endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary me-2"><i class="bx bx-search me-1"></i>{{ __('Search') }}</button>
                                <a href="{{ route('dashboard.page-sections.index') }}" class="btn btn-secondary"><i class="bx bx-refresh me-1"></i>{{ __('Reset') }}</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Order') }}</th>
                                    <th>{{ __('Section Key') }}</th>
                                    <th>{{ __('Page') }}</th>
                                    <th>{{ __('Data Preview') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sections as $section)
                                    <tr>
                                        <td><span class="badge bg-primary">{{ $section->order }}</span></td>
                                        <td><code>{{ $section->section_key }}</code></td>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst($section->page->page_type->value) }}</span>
                                            @if($section->page->reference_id)
                                                <small class="text-muted">(Ref: {{ $section->page->reference_id }})</small>
                                            @endif
                                        </td>
                                        <td>
                                            <pre class="mb-0" style="max-width: 200px; overflow: auto; font-size: 0.85em;">{{ Str::limit(json_encode($section->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), 100) }}</pre>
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
                                @empty
                                    <tr><td colspan="5" class="text-center">{{ __('No sections found') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($sections->hasPages())
                        <div class="card-footer">{{ $sections->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

