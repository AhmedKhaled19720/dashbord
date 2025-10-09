@php
    $width = $width ?? 12;
    $isRequired = $isRequired ?? false;
    $placeholder = $placeholder ?? '••••••••••••';
@endphp

<div class="col-md-{{ $width }}">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($isRequired)
            <span class="text-danger">*</span>
        @endif
    </label>
    <div class="input-group input-group-merge">
        <input 
            type="password" 
            class="form-control @error($name) is-invalid @enderror" 
            id="{{ $name }}" 
            name="{{ $name }}" 
            placeholder="{{ $placeholder }}"
            {{ $isRequired ? 'required' : '' }}
        >
        <span class="input-group-text cursor-pointer" onclick="togglePassword('{{ $name }}')">
            <i class="bx bx-hide" id="{{ $name }}_icon"></i>
        </span>
    </div>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>