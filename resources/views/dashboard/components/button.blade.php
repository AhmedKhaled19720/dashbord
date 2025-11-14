@php
    $type = $type ?? 'button';
    $variant = $variant ?? 'primary';
    $icon = $icon ?? null;
    $size = $size ?? null;
    $class = $class ?? '';
    $attributes = $attributes ?? [];
@endphp

@php
    $btnClass = 'btn';
    if (strpos($variant, 'outline-') === 0) {
        $btnClass .= ' btn-' . $variant;
    } else {
        $btnClass .= ' btn-' . $variant;
    }
    if ($size) {
        $btnClass .= ' btn-' . $size;
    }
    if ($class) {
        $btnClass .= ' ' . $class;
    }
@endphp

@if($type === 'link')
    <a href="{{ $href ?? '#' }}"
       class="{{ $btnClass }}"
       @foreach($attributes as $key => $value)
           {{ $key }}="{{ $value }}"
       @endforeach>
        @if($icon)
            <i class="{{ $icon }} me-1"></i>
        @endif
        {{ $label }}
    </a>
@else
    <button type="{{ $type }}"
            class="{{ $btnClass }}"
            @foreach($attributes as $key => $value)
                {{ $key }}="{{ $value }}"
            @endforeach>
        @if($icon)
            <i class="{{ $icon }} me-1"></i>
        @endif
        {{ $label }}
    </button>
@endif

