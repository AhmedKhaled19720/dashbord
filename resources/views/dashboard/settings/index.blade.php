@extends('dashboard.layouts.app')
@section('title', __('Settings'))

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Settings') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('dashboard.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <!-- Logos Section -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ __('Logos') }}</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $logoSettings = $groupedSettings['logos'] ?? collect();
                        @endphp

                        @foreach(['sidebar' => 'Sidebar Logo', 'auth' => 'Auth Pages Logo', 'favicon' => 'Favicon'] as $logoKey => $logoLabel)
                            @php
                                $settingKey = $logoKey === 'favicon' ? 'favicon' : "logo.{$logoKey}";
                                $setting = $logoSettings->firstWhere('key', $settingKey);
                                $currentValue = $setting ? $setting->value : 'img/default.png';
                                $logoPath = $logoKey === 'favicon' 
                                    ? dashboard_favicon() 
                                    : dashboard_logo($logoKey);
                            @endphp
                            @php
                                $dimensions = dashboard_logo_dimensions($logoKey);
                            @endphp
                            <div class="mb-4">
                                <label class="form-label">{{ __($logoLabel) }}</label>
                                <div class="alert alert-info d-flex align-items-center gap-2 mb-2" style="padding: 0.5rem 1rem;">
                                    <i class="bx bx-info-circle"></i>
                                    <small class="mb-0">{{ $dimensions['description'] }} ({{ $dimensions['width'] }}x{{ $dimensions['height'] }}px)</small>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="logo-preview" style="max-width: 200px; max-height: 100px;">
                                        <img src="{{ $logoPath }}" alt="{{ $logoLabel }}" 
                                            class="img-fluid border rounded p-2" 
                                            style="max-width: 100%; max-height: 100px; object-fit: contain;"
                                            id="preview-{{ $logoKey }}"
                                            width="{{ $dimensions['width'] }}"
                                            height="{{ $dimensions['height'] }}">
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" 
                                            class="form-control logo-upload" 
                                            data-logo-type="{{ $logoKey }}"
                                            accept="image/*"
                                            id="logo-{{ $logoKey }}">
                                        <small class="text-muted d-block mt-1">{{ __('Current:') }} {{ $currentValue }}</small>
                                        <input type="hidden" name="settings[{{ $settingKey }}]" value="{{ $currentValue }}" id="logo-value-{{ $logoKey }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- General Section -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ __('General') }}</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $generalSettings = $groupedSettings['general'] ?? collect();
                        @endphp

                        @foreach($generalSettings as $setting)
                            <div class="mb-3">
                                <label for="setting-{{ $setting->key }}" class="form-label">
                                    {{ ucfirst(str_replace(['.', '_'], ' ', $setting->key)) }}
                                    @if($setting->description)
                                        <small class="text-muted">({{ $setting->description }})</small>
                                    @endif
                                </label>
                                <input type="text" 
                                    class="form-control" 
                                    id="setting-{{ $setting->key }}"
                                    name="settings[{{ $setting->key }}]"
                                    value="{{ old("settings.{$setting->key}", $setting->value) }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Colors Section -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ __('Colors') }}</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $colorSettings = $groupedSettings['colors'] ?? collect();
                        @endphp

                        <div class="row">
                            @foreach($colorSettings as $setting)
                                <div class="col-md-6 mb-3">
                                    <label for="setting-{{ $setting->key }}" class="form-label">
                                        {{ ucfirst(str_replace(['color.', '.'], ' ', $setting->key)) }}
                                        @if($setting->description)
                                            <small class="text-muted">({{ $setting->description }})</small>
                                        @endif
                                    </label>
                                    <div class="input-group">
                                        <input type="color" 
                                            class="form-control form-control-color" 
                                            id="setting-{{ $setting->key }}"
                                            name="settings[{{ $setting->key }}]"
                                            value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                            style="width: 80px; height: 40px;">
                                        <input type="text" 
                                            class="form-control" 
                                            value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                            placeholder="#000000"
                                            oninput="document.getElementById('setting-{{ $setting->key }}').value = this.value">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Copyright Section -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ __('Copyright') }}</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $copyrightSettings = $groupedSettings['copyright'] ?? collect();
                        @endphp

                        @foreach($copyrightSettings as $setting)
                            <div class="mb-3">
                                <label for="setting-{{ $setting->key }}" class="form-label">
                                    {{ ucfirst(str_replace(['copyright.', '.'], ' ', $setting->key)) }}
                                    @if($setting->description)
                                        <small class="text-muted">({{ $setting->description }})</small>
                                    @endif
                                </label>
                                @if($setting->type === 'url')
                                    <input type="url" 
                                        class="form-control" 
                                        id="setting-{{ $setting->key }}"
                                        name="settings[{{ $setting->key }}]"
                                        value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                        placeholder="https://example.com">
                                @else
                                    <input type="text" 
                                        class="form-control" 
                                        id="setting-{{ $setting->key }}"
                                        name="settings[{{ $setting->key }}]"
                                        value="{{ old("settings.{$setting->key}", $setting->value) }}">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i>{{ __('Save Settings') }}
                        </button>
                        <a href="{{ route('dashboard.home') }}" class="btn btn-secondary">
                            <i class="bx bx-x me-1"></i>{{ __('Cancel') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle logo uploads
            document.querySelectorAll('.logo-upload').forEach(function(input) {
                input.addEventListener('change', function(e) {
                    const logoType = this.dataset.logoType;
                    const file = this.files[0];
                    
                    if (!file) return;

                    const formData = new FormData();
                    formData.append('logo', file);
                    formData.append('logo_type', logoType);
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                    // Show loading
                    const preview = document.getElementById('preview-' + logoType);
                    preview.style.opacity = '0.5';

                    fetch('{{ route("dashboard.settings.upload-logo") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            preview.src = data.path;
                            document.getElementById('logo-value-' + logoType).value = data.path.replace('{{ asset("") }}', '');
                            preview.style.opacity = '1';
                            
                            // Show success message
                            const alert = document.createElement('div');
                            alert.className = 'alert alert-success alert-dismissible fade show';
                            alert.innerHTML = data.message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                            document.querySelector('.content-wrapper').insertBefore(alert, document.querySelector('.content-wrapper').firstChild);
                            
                            setTimeout(() => alert.remove(), 3000);
                        } else {
                            alert('Error: ' + (data.message || 'Failed to upload logo'));
                            preview.style.opacity = '1';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while uploading the logo');
                        preview.style.opacity = '1';
                    });
                });
            });
        });
    </script>
@endsection

