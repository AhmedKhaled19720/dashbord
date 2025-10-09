@php
    $name = $name ?? '';
    $label = $label ?? '';
    $isRequired = $isRequired ?? false;
    $width = $width ?? 'col-12';
    $value = $value ?? [];
    $options = $options ?? [];
    $placeholder = $placeholder ?? '';
    $class = $class ?? '';
    $helpText = $helpText ?? '';
    $id = $id ?? $name;
    
    // Ensure value is always an array
    if (!is_array($value)) {
        // If it's a JSON string, decode it
        if (is_string($value) && !empty($value)) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : [];
        } else {
            $value = [];
        }
    }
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
        name="{{ $name }}[]"
        multiple
        {{ $isRequired ? 'required' : '' }}
    >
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

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#{{ $id }}').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: '{{ $placeholder }}',
        allowClear: true,
        closeOnSelect: false,
        language: {
            noResults: function() {
                return "{{ __('No results found') }}";
            },
            searching: function() {
                return "{{ __('Searching...') }}";
            }
        }
    });
});
</script>
@endpush
