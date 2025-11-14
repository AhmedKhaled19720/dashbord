@php
    $width = $width ?? 12;
    $isRequired = $isRequired ?? false;
    $placeholder = $placeholder ?? $label;
    $value = $value ?? old($name);
    $inputGroup = $inputGroup ?? false;
    $inputGroupIcon = $inputGroupIcon ?? null;
    $inputGroupPosition = $inputGroupPosition ?? 'start'; // 'start' or 'end'
    $type = $type ?? 'text';
@endphp

<div class="col-md-{{ $width }}">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($isRequired)
            <span class="text-danger">*</span>
        @endif
    </label>
    @if($inputGroup)
        @php
            $inputGroupColor = $inputGroupColor ?? null;
            $inputGroupStyle = $inputGroupColor ? "background: {$inputGroupColor}; color: white; border-color: {$inputGroupColor};" : '';
        @endphp
        <div class="input-group">
            @if($inputGroupPosition === 'start' && $inputGroupIcon)
                <span class="input-group-text" @if($inputGroupStyle) style="{{ $inputGroupStyle }}" @endif><i class="{{ $inputGroupIcon }}"></i></span>
            @endif
            <input
                type="{{ $type }}"
                class="form-control @error($name) is-invalid @enderror"
                id="{{ $name }}"
                name="{{ $name }}"
                value="{{ $value }}"
                placeholder="{{ $placeholder }}"
                {{ $isRequired ? 'required' : '' }}
            >
            @if($inputGroupPosition === 'end' && $inputGroupIcon)
                <span class="input-group-text" @if($inputGroupStyle) style="{{ $inputGroupStyle }}" @endif><i class="{{ $inputGroupIcon }}"></i></span>
            @endif
        </div>
    @else
        <input
            type="{{ $type }}"
            class="form-control @error($name) is-invalid @enderror"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            {{ $isRequired ? 'required' : '' }}
        >
    @endif
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
