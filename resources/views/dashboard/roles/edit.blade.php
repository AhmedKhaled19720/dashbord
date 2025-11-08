@extends('dashboard.layouts.app')
@section('title', 'Edit Role')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.roles.index') }}">{{ __('Roles') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Edit Role') }}: {{ $role->name }}</li>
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
                    <h4 class="card-title">{{ __('Edit Role') }}: {{ $role->name }}</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.roles.show', $role) }}" class="btn btn-info btn-sm">
                            <i class="bx bx-show me-1"></i>{{ __('View') }}
                        </a>
                        <a href="{{ route('dashboard.roles.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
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

                    <form action="{{ route('dashboard.roles.update', $role) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('Role Name') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $role->name) }}" 
                                   placeholder="e.g., editor, manager" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label mb-0 fw-semibold">{{ __('Permissions') }}</label>
                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAllPermissions()">
                                        <i class="bx bx-check-square me-1"></i>{{ __('Select All') }}
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAllPermissions()">
                                        <i class="bx bx-square me-1"></i>{{ __('Deselect All') }}
                                    </button>
                                </div>
                            </div>
                            <div class="row g-3">
                                @foreach($permissions as $group => $groupPermissions)
                                    <div class="col-md-6 col-lg-4">
                                        <div class="card h-100 border shadow-sm">
                                            <div class="card-header bg-primary bg-opacity-10 border-bottom">
                                                <div class="d-flex align-items-center">
                                                    <i class="bx bx-shield me-2 text-primary"></i>
                                                    <h6 class="mb-0 fw-semibold text-capitalize">{{ str_replace('_', ' ', $group) }}</h6>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                @foreach($groupPermissions as $permission)
                                                    <div class="form-check mb-3">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="permissions[]" 
                                                               value="{{ $permission->id }}" 
                                                               id="permission_{{ $permission->id }}"
                                                               {{ in_array($permission->id, $rolePermissionIds) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-normal" for="permission_{{ $permission->id }}">
                                                            <span class="text-capitalize">{{ str_replace($group . '.', '', $permission->name) }}</span>
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('dashboard.roles.index') }}" class="btn btn-secondary">
                                <i class="bx bx-x me-1"></i>{{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>{{ __('Update Role') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectAllPermissions() {
            document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
                checkbox.checked = true;
            });
        }

        function deselectAllPermissions() {
            document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
                checkbox.checked = false;
            });
        }
    </script>
@endsection

