@extends('dashboard.layouts.app')
@section('title', __('FAQ Details'))

@php
    use Illuminate\Support\Str;
@endphp

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.faqs.index') }}">{{ __('FAQs') }}</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($faq->getTranslation('question', app()->getLocale()), 50) }}</li>
        </ol>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.faqs.edit', $faq) }}" class="btn btn-primary">
                <i class="bx bx-edit me-1"></i>{{ __('Edit') }}
            </a>
            <a href="{{ route('dashboard.faqs.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
            </a>
        </div>
    </nav>
@endsection

@section('content')
    @include('dashboard.components.errors')

    <div class="row g-4">
        <!-- Question & Answer Card -->
        <div class="col-12">
            <div class="card shadow-sm border-0 modern-card">
                <div class="card-header bg-transparent border-0 pb-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-wrapper bg-primary-gradient me-3">
                            <i class="bx bx-help-circle text-white"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-semibold">{{ __('Question & Answer') }}</h5>
                            <small class="text-muted">{{ __('View question and answer in both languages') }}</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Question -->
                    <div class="mb-4">
                        <div class="section-label">
                            <i class="bx bx-question-mark me-2"></i>
                            <span>{{ __('Question') }}</span>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <div class="lang-content-box lang-ar">
                                    <p class="mb-0 lh-lg fs-6">{{ $faq->getTranslation('question', 'ar') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="lang-content-box lang-en">
                                    <p class="mb-0 lh-lg fs-6">{{ $faq->getTranslation('question', 'en') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Answer -->
                    <div>
                        <div class="section-label">
                            <i class="bx bx-check-circle me-2"></i>
                            <span>{{ __('Answer') }}</span>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <div class="lang-content-box lang-ar">
                                    <p class="mb-0 lh-lg">{{ $faq->getTranslation('answer', 'ar') ?: __('No answer provided') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="lang-content-box lang-en">
                                    <p class="mb-0 lh-lg">{{ $faq->getTranslation('answer', 'en') ?: __('No answer provided') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 modern-card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-wrapper bg-info-gradient me-3">
                            <i class="bx bx-briefcase text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-semibold">{{ __('Related Service') }}</h6>
                            <small class="text-muted">{{ __('Service information') }}</small>
                        </div>
                    </div>
                    @if($faq->service)
                        <div class="info-card-modern">
                            <div class="d-flex align-items-center">
                                <div class="service-icon-modern">
                                    <i class="bx bx-cog"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1 fw-semibold">{{ $faq->service->getTranslation('title', app()->getLocale()) }}</h6>
                                    <small class="text-muted">{{ __('Service') }}</small>
                                </div>
                            </div>
                            <a href="{{ route('dashboard.services.show', $faq->service) }}" class="btn btn-sm btn-outline-primary mt-3 w-100">
                                <i class="bx bx-show me-1"></i>{{ __('View Service') }}
                            </a>
                        </div>
                    @else
                        <div class="empty-state-modern">
                            <div class="empty-icon-modern">
                                <i class="bx bx-info-circle"></i>
                            </div>
                            <p class="text-muted mb-0 small">{{ __('No service assigned') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 modern-card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-wrapper bg-secondary-gradient me-3">
                            <i class="bx bx-time text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-semibold">{{ __('Timestamps') }}</h6>
                            <small class="text-muted">{{ __('Creation and update dates') }}</small>
                        </div>
                    </div>
                    <div class="timeline-modern">
                        <div class="timeline-item-modern">
                            <div class="timeline-icon-modern bg-primary-gradient">
                                <i class="bx bx-calendar text-white"></i>
                            </div>
                            <div class="timeline-content-modern">
                                <h6 class="mb-1 small fw-semibold text-muted">{{ __('Created At') }}</h6>
                                <p class="mb-0">
                                    <span class="badge-modern bg-primary-subtle">{{ $faq->created_at->format('Y-m-d') }}</span>
                                    <span class="text-muted ms-2 small">{{ $faq->created_at->format('H:i:s') }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item-modern">
                            <div class="timeline-icon-modern bg-info-gradient">
                                <i class="bx bx-calendar-check text-white"></i>
                            </div>
                            <div class="timeline-content-modern">
                                <h6 class="mb-1 small fw-semibold text-muted">{{ __('Updated At') }}</h6>
                                <p class="mb-0">
                                    <span class="badge-modern bg-info-subtle">{{ $faq->updated_at->format('Y-m-d') }}</span>
                                    <span class="text-muted ms-2 small">{{ $faq->updated_at->format('H:i:s') }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
