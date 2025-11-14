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

        <div class="row g-4">
            <!-- Logos Section -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-image me-2"></i>{{ __('Logos') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $logoSettings = $groupedSettings['logos'] ?? collect();
                        @endphp

                        <div class="row g-4">
                            @foreach(['sidebar' => 'Sidebar Logo', 'auth' => 'Auth Pages Logo', 'favicon' => 'Favicon'] as $logoKey => $logoLabel)
                                @php
                                    $settingKey = $logoKey === 'favicon' ? 'favicon' : "logo.{$logoKey}";
                                    $setting = $logoSettings->firstWhere('key', $settingKey);
                                    $currentValue = $setting ? $setting->value : 'img/default.png';
                                    $logoPath = $logoKey === 'favicon'
                                        ? dashboard_favicon()
                                        : dashboard_logo($logoKey);
                                    $dimensions = dashboard_logo_dimensions($logoKey);
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <div class="border rounded p-3 h-100">
                                        <label class="form-label fw-semibold mb-2">{{ __($logoLabel) }}</label>
                                        <div class="alert alert-info d-flex align-items-center gap-2 mb-3" style="padding: 0.5rem 0.75rem; font-size: 0.875rem;">
                                            <i class="bx bx-info-circle"></i>
                                            <small class="mb-0">{{ $dimensions['width'] }}x{{ $dimensions['height'] }}px</small>
                                        </div>
                                        <div class="text-center mb-3">
                                            <div class="logo-preview d-inline-block border rounded p-2 bg-light" style="max-width: 200px;">
                                                <img src="{{ $logoPath }}" alt="{{ $logoLabel }}"
                                                    class="img-fluid"
                                                    style="max-width: 100%; max-height: 100px; object-fit: contain;"
                                                    id="preview-{{ $logoKey }}"
                                                    width="{{ $dimensions['width'] }}"
                                                    height="{{ $dimensions['height'] }}">
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <input type="file"
                                                class="form-control form-control-sm logo-upload"
                                                data-logo-type="{{ $logoKey }}"
                                                accept="image/*"
                                                id="logo-{{ $logoKey }}">
                                        </div>
                                        <input type="hidden" name="settings[{{ $settingKey }}]" value="{{ $currentValue }}" id="logo-value-{{ $logoKey }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- General Section -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-cog me-2"></i>{{ __('General') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $generalSettings = $groupedSettings['general'] ?? collect();
                        @endphp

                        <div class="row g-3">
                            @foreach($generalSettings as $setting)
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="setting-{{ $setting->key }}" class="form-label">
                                            {{ ucfirst(str_replace(['.', '_'], ' ', $setting->key)) }}
                                        </label>
                                        <input type="text"
                                            class="form-control"
                                            id="setting-{{ $setting->key }}"
                                            name="settings[{{ $setting->key }}]"
                                            value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                            placeholder="{{ $setting->description ?? '' }}">
                                        @if($setting->description)
                                            <small class="text-muted">{{ $setting->description }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colors Section -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-palette me-2"></i>{{ __('Colors') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $colorSettings = $groupedSettings['colors'] ?? collect();
                        @endphp

                        <div class="row g-4">
                            @foreach($colorSettings as $setting)
                                <div class="col-md-6 col-lg-4">
                                    <label for="setting-{{ $setting->key }}" class="form-label fw-semibold">
                                        {{ ucfirst(str_replace(['color.', '.'], ' ', $setting->key)) }}
                                        @if($setting->description)
                                            <small class="text-muted d-block fw-normal">{{ $setting->description }}</small>
                                        @endif
                                    </label>
                                    <div class="input-group">
                                        <input type="color"
                                            class="form-control form-control-color"
                                            id="setting-{{ $setting->key }}"
                                            name="settings[{{ $setting->key }}]"
                                            value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                            style="width: 70px; height: 38px; cursor: pointer;">
                                        <input type="text"
                                            class="form-control"
                                            id="color-text-{{ $setting->key }}"
                                            value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                            placeholder="#000000"
                                            oninput="document.getElementById('setting-{{ $setting->key }}').value = this.value">
                                    </div>
                                    <script>
                                        document.getElementById('setting-{{ $setting->key }}').addEventListener('input', function(e) {
                                            document.getElementById('color-text-{{ $setting->key }}').value = e.target.value;
                                        });
                                    </script>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Copyright Section -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-copyright me-2"></i>{{ __('Copyright') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $copyrightSettings = $groupedSettings['copyright'] ?? collect();
                        @endphp

                        <div class="row g-3">
                            @foreach($copyrightSettings as $setting)
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="setting-{{ $setting->key }}" class="form-label">
                                            {{ ucfirst(str_replace(['copyright.', '.'], ' ', $setting->key)) }}
                                        </label>
                                        <input type="{{ $setting->type === 'url' ? 'url' : 'text' }}"
                                            class="form-control"
                                            id="setting-{{ $setting->key }}"
                                            name="settings[{{ $setting->key }}]"
                                            value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                            placeholder="{{ $setting->type === 'url' ? 'https://example.com' : ($setting->description ?? '') }}">
                                        @if($setting->description)
                                            <small class="text-muted">{{ $setting->description }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Action Buttons -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            @include('dashboard.components.button', [
                                'type' => 'submit',
                                'variant' => 'primary',
                                'icon' => 'bx bx-save',
                                'label' => __('Save Settings'),
                                'class' => ''
                            ])
                            @include('dashboard.components.button', [
                                'type' => 'link',
                                'variant' => 'secondary',
                                'icon' => 'bx bx-x',
                                'label' => __('Cancel'),
                                'href' => route('dashboard.home'),
                                'class' => ''
                            ])
                        </div>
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

