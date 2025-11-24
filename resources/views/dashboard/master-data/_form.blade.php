@php
    use Illuminate\Support\Facades\Storage;
@endphp
<form action="{{ isset($masterData) ? route('dashboard.master-data.update', [$key, $masterData]) : route('dashboard.master-data.store', $key) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($masterData))
        @method('PUT')
    @endif

    @if($key !== 'partners')
        <div class="row g-3 mb-3">
            @include('dashboard.components.inputs.text', [
                'name' => 'name',
                'label' => __('Name'),
                'isRequired' => true,
                'width' => 6,
                'value' => isset($masterData) ? $masterData->name : old('name')
            ])

            @include('dashboard.components.inputs.textarea', [
                'name' => 'description',
                'label' => __('Description'),
                'isRequired' => false,
                'width' => 6,
                'value' => isset($masterData) ? $masterData->description : old('description'),
                'rows' => 3
            ])
        </div>
    @endif

    <div class="row g-3 mb-3">
        @include('dashboard.components.inputs.image', [
            'name' => 'image',
            'label' => __('Image'),
            'isRequired' => !isset($masterData),
            'width' => 12,
            'value' => isset($masterData) && $masterData->value ? $masterData->value : null,
            'previewWidth' => 300,
            'previewHeight' => 300
        ])
    </div>

    @if($key !== 'partners')
        <div class="row g-3 mb-3">
            @include('dashboard.components.inputs.text', [
                'name' => 'value',
                'label' => __('Value'),
                'isRequired' => false,
                'width' => 6,
                'value' => isset($masterData) && !Storage::disk('public')->exists($masterData->value ?? '') ? $masterData->value : old('value'),
                'placeholder' => __('Optional value field'),
                'helpText' => isset($masterData) && Storage::disk('public')->exists($masterData->value ?? '') ? __('This field is used for image path when image is uploaded') : ''
            ])

            @include('dashboard.components.inputs.switch', [
                'name' => 'is_active',
                'label' => __('Status'),
                'isRequired' => false,
                'width' => 6,
                'value' => isset($masterData) ? ($masterData->is_active ? 1 : 0) : (old('is_active') ? 1 : 0),
                'switchLabel' => __('Active'),
                'helpText' => __('Toggle to activate or deactivate item')
            ])
        </div>
    @endif

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="bx bx-{{ isset($masterData) ? 'save' : 'plus' }} me-1"></i>
            {{ isset($masterData) ? __('Update') : __('Create') }}
        </button>
        <a href="{{ route('dashboard.master-data.index', $key) }}" class="btn btn-secondary">
            <i class="bx bx-arrow-back me-1"></i>
            {{ __('Back') }}
        </a>
    </div>
</form>


