@extends('dashboard.layouts.app')
@section('title', __('Activity Logs'))

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Activity Logs') }}</li>
        </ol>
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="bx bx-history me-2"></i>{{ __('Activity Logs') }}
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="card mb-3 collapse {{ request()->hasAny(['user_id', 'event', 'date_from', 'date_to', 'search']) ? 'show' : '' }}" id="filtersCollapse">
                        <div class="card-body">
                            <form method="GET" action="{{ route('dashboard.activity-logs.index') }}" id="filtersForm">
                                <div class="row g-3">
                                    <!-- User Filter -->
                                    <div class="col-md-3">
                                        <label for="user_id" class="form-label">{{ __('User') }}</label>
                                        <select class="form-select" id="user_id" name="user_id">
                                            <option value="">{{ __('All Users') }}</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} ({{ $user->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Event Filter -->
                                    <div class="col-md-2">
                                        <label for="event" class="form-label">{{ __('Event') }}</label>
                                        <select class="form-select" id="event" name="event">
                                            <option value="">{{ __('All Events') }}</option>
                                            <option value="created" {{ request('event') == 'created' ? 'selected' : '' }}>{{ __('Created') }}</option>
                                            <option value="updated" {{ request('event') == 'updated' ? 'selected' : '' }}>{{ __('Updated') }}</option>
                                            <option value="deleted" {{ request('event') == 'deleted' ? 'selected' : '' }}>{{ __('Deleted') }}</option>
                                            <option value="login" {{ request('event') == 'login' ? 'selected' : '' }}>{{ __('Login') }}</option>
                                            <option value="logout" {{ request('event') == 'logout' ? 'selected' : '' }}>{{ __('Logout') }}</option>
                                        </select>
                                    </div>

                                    <!-- Date From -->
                                    <div class="col-md-2">
                                        <label for="date_from" class="form-label">{{ __('Date From') }}</label>
                                        <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                                    </div>

                                    <!-- Date To -->
                                    <div class="col-md-2">
                                        <label for="date_to" class="form-label">{{ __('Date To') }}</label>
                                        <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                                    </div>

                                    <!-- Search -->
                                    <div class="col-md-3">
                                        <label for="search" class="form-label">{{ __('Search') }}</label>
                                        <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="{{ __('Search in description') }}">
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-12">
                                        <div class="d-flex gap-2">
                                            @include('dashboard.components.button', [
                                                'type' => 'submit',
                                                'variant' => 'primary',
                                                'icon' => 'bx bx-search',
                                                'label' => __('Search'),
                                                'class' => ''
                                            ])
                                            @include('dashboard.components.button', [
                                                'type' => 'link',
                                                'variant' => 'secondary',
                                                'icon' => 'bx bx-x',
                                                'label' => __('Clear Filters'),
                                                'href' => route('dashboard.activity-logs.index'),
                                                'class' => ''
                                            ])
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('User') }}</th>
                                    <th>{{ __('Event') }}</th>
                                    <th>{{ __('Description') }}</th>
                                    <th>{{ __('Changes') }}</th>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                    <tr>
                                        <td>
                                            @if($log->causer)
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-2">
                                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                                            {{ substr($log->causer->name, 0, 1) }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <div class="fw-medium">{{ $log->causer->name }}</div>
                                                        <small class="text-muted">{{ $log->causer->email }}</small>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">{{ __('System') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $eventColors = [
                                                    'created' => 'success',
                                                    'updated' => 'primary',
                                                    'deleted' => 'danger'
                                                ];
                                                
                                                // Check if it's login/logout from description
                                                $isLogin = str_contains(strtolower($log->description ?? ''), 'logged in');
                                                $isLogout = str_contains(strtolower($log->description ?? ''), 'logged out');
                                                
                                                if ($isLogin) {
                                                    $eventName = __('Login');
                                                    $color = 'info';
                                                } elseif ($isLogout) {
                                                    $eventName = __('Logout');
                                                    $color = 'warning';
                                                } else {
                                                    $eventName = ucfirst($log->event ?? 'N/A');
                                                    $color = $eventColors[$log->event] ?? 'secondary';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $color }}">
                                                {{ $eventName }}
                                            </span>
                                        </td>
                                        <td>{{ $log->description }}</td>
                                        <td>
                                            @if($log->changes && count($log->changes->get('attributes', [])) > 0)
                                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#changesModal{{ $log->id }}">
                                                    <i class="bx bx-show me-1"></i>{{ __('View Changes') }}
                                                </button>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>{{ $log->created_at->format('Y-m-d') }}</div>
                                            <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('dashboard.activity-logs.show', $log) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-show me-1"></i>{{ __('View') }}
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Changes Modal -->
                                    @if($log->changes && count($log->changes->get('attributes', [])) > 0)
                                        <div class="modal fade" id="changesModal{{ $log->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{ __('Changes') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6 class="text-danger">{{ __('Old Values') }}</h6>
                                                                <pre class="bg-light p-3 rounded">{{ json_encode($log->changes->get('old', []), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6 class="text-success">{{ __('New Values') }}</h6>
                                                                <pre class="bg-light p-3 rounded">{{ json_encode($log->changes->get('attributes', []), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bx bx-info-circle me-2"></i>{{ __('No activity logs found.') }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($logs->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $logs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

