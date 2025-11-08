

<form action="{{ isset($user) ? route('dashboard.users.update', $user) : route('dashboard.users.store') }}" method="POST">
    @csrf
    @if(isset($user))
        @method('PUT')
    @endif

    <div class="row g-3 mb-3">
        @include('dashboard.components.inputs.text', [
            'name' => 'name',
            'label' => __('Name'),
            'isRequired' => true,
            'width' => 6,
            'value' => isset($user) ? $user->name : old('name')
        ])

        @include('dashboard.components.inputs.email', [
            'name' => 'email',
            'label' => __('Email'),
            'isRequired' => true,
            'width' => 6,
            'value' => isset($user) ? $user->email : old('email')
        ])

        @include('dashboard.components.inputs.text', [
            'name' => 'phone',
            'label' => __('Phone'),
            'isRequired' => false,
            'width' => 6,
            'value' => isset($user) ? $user->phone : old('phone')
        ])

        @include('dashboard.components.inputs.code', [
            'name' => 'code',
            'label' => __('Code'),
            'isRequired' => false,
            'width' => 6,
            'tableName' => 'users',
            'value' => isset($user) ? $user->code : old('code')
        ])

        @include('dashboard.components.inputs.select', [
            'name' => 'role',
            'label' => __('Role'),
            'isRequired' => true,
            'width' => 'col-md-6',
            'options' => $roles->pluck('name', 'id')->map(function($name) {
                return ucfirst(str_replace('_', ' ', $name));
            })->toArray(),
            'value' => isset($user) && $user->roles->count() > 0 ? $user->roles->first()->id : old('role'),
            'placeholder' => __('Select Role')
        ])
    </div>

    <div class="row g-3 mb-3">
        @include('dashboard.components.inputs.password', [
            'name' => 'password',
            'label' => __('Password'),
            'isRequired' => !isset($user),
            'width' => 6,
            'placeholder' => isset($user) ? __('Leave empty to keep current password') : __('Enter password')
        ])

        @include('dashboard.components.inputs.password', [
            'name' => 'password_confirmation',
            'label' => __('Confirm Password'),
            'isRequired' => !isset($user),
            'width' => 6,
            'placeholder' => __('Confirm password')
        ])

        @if(isset($user))
            <div class="col-md-12">
                <small class="form-text text-muted">{{ __('Leave password fields empty to keep current password') }}</small>
            </div>
        @endif

        @include('dashboard.components.inputs.switch', [
            'name' => 'is_active',
            'label' => __('Status'),
            'isRequired' => false,
            'width' => 6,
            'value' => isset($user) ? ($user->is_active ? 1 : 0) : (old('is_active') ? 1 : 0),
            'switchLabel' => __('Active'),
            'helpText' => __('Toggle to activate or deactivate user')
        ])
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="bx bx-{{ isset($user) ? 'save' : 'plus' }} me-1"></i>
            {{ isset($user) ? __('Update') : __('Create') }}
        </button>
        <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary">
            <i class="bx bx-arrow-back me-1"></i>
            {{ __('Back') }}
        </a>
    </div>
</form>

<script>
function togglePassword(fieldName) {
    const passwordInput = document.getElementById(fieldName);
    const icon = document.getElementById(fieldName + '_icon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bx-hide');
        icon.classList.add('bx-show');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('bx-show');
        icon.classList.add('bx-hide');
    }
}
</script>
