@extends('dashboard.layouts.app')
@section('title', 'Users')

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Users') }}</li>
        </ol>
        <button type="button" 
                class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" 
                data-bs-toggle="collapse" 
                data-bs-target="#filtersCollapse" 
                aria-expanded="{{ request()->hasAny(['search', 'role', 'status', 'date_from', 'date_to']) ? 'true' : 'false' }}"
                id="filtersToggle">
            <i class="bx bx-filter-alt"></i>
            <span>{{ __('Filters') }}</span>
            @if(request()->hasAny(['search', 'role', 'status', 'date_from', 'date_to']))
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

    @include('dashboard.users.filters')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">{{ __('Users') }}</h4>
                    @can('users.create')
                        <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i>{{ __('Add User') }}
                        </a>
                    @endcan
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Code') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Phone') }}</th>
                                    <th>{{ __('Role') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex justify-content-start align-items-center user-name">
                                                <div class="avatar-wrapper">
                                                    <div class="avatar avatar-sm me-3">
                                                        <span
                                                            class="avatar-initial rounded-circle bg-label-primary">{{ substr($user->name, 0, 1) }}</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <a href="#" class="text-body text-truncate">
                                                        <span class="fw-medium">{{ $user->name }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $user->code ?? __('N/A') }}</span>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone ?? __('N/A') }}</td>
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
                                        <td>
                                            @if($user->is_active)
                                                <span class="badge bg-success">{{ __('Active') }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ __('Inactive') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->created_at->format('Y-m-d H:i:s') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('dashboard.users.show', $user) }}">
                                                        <i class="bx bx-show me-1"></i> {{ __('View') }}
                                                    </a>
                                                    @can('users.edit')
                                                        <a class="dropdown-item"
                                                            href="{{ route('dashboard.users.edit', $user) }}">
                                                            <i class="bx bx-edit-alt me-1"></i> {{ __('Edit') }}
                                                        </a>
                                                    @endcan
                                                    @if(auth()->user()->hasRole('super_admin'))
                                                        @if ($user->id !== auth()->id())
                                                            <a class="dropdown-item" href="#"
                                                                onclick="openResetPasswordModal({{ $user->id }}, '{{ $user->name }}')">
                                                                <i class="bx bx-key me-1"></i> {{ __('Reset Password') }}
                                                            </a>
                                                        @endif
                                                    @endif
                                                    @can('users.delete')
                                                        @if ($user->id !== auth()->id())
                                                            <div class="dropdown-divider"></div>
                                                            <form action="{{ route('dashboard.users.destroy', $user) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger"
                                                                    onclick="return confirm('{{ __('Are you sure you want to delete this user?') }}')">
                                                                    <i class="bx bx-trash me-1"></i> {{ __('Delete') }}
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">{{ __('No users found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($users->hasPages())
                        <div class="card-footer">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Password Reset Modal -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resetPasswordModalLabel">{{ __('Reset Password') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="resetPasswordForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="reset_user_name" class="form-label">{{ __('User') }}</label>
                            <input type="text" class="form-control" id="reset_user_name" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="reset_password" class="form-label">{{ __('New Password') }} <span
                                    class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="reset_password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="reset_password_confirmation" class="form-label">{{ __('Confirm New Password') }}
                                <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="reset_password_confirmation"
                                name="password_confirmation" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Reset Password') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentUserId = null;

        function openResetPasswordModal(userId, userName) {
            currentUserId = userId;
            document.getElementById('reset_user_name').value = userName;
            document.getElementById('resetPasswordForm').reset();
            new bootstrap.Modal(document.getElementById('resetPasswordModal')).show();
        }

        document.getElementById('resetPasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const password = formData.get('password');
            const passwordConfirmation = formData.get('password_confirmation');

            if (password !== passwordConfirmation) {
                alert('{{ __('Passwords do not match') }}');
                return;
            }

            fetch(`/users/${currentUserId}/reset-password`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: JSON.stringify({
                        password: password,
                        password_confirmation: passwordConfirmation
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('{{ __('Password reset successfully') }}');
                        bootstrap.Modal.getInstance(document.getElementById('resetPasswordModal')).hide();
                    } else {
                        alert(data.error || '{{ __('An error occurred') }}');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('{{ __('An error occurred') }}');
                });
        });
    </script>
@endsection
