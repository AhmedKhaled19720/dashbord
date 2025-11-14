@extends('dashboard.layouts.app')
@section('title', __('Activity Log Details'))

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.activity-logs.index') }}">{{ __('Activity Logs') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="bx bx-info-circle me-2"></i>{{ __('Activity Log Details') }}
                    </h4>
                    <a href="{{ route('dashboard.activity-logs.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <h6 class="mb-3">{{ __('User Information') }}</h6>
                                    @if($activityLog->causer)
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avatar avatar-lg me-3">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ substr($activityLog->causer->name, 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $activityLog->causer->name }}</div>
                                                <small class="text-muted">{{ $activityLog->causer->email }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">{{ __('System') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <h6 class="mb-3">{{ __('Activity Information') }}</h6>
                                    <div class="mb-2">
                                        <strong>{{ __('Event:') }}</strong>
                                        <span class="badge bg-{{ $activityLog->event === 'created' ? 'success' : ($activityLog->event === 'updated' ? 'primary' : 'danger') }}">
                                            {{ ucfirst($activityLog->event) }}
                                        </span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>{{ __('Description:') }}</strong>
                                        <div>{{ $activityLog->description }}</div>
                                    </div>
                                    <div class="mb-2">
                                        <strong>{{ __('Date:') }}</strong>
                                        <div>{{ $activityLog->created_at->format('Y-m-d H:i:s') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($activityLog->changes && count($activityLog->changes->get('attributes', [])) > 0)
                            <div class="col-12">
                                <div class="card border">
                                    <div class="card-header">
                                        <h6 class="mb-0">{{ __('Changes') }}</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6 class="text-danger mb-3">{{ __('Old Values') }}</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>{{ __('Field') }}</th>
                                                                <th>{{ __('Value') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($activityLog->changes->get('old', []) as $key => $value)
                                                                <tr>
                                                                    <td><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></td>
                                                                    <td>{{ is_bool($value) ? ($value ? __('Yes') : __('No')) : ($value ?? '-') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-success mb-3">{{ __('New Values') }}</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>{{ __('Field') }}</th>
                                                                <th>{{ __('Value') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($activityLog->changes->get('attributes', []) as $key => $value)
                                                                <tr>
                                                                    <td><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></td>
                                                                    <td>{{ is_bool($value) ? ($value ? __('Yes') : __('No')) : ($value ?? '-') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($activityLog->properties && count($activityLog->properties) > 0)
                            <div class="col-12">
                                <div class="card border">
                                    <div class="card-header">
                                        <h6 class="mb-0">{{ __('Additional Properties') }}</h6>
                                    </div>
                                    <div class="card-body">
                                        <pre class="bg-light p-3 rounded">{{ json_encode($activityLog->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

