@extends('dashboard.layouts.app')
@section('title', __('Edit FAQ'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.faqs.index') }}">{{ __('FAQs') }}</a></li>
            <li class="breadcrumb-item active">{{ __('Edit') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">{{ __('Edit FAQ') }}</h4></div>
                <div class="card-body">
                    <form action="{{ route('dashboard.faqs.update', $faq) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3 mb-3">
                            @include('dashboard.components.inputs.select', [
                                'name' => 'service_id',
                                'label' => __('Service'),
                                'width' => 12,
                                'options' => $services->mapWithKeys(fn($s) => [$s->id => $s->getTranslation('title', app()->getLocale())])->prepend(__('Select Service'), ''),
                                'value' => old('service_id', $faq->service_id)
                            ])
                            @include('dashboard.components.inputs.translatable', [
                                'name' => 'question',
                                'label' => __('Question'),
                                'isRequired' => true,
                                'width' => 12,
                                'type' => 'textarea',
                                'rows' => 3,
                                'layout' => 'side-by-side',
                                'value' => old('question', ['ar' => $faq->getTranslation('question', 'ar'), 'en' => $faq->getTranslation('question', 'en')])
                            ])
                            @include('dashboard.components.inputs.translatable', [
                                'name' => 'answer',
                                'label' => __('Answer'),
                                'width' => 12,
                                'type' => 'textarea',
                                'rows' => 5,
                                'layout' => 'side-by-side',
                                'value' => old('answer', ['ar' => $faq->getTranslation('answer', 'ar'), 'en' => $faq->getTranslation('answer', 'en')])
                            ])
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>{{ __('Update') }}</button>
                            <a href="{{ route('dashboard.faqs.index') }}" class="btn btn-secondary"><i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

