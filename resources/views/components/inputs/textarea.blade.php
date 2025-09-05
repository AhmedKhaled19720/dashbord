@php
    $name = $name ?? '';
    $label = $label ?? '';
    $isRequired = $isRequired ?? false;
    $width = $width ?? 'col-12';
    $value = $value ?? '';
    $placeholder = $placeholder ?? '';
    $rows = $rows ?? 3;
@endphp

<div class="{{ $width }}">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($isRequired)
            <span class="text-danger">*</span>
        @endif
    </label>
    <textarea 
        class="form-control @error($name) is-invalid @enderror" 
        id="{{ $name }}" 
        name="{{ $name }}" 
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $isRequired ? 'required' : '' }}
    >{{ $value }}</textarea>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>