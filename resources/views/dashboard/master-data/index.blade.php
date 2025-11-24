@extends('dashboard.layouts.app')
@section('title', ucfirst($key))
@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ ucfirst($key) }}</li>
        </ol>
        <button type="button" 
                class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" 
                data-bs-toggle="collapse" 
                data-bs-target="#filtersCollapse" 
                aria-expanded="{{ request()->hasAny(['search', 'status', 'date_from', 'date_to']) ? 'true' : 'false' }}"
                id="filtersToggle">
            <i class="bx bx-filter-alt"></i>
            <span>{{ __('Filters') }}</span>
            @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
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

    @include('dashboard.master-data.filters', ['key' => $key])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">{{ ucfirst($key) }}</h4>
                    @can('master-data.create')
                        <a href="{{ route('dashboard.master-data.create', $key) }}" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i>{{ __('Add') }}
                        </a>
                    @endcan
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Image') }}</th>
                                    @if($key !== 'partners')
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Description') }}</th>
                                        <th>{{ __('Value') }}</th>
                                        <th>{{ __('Status') }}</th>
                                    @endif
                                    <th>{{ __('Created At') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($items as $item)
                                    <tr>
                                        <td>
                                            @if($item->value && Storage::disk('public')->exists($item->value))
                                                <img src="{{ Storage::url($item->value) }}" alt="{{ $item->name ?? 'Partner' }}" 
                                                     style="max-width: 80px; max-height: 80px; object-fit: cover;" 
                                                     class="img-thumbnail">
                                            @else
                                                <span class="badge bg-secondary">{{ __('No Image') }}</span>
                                            @endif
                                        </td>
                                        @if($key !== 'partners')
                                            <td>{{ $item->name }}</td>
                                            <td>{{ Str::limit($item->description ?? __('N/A'), 50) }}</td>
                                            <td>{{ Str::limit($item->value ?? __('N/A'), 30) }}</td>
                                            <td>
                                                @if($item->is_active)
                                                    <span class="badge bg-success">{{ __('Active') }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ __('Inactive') }}</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td>{{ $item->created_at->format('Y-m-d H:i:s') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.master-data.show', [$key, $item]) }}">
                                                        <i class="bx bx-show me-1"></i> {{ __('View') }}
                                                    </a>
                                                    @can('master-data.edit')
                                                        <a class="dropdown-item"
                                                            href="{{ route('dashboard.master-data.edit', [$key, $item]) }}">
                                                            <i class="bx bx-edit-alt me-1"></i> {{ __('Edit') }}
                                                        </a>
                                                    @endcan
                                                    @can('master-data.delete')
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ route('dashboard.master-data.destroy', [$key, $item]) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger"
                                                                onclick="return confirm('{{ __('Are you sure you want to delete this item?') }}')">
                                                                <i class="bx bx-trash me-1"></i> {{ __('Delete') }}
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $key === 'partners' ? '3' : '7' }}" class="text-center">{{ __('No items found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($items->hasPages())
                        <div class="card-footer">
                            {{ $items->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

