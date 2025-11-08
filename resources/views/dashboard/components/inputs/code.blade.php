@php
    $width = $width ?? 12;
    $isRequired = $isRequired ?? false;
    $placeholder = $placeholder ?? __('Leave empty for auto generation');
    $tableName = $tableName ?? 'users';
    $value = $value ?? old($name);
    $uniqueId = uniqid('code_');
@endphp

<div class="col-md-{{ $width }}">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($isRequired)
            <span class="text-danger">*</span>
        @endif
    </label>
    <input type="text"
           class="form-control @error($name) is-invalid @enderror"
           id="{{ $name }}"
           name="{{ $name }}"
           value="{{ $value }}"
           placeholder="{{ $placeholder }}"
           pattern="[0-9]*"
           oninput="this.value = this.value.replace(/[^0-9]/g, ''); if (window['updateCodePreview_{{ $uniqueId }}']) { window['updateCodePreview_{{ $uniqueId }}'](this.value); }"
           {{ $isRequired ? 'required' : '' }}>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <small class="form-text text-muted" id="code_preview_{{ $uniqueId }}">
        @if(empty($value))
            {{ __('Auto-generated code will be') }}: <strong id="next_code_{{ $uniqueId }}">-</strong>
        @else
            {{ __('Leave empty to auto-generate (starts from 101)') }}
        @endif
    </small>
    <script>
        (function() {
            const uniqueId = '{{ $uniqueId }}';
            const tableName = '{{ $tableName }}';
            const nextCodeRoute = '{{ route('dashboard.helpers.next-code', ['table' => $tableName]) }}';

            function loadNextCode(elementId) {
                fetch(nextCodeRoute)
                    .then(response => response.json())
                    .then(data => {
                        if (data.next_code) {
                            const el = document.getElementById(elementId);
                            if (el) {
                                el.textContent = data.next_code;
                            }
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }

            function updateCodePreview(value) {
                const preview = document.getElementById('code_preview_' + uniqueId);
                if (!preview) return;

                if (value === '') {
                    preview.innerHTML = '{{ __('Auto-generated code will be') }}: <strong id="next_code_' + uniqueId + '">-</strong>';
                    loadNextCode('next_code_' + uniqueId);
                } else {
                    preview.textContent = '{{ __('Leave empty to auto-generate (starts from 101)') }}';
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                const input = document.getElementById('{{ $name }}');
                if (input && !input.value) {
                    loadNextCode('next_code_' + uniqueId);
                }

                // Store function globally for oninput
                window['updateCodePreview_' + uniqueId] = updateCodePreview;
            });
        })();
    </script>
</div>

