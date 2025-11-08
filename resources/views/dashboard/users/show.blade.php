@extends('dashboard.layouts.app')
@section('title', 'User Details')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                    <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.users.index') }}">{{ __('Users') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('User Details') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">{{ __('User Details') }}</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-primary btn-sm">
                            <i class="bx bx-edit me-1"></i>{{ __('Edit') }}
                        </a>
                        <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center mb-4">
                                <div class="avatar avatar-xl mx-auto mb-3">
                                    <span class="avatar-initial rounded-circle bg-label-primary" style="font-size: 2rem;">
                                        {{ substr($user->name, 0, 1) }}
                                    </span>
                                </div>
                                <h5 class="mb-0">{{ $user->name }}</h5>
                                <small class="text-muted">{{ $user->email }}</small>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td class="fw-medium">{{ __('Name') }}:</td>
                                            <td>{{ $user->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Code') }}:</td>
                                            <td><span class="badge bg-info">{{ $user->code ?? __('N/A') }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Email') }}:</td>
                                            <td>{{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Phone') }}:</td>
                                            <td>{{ $user->phone ?? __('N/A') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Status') }}:</td>
                                            <td>
                                                @if($user->is_active)
                                                    <span class="badge bg-success">{{ __('Active') }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ __('Inactive') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Role') }}:</td>
                                            <td>
                                                @if($user->roles->count() > 0)
                                                    @foreach($user->roles as $role)
                                                        <span class="badge bg-{{ $role->name === 'super_admin' ? 'danger' : ($role->name === 'admin' ? 'warning' : 'primary') }}">
                                                            {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                                        </span>
                                                    @endforeach
                                                @else
                                                    <span class="badge bg-secondary">{{ __('No Role') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Email Verified') }}:</td>
                                            <td>
                                                @if($user->email_verified_at)
                                                    <span class="badge bg-success">{{ __('Verified') }}</span>
                                                    <small class="text-muted d-block">{{ $user->email_verified_at->format('Y-m-d H:i:s') }}</small>
                                                @else
                                                    <span class="badge bg-warning">{{ __('Not Verified') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Created At') }}:</td>
                                            <td>{{ $user->created_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">{{ __('Updated At') }}:</td>
                                            <td>{{ $user->updated_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
