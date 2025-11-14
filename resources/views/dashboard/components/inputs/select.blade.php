@php
    $name = $name ?? '';
    $label = $label ?? '';
    $isRequired = $isRequired ?? false;
    $width = $width ?? 'col-12';
    $value = $value ?? '';
    $options = $options ?? [];
    $placeholder = $placeholder ?? '';
    $multiple = $multiple ?? false;
    $class = $class ?? '';
    $helpText = $helpText ?? '';
    $id = $id ?? $name;
    $style = $style ?? '';
@endphp

<div class="{{ $width }}">
    <label for="{{ $id }}" class="form-label">
        {{ $label }}
        @if($isRequired)
            <span class="text-danger">*</span>
        @endif
    </label>
    <select 
        class="form-select {{ $class }} @error($name) is-invalid @enderror" 
        id="{{ $id }}" 
        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        {{ $multiple ? 'multiple' : '' }}
        {{ $isRequired ? 'required' : '' }}
        @if($style) style="{{ $style }}" @endif
    >
        @if($placeholder && !$multiple)
            <option value="">{{ $placeholder }}</option>
        @endif
        
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" 
                {{ (is_array($value) ? in_array($optionValue, $value) : $value == $optionValue) ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    
    @if($helpText)
        <div class="form-text">{{ $helpText }}</div>
    @endif
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>