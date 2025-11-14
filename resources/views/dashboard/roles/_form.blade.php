<form action="{{ isset($role) ? route('dashboard.roles.update', $role) : route('dashboard.roles.store') }}" method="POST">
    @csrf
    @if(isset($role))
        @method('PUT')
    @endif

    @include('dashboard.components.inputs.text', [
        'name' => 'name',
        'label' => __('Role Name'),
        'width' => 12,
        'value' => isset($role) ? old('name', $role->name) : old('name'),
        'placeholder' => 'e.g., editor, manager',
        'isRequired' => true,
    ])
    @if(!isset($role))
        <small class="form-text text-muted mb-3 d-block">{{ __('Enter a unique role name (lowercase, use underscores for spaces)') }}</small>
    @endif

    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bx bx-shield me-2"></i>{{ __('Permissions') }}
            </h5>
            <div class="d-flex gap-2">
                @include('dashboard.components.button', [
                    'type' => 'button',
                    'variant' => 'outline-primary',
                    'size' => 'sm',
                    'icon' => 'bx bx-check-square',
                    'label' => __('Select All'),
                    'attributes' => ['onclick' => 'selectAllPermissions()'],
                ])
                @include('dashboard.components.button', [
                    'type' => 'button',
                    'variant' => 'outline-secondary',
                    'size' => 'sm',
                    'icon' => 'bx bx-square',
                    'label' => __('Deselect All'),
                    'attributes' => ['onclick' => 'deselectAllPermissions()'],
                ])
            </div>
        </div>
        <div class="row g-3">
            @foreach ($permissions as $group => $groupPermissions)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border shadow-sm permission-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                <span class="text-capitalize fw-semibold" style="font-size: 0.875rem;">
                                    <i class="bx bx-shield me-1 text-primary" style="font-size: 0.75rem;"></i>{{ str_replace('_', ' ', $group) }}
                                </span>
                                <span class="badge bg-label-primary" style="font-size: 0.7rem; padding: 0.25rem 0.5rem;">{{ count($groupPermissions) }}</span>
                            </div>
                            <div class="permission-list">
                                @foreach ($groupPermissions as $permission)
                                    <div class="permission-item form-check mb-2 p-2 rounded">
                                        <input class="form-check-input" type="checkbox"
                                            name="permissions[]" value="{{ $permission->id }}"
                                            id="permission_{{ $permission->id }}"
                                            {{ (isset($rolePermissionIds) && in_array($permission->id, $rolePermissionIds)) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-normal cursor-pointer w-100"
                                            for="permission_{{ $permission->id }}">
                                            <span class="text-capitalize">{{ str_replace($group . '.', '', $permission->name) }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        @include('dashboard.components.button', [
            'type' => 'link',
            'variant' => 'secondary',
            'icon' => 'bx bx-x',
            'label' => __('Cancel'),
            'href' => route('dashboard.roles.index'),
        ])
        @include('dashboard.components.button', [
            'type' => 'submit',
            'variant' => 'primary',
            'icon' => isset($role) ? 'bx bx-save' : 'bx bx-plus',
            'label' => isset($role) ? __('Update Role') : __('Create Role'),
            'class' => '',
        ])
    </div>
</form>

<style>
    .permission-card {
        transition: all 0.3s ease;
        border-color: rgba(var(--bs-primary-rgb), 0.2);
    }

    .permission-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem color-mix(in sRGB, var(--bs-primary) 20%, transparent) !important;
        border-color: var(--bs-primary);
    }

    .permission-item {
        transition: all 0.2s ease;
        border-radius: 0.375rem;
    }

    .permission-item:hover {
        background-color: color-mix(in sRGB, var(--bs-primary) 5%, transparent);
    }

    .permission-item label {
        cursor: pointer;
        user-select: none;
    }

    .permission-item input[type="checkbox"]:checked+label {
        color: var(--bs-primary);
        font-weight: 500;
    }

    .permission-item input[type="checkbox"]:checked {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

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

