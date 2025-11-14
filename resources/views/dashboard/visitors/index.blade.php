@extends('dashboard.layouts.app')
@section('title', __('Visitor Statistics'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Visitors') }}</li>
        </ol>
        <button type="button" 
                class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" 
                data-bs-toggle="collapse" 
                data-bs-target="#filtersCollapse" 
                aria-expanded="{{ request()->hasAny(['start_date', 'end_date', 'type', 'ip', 'endpoint']) ? 'true' : 'false' }}"
                id="filtersToggle">
            <i class="bx bx-filter-alt"></i>
            <span>{{ __('Filters') }}</span>
            @if(request()->hasAny(['start_date', 'end_date', 'type', 'ip', 'endpoint']))
                <span class="badge bg-primary ms-1">{{ __('Active') }}</span>
            @endif
        </button>
    </nav>
@endsection

@section('content')
    @include('dashboard.visitors.filters')

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">{{ __('Total Visits') }}</h6>
                            <h3 class="mb-0">{{ number_format($totalVisits) }}</h3>
                        </div>
                        <div class="avatar" style="width: 48px; height: 48px; background: var(--bs-primary);">
                            <i class="bx bx-trending-up text-white fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">{{ __('API Visits') }}</h6>
                            <h3 class="mb-0">{{ number_format($apiVisits) }}</h3>
                        </div>
                        <div class="avatar" style="width: 48px; height: 48px; background: var(--bs-info);">
                            <i class="bx bx-code-alt text-white fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">{{ __('Web Visits') }}</h6>
                            <h3 class="mb-0">{{ number_format($webVisits) }}</h3>
                        </div>
                        <div class="avatar" style="width: 48px; height: 48px; background: var(--bs-success);">
                            <i class="bx bx-globe text-white fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">{{ __('Unique IPs') }}</h6>
                            <h3 class="mb-0">{{ number_format($uniqueIPs) }}</h3>
                        </div>
                        <div class="avatar" style="width: 48px; height: 48px; background: var(--bs-warning);">
                            <i class="bx bx-user text-white fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('Top IPs') }}</h5>
                </div>
                <div class="card-body">
                    @if($topIPs->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($topIPs as $ip)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('dashboard.visitors.show', $ip->ip_address) }}" class="text-decoration-none">
                                        <i class="bx bx-network-chart me-2"></i>{{ $ip->ip_address }}
                                    </a>
                                    <span class="badge bg-primary">{{ number_format($ip->visits) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">{{ __('No data available') }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('Top Endpoints') }}</h5>
                </div>
                <div class="card-body">
                    @if($topEndpoints->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($topEndpoints as $endpoint)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <code class="text-truncate" style="max-width: 70%;">{{ $endpoint->endpoint }}</code>
                                    <span class="badge bg-info">{{ number_format($endpoint->visits) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">{{ __('No data available') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Visits -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">{{ __('Recent Visits') }}</h5>
        </div>
        <div class="card-body">
            @if($recentVisits->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>{{ __('IP Address') }}</th>
                                <th>{{ __('Endpoint') }}</th>
                                <th>{{ __('Method') }}</th>
                                <th>{{ __('Device Type') }}</th>
                                <th>{{ __('Browser') }}</th>
                                <th>{{ __('Response Time') }}</th>
                                <th>{{ __('Visited At') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentVisits as $visit)
                                <tr>
                                    <td>
                                        <a href="{{ route('dashboard.visitors.show', $visit->ip_address) }}" class="text-decoration-none">
                                            {{ $visit->ip_address }}
                                        </a>
                                        @if($visit->is_api)
                                            <span class="badge bg-info ms-1">API</span>
                                        @endif
                                    </td>
                                    <td><code class="small">{{ Str::limit($visit->endpoint, 30) }}</code></td>
                                    <td><span class="badge bg-secondary">{{ $visit->method }}</span></td>
                                    <td>{{ $visit->device_type ?? __('N/A') }}</td>
                                    <td>{{ $visit->browser ?? __('N/A') }}</td>
                                    <td>{{ $visit->response_time ? number_format($visit->response_time) . ' ms' : __('N/A') }}</td>
                                    <td>{{ $visit->visited_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bx bx-user-x fs-1 text-muted"></i>
                    <p class="text-muted mt-3">{{ __('No visits found') }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection

