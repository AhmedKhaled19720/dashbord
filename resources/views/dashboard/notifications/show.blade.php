@extends('dashboard.layouts.app')
@section('title', __('Notification Details'))

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.notifications.index') }}">{{ __('Notifications') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Details') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bx bx-bell me-2"></i>{{ __('Notification Details') }}
            </h5>
            <div class="d-flex gap-2">
                @if(!$notification->is_read)
                    <form action="{{ route('dashboard.notifications.mark-read', $notification) }}" method="POST" class="d-inline">
                        @csrf
                        @method('POST')
                        @include('dashboard.components.button', [
                            'type' => 'submit',
                            'variant' => 'outline-primary',
                            'icon' => 'bx bx-check',
                            'label' => __('Mark as Read'),
                            'class' => 'btn-sm'
                        ])
                    </form>
                @endif
                <form action="{{ route('dashboard.notifications.destroy', $notification) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this notification?') }}');">
                    @csrf
                    @method('DELETE')
                    @include('dashboard.components.button', [
                        'type' => 'submit',
                        'variant' => 'outline-danger',
                        'icon' => 'bx bx-trash',
                        'label' => __('Delete'),
                        'class' => 'btn-sm'
                    ])
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar me-3" style="width: 64px; height: 64px;">
                            <span class="avatar-initial rounded-circle {{ $notification->type === 'contact_form' ? 'bg-label-primary' : 'bg-label-info' }}" style="width: 64px; height: 64px; font-size: 2rem;">
                                <i class="bx {{ $notification->type === 'contact_form' ? 'bx-envelope' : 'bx-info-circle' }}"></i>
                            </span>
                        </div>
                        <div>
                            <h4 class="mb-0 {{ !$notification->is_read ? 'fw-bold' : '' }}">
                                {{ $notification->title }}
                                @if(!$notification->is_read)
                                    <span class="badge bg-primary ms-2">{{ __('New') }}</span>
                                @endif
                            </h4>
                            <p class="text-muted mb-0">
                                <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $notification->type)) }}</span>
                                <span class="ms-2">{{ $notification->created_at->format('Y-m-d H:i:s') }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <h6 class="mb-2">{{ __('Message') }}</h6>
                    <div class="alert alert-light">
                        <p class="mb-0">{{ $notification->message }}</p>
                    </div>
                </div>
            </div>

            @if($notification->data && count($notification->data) > 0)
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h6 class="mb-3">{{ __('Additional Information') }}</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    @foreach($notification->data as $key => $value)
                                        <tr>
                                            <th style="width: 200px;">{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                                            <td>{{ $value }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.notifications.index') }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back"></i> {{ __('Back to List') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

