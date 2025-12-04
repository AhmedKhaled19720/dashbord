@php
    $width = $width ?? 12;
    $isRequired = $isRequired ?? false;
    $placeholder = $placeholder ?? $label;
    $value = $value ?? old($name);
    $type = $type ?? 'text';
    $rows = $rows ?? 3;
    $layout = $layout ?? 'side-by-side'; // 'tabs' or 'side-by-side'
    $languages = ['ar' => 'العربية', 'en' => 'English'];
    $currentValue = $value ?? [];
    if (is_string($currentValue)) {
        $currentValue = json_decode($currentValue, true) ?? [];
    }
@endphp

<div class="col-md-{{ $width }}">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($isRequired)
            <span class="text-danger">*</span>
        @endif
    </label>

    @if($layout === 'tabs')
        <ul class="nav nav-tabs mb-3" role="tablist">
            @foreach($languages as $lang => $langName)
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{ $loop->first ? 'active' : '' }}"
                        id="{{ $name }}-{{ $lang }}-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#{{ $name }}-{{ $lang }}-pane"
                        type="button"
                        role="tab"
                    >
                        {{ $langName }}
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content">
            @foreach($languages as $lang => $langName)
                <div
                    class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                    id="{{ $name }}-{{ $lang }}-pane"
                    role="tabpanel"
                >
                    @if($type === 'textarea')
                        <textarea
                            class="form-control @error("{$name}.{$lang}") is-invalid @enderror"
                            id="{{ $name }}_{{ $lang }}"
                            name="{{ $name }}[{{ $lang }}]"
                            rows="{{ $rows }}"
                            placeholder="{{ $placeholder }} ({{ $langName }})"
                            {{ $isRequired && $loop->first ? 'required' : '' }}
                        >{{ $currentValue[$lang] ?? old("{$name}.{$lang}") }}</textarea>
                    @else
                        <input
                            type="{{ $type }}"
                            class="form-control @error("{$name}.{$lang}") is-invalid @enderror"
                            id="{{ $name }}_{{ $lang }}"
                            name="{{ $name }}[{{ $lang }}]"
                            value="{{ $currentValue[$lang] ?? old("{$name}.{$lang}") }}"
                            placeholder="{{ $placeholder }} ({{ $langName }})"
                            {{ $isRequired && $loop->first ? 'required' : '' }}
                        >
                    @endif
                    @error("{$name}.{$lang}")
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
        </div>
    @else
        {{-- Side by Side Layout --}}
        <div class="row g-3">
            @foreach($languages as $lang => $langName)
                <div class="col-md-6">
                    <label for="{{ $name }}_{{ $lang }}" class="form-label small text-muted">
                        {{ $langName }}
                        @if($isRequired && $loop->first)
                            <span class="text-danger">*</span>
                        @endif
                    </label>
                    @if($type === 'textarea')
                        <textarea
                            class="form-control @error("{$name}.{$lang}") is-invalid @enderror"
                            id="{{ $name }}_{{ $lang }}"
                            name="{{ $name }}[{{ $lang }}]"
                            rows="{{ $rows }}"
                            placeholder="{{ $placeholder }} ({{ $langName }})"
                            {{ $isRequired && $loop->first ? 'required' : '' }}
                        >{{ $currentValue[$lang] ?? old("{$name}.{$lang}") }}</textarea>
                    @else
                        <input
                            type="{{ $type }}"
                            class="form-control @error("{$name}.{$lang}") is-invalid @enderror"
                            id="{{ $name }}_{{ $lang }}"
                            name="{{ $name }}[{{ $lang }}]"
                            value="{{ $currentValue[$lang] ?? old("{$name}.{$lang}") }}"
                            placeholder="{{ $placeholder }} ({{ $langName }})"
                            {{ $isRequired && $loop->first ? 'required' : '' }}
                        >
                    @endif
                    @error("{$name}.{$lang}")
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
        </div>
    @endif
</div>

