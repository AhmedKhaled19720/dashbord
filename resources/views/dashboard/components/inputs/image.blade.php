@php
    $width = $width ?? 12;
    $isRequired = $isRequired ?? false;
    $value = $value ?? old($name);
    $previewWidth = $previewWidth ?? 200;
    $previewHeight = $previewHeight ?? 200;
    $accept = $accept ?? 'image/*';
@endphp

<div class="col-md-{{ $width }}">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($isRequired)
            <span class="text-danger">*</span>
        @endif
    </label>
    
    <div class="image-upload-wrapper">
        <!-- Drop Zone -->
        <div class="image-drop-zone @error($name) is-invalid @enderror" 
             id="{{ $name }}_dropzone"
             ondrop="handleDrop(event, '{{ $name }}')" 
             ondragover="handleDragOver(event)" 
             ondragleave="handleDragLeave(event)">
            <input type="file" 
                   class="form-control d-none" 
                   id="{{ $name }}" 
                   name="{{ $name }}" 
                   accept="{{ $accept }}"
                   {{ $isRequired ? 'required' : '' }}
                   onchange="handleFileSelect(this, '{{ $name }}')">
            
            <div class="drop-zone-content text-center">
                <i class="bx bx-cloud-upload" style="font-size: 3rem; color: #8592a3;"></i>
                <p class="mt-2 mb-1">{{ __('Drag and drop image here') }}</p>
                <p class="text-muted small mb-2">{{ __('or') }}</p>
                <button type="button" class="btn btn-sm btn-primary" onclick="document.getElementById('{{ $name }}').click()">
                    <i class="bx bx-folder-open me-1"></i>{{ __('Browse Files') }}
                </button>
            </div>
        </div>

        <!-- Preview Area -->
        <div class="image-preview mt-3" id="{{ $name }}_preview" style="display: none;">
            <div class="position-relative d-inline-block">
                <img src="" alt="Preview" id="{{ $name }}_preview_img" 
                     style="max-width: {{ $previewWidth }}px; max-height: {{ $previewHeight }}px; object-fit: cover;" 
                     class="img-thumbnail">
                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" 
                        onclick="removeImage('{{ $name }}')" 
                        style="border-radius: 50%; width: 30px; height: 30px; padding: 0;">
                    <i class="bx bx-x"></i>
                </button>
            </div>
            <p class="text-muted small mt-2 mb-0" id="{{ $name }}_file_name"></p>
        </div>

        <!-- Existing Image Preview (for edit mode) -->
        @if($value && \Illuminate\Support\Facades\Storage::disk('public')->exists($value))
            <div class="existing-image-preview mt-3" id="{{ $name }}_existing_preview">
                <p class="text-muted small mb-2">{{ __('Current Image') }}:</p>
                <div class="position-relative d-inline-block">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($value) }}" 
                         alt="Current" 
                         style="max-width: {{ $previewWidth }}px; max-height: {{ $previewHeight }}px; object-fit: cover;" 
                         class="img-thumbnail">
                </div>
                <p class="text-muted small mt-2 mb-0">{{ __('Leave empty to keep current image') }}</p>
            </div>
        @endif

        @error($name)
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<style>
.image-drop-zone {
    border: 2px dashed #d9dee3;
    border-radius: 0.375rem;
    padding: 2rem;
    background-color: #f8f9fa;
    transition: all 0.3s ease;
    cursor: pointer;
}

.image-drop-zone:hover {
    border-color: #696cff;
    background-color: #f0f0ff;
}

.image-drop-zone.drag-over {
    border-color: #696cff;
    background-color: #e8e9ff;
    transform: scale(1.02);
}

.image-drop-zone.is-invalid {
    border-color: #ff3e1d;
}

.drop-zone-content {
    pointer-events: none;
}

.image-preview {
    text-align: center;
}
</style>

<script>
function handleDragOver(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.add('drag-over');
}

function handleDragLeave(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.remove('drag-over');
}

function handleDrop(e, inputName) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.remove('drag-over');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        if (file.type.startsWith('image/')) {
            const input = document.getElementById(inputName);
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            input.files = dataTransfer.files;
            handleFileSelect(input, inputName);
        } else {
            alert('{{ __("Please select an image file") }}');
        }
    }
}

function handleFileSelect(input, inputName) {
    const file = input.files[0];
    if (file) {
        if (!file.type.startsWith('image/')) {
            alert('{{ __("Please select an image file") }}');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById(inputName + '_preview');
            const previewImg = document.getElementById(inputName + '_preview_img');
            const fileName = document.getElementById(inputName + '_file_name');
            const existingPreview = document.getElementById(inputName + '_existing_preview');
            const dropZone = document.getElementById(inputName + '_dropzone');
            
            previewImg.src = e.target.result;
            preview.style.display = 'block';
            fileName.textContent = file.name + ' (' + formatFileSize(file.size) + ')';
            
            if (existingPreview) {
                existingPreview.style.display = 'none';
            }
            
            dropZone.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

function removeImage(inputName) {
    const input = document.getElementById(inputName);
    const preview = document.getElementById(inputName + '_preview');
    const existingPreview = document.getElementById(inputName + '_existing_preview');
    const dropZone = document.getElementById(inputName + '_dropzone');
    
    input.value = '';
    preview.style.display = 'none';
    
    if (existingPreview) {
        existingPreview.style.display = 'block';
    }
    
    dropZone.style.display = 'block';
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

// Make drop zone clickable
document.addEventListener('DOMContentLoaded', function() {
    const dropZones = document.querySelectorAll('.image-drop-zone');
    dropZones.forEach(function(dropZone) {
        dropZone.addEventListener('click', function(e) {
            if (e.target.tagName !== 'BUTTON' && e.target.tagName !== 'I') {
                const inputId = dropZone.id.replace('_dropzone', '');
                const input = document.getElementById(inputId);
                if (input) {
                    input.click();
                }
            }
        });
    });
});
</script>

