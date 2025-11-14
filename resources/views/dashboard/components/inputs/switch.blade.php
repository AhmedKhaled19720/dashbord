@php
    $width = $width ?? 12;
    $isRequired = $isRequired ?? false;
    $value = $value ?? old($name);
    $checked = $checked ?? ($value == 1 || $value === true || $value === '1');
    $class = $class ?? '';
@endphp

@if($width === 'auto')
    <div class="form-check form-switch {{ $class }}">
        <input class="form-check-input @error($name) is-invalid @enderror"
               type="checkbox"
               id="{{ $name }}"
               name="{{ $name }}"
               value="1"
               {{ $checked ? 'checked' : '' }}
               {{ $isRequired ? 'required' : '' }}>
        @if($label)
            <label class="form-check-label" for="{{ $name }}">
                {{ $switchLabel ?? $label ?? __('Active') }}
            </label>
        @endif
    </div>
@else
    <div class="col-md-{{ $width }}">
        @if($label)
            <label class="form-label">{{ $label }}</label>
        @endif
        <div class="form-check form-switch">
            <input class="form-check-input @error($name) is-invalid @enderror"
                   type="checkbox"
                   id="{{ $name }}"
                   name="{{ $name }}"
                   value="1"
                   {{ $checked ? 'checked' : '' }}
                   {{ $isRequired ? 'required' : '' }}>
            <label class="form-check-label" for="{{ $name }}">
                {{ $switchLabel ?? __('Active') }}
            </label>
        </div>
        @error($name)
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        @if(isset($helpText))
            <small class="form-text text-muted">{{ $helpText }}</small>
        @endif
    </div>
@endif

