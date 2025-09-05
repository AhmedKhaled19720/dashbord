@php
    $name = $name ?? '';
    $label = $label ?? '';
    $isRequired = $isRequired ?? false;
    $width = $width ?? 'col-12';
    $checked = $checked ?? false;
    $helpText = $helpText ?? '';
    $id = $id ?? $name;
@endphp

<div class="{{ $width }}">
    <div class="form-check">
        <input 
            class="form-check-input @error($name) is-invalid @enderror" 
            type="checkbox" 
            id="{{ $id }}" 
            name="{{ $name }}" 
            value="1"
            {{ $checked ? 'checked' : '' }}
            {{ $isRequired ? 'required' : '' }}
        >
        <label class="form-check-label" for="{{ $id }}">
            {{ $label }}
            @if($isRequired)
                <span class="text-danger">*</span>
            @endif
        </label>
        @if($helpText)
            <div class="form-text">{{ $helpText }}</div>
        @endif
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>