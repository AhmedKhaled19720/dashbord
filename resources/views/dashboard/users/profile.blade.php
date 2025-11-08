@extends('dashboard.layouts.app')
@section('title', 'Profile')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Profile') }}</li>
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
                    <h4 class="card-title">{{ __('My Profile') }}</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back me-1"></i>{{ __('Back to Users') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('dashboard.users.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.text', [
                                'name' => 'name',
                                'label' => __('Name'),
                                'isRequired' => true,
                                'width' => 6,
                                'value' => $user->name
                            ])
                            
                            @include('dashboard.components.inputs.email', [
                                'name' => 'email',
                                'label' => __('Email'),
                                'isRequired' => true,
                                'width' => 6,
                                'value' => $user->email
                            ])
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Code') }}</label>
                                <div class="form-control-plaintext">
                                    <span class="badge bg-info">{{ $user->code ?? __('N/A') }}</span>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Phone') }}</label>
                                <div class="form-control-plaintext">{{ $user->phone ?? __('N/A') }}</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Role') }}</label>
                                <div class="form-control-plaintext">
                                    @if($user->roles->count() > 0)
                                        @foreach($user->roles as $role)
                                            <span class="badge bg-{{ $role->name === 'super_admin' ? 'danger' : ($role->name === 'admin' ? 'warning' : 'primary') }}">
                                                {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="badge bg-secondary">{{ __('No Role') }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Member Since') }}</label>
                                <div class="form-control-plaintext">{{ $user->created_at->format('Y-m-d H:i:s') }}</div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h5 class="mb-3">{{ __('Change Password') }}</h5>
                        
                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.password', [
                                'name' => 'current_password',
                                'label' => __('Current Password'),
                                'isRequired' => true,
                                'width' => 6,
                            ])
                            
                            @include('dashboard.components.inputs.password', [
                                'name' => 'password',
                                'label' => __('New Password'),
                                'isRequired' => true,
                                'width' => 6,
                            ])
                            
                            @include('dashboard.components.inputs.password', [
                                'name' => 'password_confirmation',
                                'label' => __('Confirm New Password'),
                                'isRequired' => true,
                                'width' => 6,
                            ])
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>
                                {{ __('Update Profile') }}
                            </button>
                            <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary">
                                <i class="bx bx-arrow-back me-1"></i>
                                {{ __('Back') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

