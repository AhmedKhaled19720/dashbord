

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
        
        <div class="col-md-6">
            <label for="type" class="form-label">{{ __('User Type') }} <span class="text-danger">*</span></label>
            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                <option value="">{{ __('Select User Type') }}</option>
                @foreach($userTypes as $type)
                    <option value="{{ $type->value }}" 
                        {{ (isset($user) && $user->type === $type) || old('type') === $type->value ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $type->value)) }}
                    </option>
                @endforeach
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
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