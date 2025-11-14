@extends('dashboard.layouts.app')
@section('title', __('Social Media'))

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Social Media') }}</li>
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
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

    <form action="{{ route('dashboard.social-media.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Contact Information Section -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-envelope me-2"></i>{{ __('Contact Information') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                @include('dashboard.components.inputs.text', [
                                    'name' => 'contact_email',
                                    'label' => __('Contact Email'),
                                    'width' => 12,
                                    'type' => 'email',
                                    'value' => old('contact_email', $contactEmail ?? ''),
                                    'placeholder' => 'contact@example.com',
                                    'inputGroup' => true,
                                    'inputGroupIcon' => 'bx bx-envelope',
                                    'inputGroupPosition' => 'start',
                                    'isRequired' => false
                                ])
                            </div>
                            <div class="col-md-6">
                                @include('dashboard.components.inputs.text', [
                                    'name' => 'contact_phone',
                                    'label' => __('Contact Phone'),
                                    'width' => 12,
                                    'type' => 'tel',
                                    'value' => old('contact_phone', $contactPhone ?? ''),
                                    'placeholder' => '+1234567890',
                                    'inputGroup' => true,
                                    'inputGroupIcon' => 'bx bx-phone',
                                    'inputGroupPosition' => 'start',
                                    'isRequired' => false
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Section -->
        <div class="row g-4">
            @php
                $platforms = [
                    'facebook' => [
                        'label' => 'Facebook',
                        'icon' => 'bx bxl-facebook',
                        'color' => '#1877F2',
                        'description' => 'Social network',
                        'placeholder' => 'https://facebook.com/yourpage'
                    ],
                    'twitter' => [
                        'label' => 'Twitter',
                        'icon' => 'bx bxl-twitter',
                        'color' => '#1DA1F2',
                        'description' => 'Social network',
                        'placeholder' => 'https://twitter.com/yourhandle'
                    ],
                    'instagram' => [
                        'label' => 'Instagram',
                        'icon' => 'bx bxl-instagram',
                        'color' => 'linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%)',
                        'description' => 'Photo sharing',
                        'placeholder' => 'https://instagram.com/yourprofile'
                    ],
                    'linkedin' => [
                        'label' => 'LinkedIn',
                        'icon' => 'bx bxl-linkedin',
                        'color' => '#0077B5',
                        'description' => 'Professional network',
                        'placeholder' => 'https://linkedin.com/company/yourcompany'
                    ],
                    'youtube' => [
                        'label' => 'YouTube',
                        'icon' => 'bx bxl-youtube',
                        'color' => '#FF0000',
                        'description' => 'Video platform',
                        'placeholder' => 'https://youtube.com/channel/yourchannel'
                    ],
                    'whatsapp' => [
                        'label' => 'WhatsApp',
                        'icon' => 'bx bxl-whatsapp',
                        'color' => '#25D366',
                        'description' => 'Messaging app',
                        'placeholder' => '+1234567890'
                    ],
                ];
            @endphp

            @foreach($platforms as $platform => $config)
                @php
                    // Calculate border color for gradient (Instagram)
                    if ($platform === 'instagram') {
                        $borderColor = 'rgba(225, 48, 108, 0.2)';
                    } else {
                        // Convert hex to rgb
                        $hex = str_replace('#', '', $config['color']);
                        $r = hexdec(substr($hex, 0, 2));
                        $g = hexdec(substr($hex, 2, 2));
                        $b = hexdec(substr($hex, 4, 2));
                        $borderColor = "rgba({$r}, {$g}, {$b}, 0.2)";
                    }
                @endphp
                <div class="col-md-6">
                    <div class="card border h-100" style="border-color: {{ $borderColor }} !important;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="me-3" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                        <i class="{{ $config['icon'] }} fs-4" style="color: {{ $platform === 'instagram' ? '#E1306C' : $config['color'] }};"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold">{{ $config['label'] }}</h6>
                                        <small class="text-muted">{{ $config['description'] }}</small>
                                    </div>
                                </div>
                                @include('dashboard.components.inputs.switch', [
                                    'name' => "social_{$platform}_active",
                                    'label' => '',
                                    'width' => 'auto',
                                    'checked' => old("social_{$platform}_active", $socialMediaData[$platform]['is_active'] ?? false),
                                    'class' => 'mb-0'
                                ])
                            </div>
                            @include('dashboard.components.inputs.text', [
                                'name' => "social_{$platform}",
                                'label' => '',
                                'width' => 12,
                                'type' => $platform === 'whatsapp' ? 'tel' : 'url',
                                'value' => old("social_{$platform}", $socialMediaData[$platform]['value'] ?? ''),
                                'placeholder' => $config['placeholder'],
                                'inputGroup' => true,
                                'inputGroupIcon' => $config['icon'],
                                'inputGroupPosition' => 'start',
                                'inputGroupColor' => $platform === 'instagram' ? '#E1306C' : $config['color'],
                                'isRequired' => false
                            ])
                        </div>
                    </div>
                </div>
            @endforeach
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
@endsection

