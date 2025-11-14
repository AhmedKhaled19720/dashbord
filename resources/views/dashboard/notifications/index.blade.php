@extends('dashboard.layouts.app')
@section('title', __('Notifications'))

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="d-flex justify-content-between align-items-center mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.home') }}">{{ __('Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item active">{{ __('Notifications') }}</li>
        </ol>
        <button type="button"
                class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1"
                data-bs-toggle="collapse"
                data-bs-target="#filtersCollapse"
                aria-expanded="{{ request()->hasAny(['type', 'status', 'search']) ? 'true' : 'false' }}"
                id="filtersToggle">
            <i class="bx bx-filter-alt"></i>
            <span>{{ __('Filters') }}</span>
            @if(request()->hasAny(['type', 'status', 'search']))
                <span class="badge bg-primary ms-1">{{ __('Active') }}</span>
            @endif
        </button>
    </nav>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="collapse {{ request()->hasAny(['type', 'status', 'search']) ? 'show' : '' }}" id="filtersCollapse">
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('dashboard.notifications.index') }}" class="row g-3">
                    <div class="col-md-3">
                        @include('dashboard.components.inputs.select', [
                            'name' => 'type',
                            'label' => __('Type'),
                            'width' => 12,
                            'options' => [
                                '' => __('All Types'),
                                'contact_form' => __('Contact Form'),
                                'system' => __('System'),
                            ],
                            'value' => request('type'),
                            'isRequired' => false
                        ])
                    </div>
                    <div class="col-md-3">
                        @include('dashboard.components.inputs.select', [
                            'name' => 'status',
                            'label' => __('Status'),
                            'width' => 12,
                            'options' => [
                                '' => __('All'),
                                'unread' => __('Unread'),
                                'read' => __('Read'),
                            ],
                            'value' => request('status'),
                            'isRequired' => false
                        ])
                    </div>
                    <div class="col-md-4">
                        @include('dashboard.components.inputs.text', [
                            'name' => 'search',
                            'label' => __('Search'),
                            'width' => 12,
                            'value' => request('search'),
                            'placeholder' => __('Search by title or message...'),
                            'isRequired' => false
                        ])
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="d-flex gap-2 w-100">
                            @include('dashboard.components.button', [
                                'type' => 'submit',
                                'variant' => 'primary',
                                'icon' => 'bx bx-search',
                                'label' => __('Search'),
                                'class' => 'flex-fill'
                            ])
                            @if(request()->anyFilled(['type', 'status', 'search']))
                                <a href="{{ route('dashboard.notifications.index') }}" class="btn btn-secondary">
                                    <i class="bx bx-x"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bx bx-bell me-2"></i>{{ __('Notifications') }}
                @if($unreadCount > 0)
                    <span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
                @endif
            </h5>
            @if($unreadCount > 0)
                <form action="{{ route('dashboard.notifications.mark-all-read') }}" method="POST" class="d-inline">
                    @csrf
                    @method('POST')
                    @include('dashboard.components.button', [
                        'type' => 'submit',
                        'variant' => 'outline-primary',
                        'icon' => 'bx bx-check-double',
                        'label' => __('Mark All as Read'),
                        'class' => 'btn-sm'
                    ])
                </form>
            @endif
        </div>
        <div class="card-body">
            @if($notifications->count() > 0)
                <div class="list-group">
                    @foreach($notifications as $notification)
                        <div class="list-group-item list-group-item-action {{ !$notification->is_read ? 'bg-light' : '' }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex flex-grow-1">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle {{ $notification->type === 'contact_form' ? 'bg-label-primary' : 'bg-label-info' }}">
                                                <i class="bx {{ $notification->type === 'contact_form' ? 'bx-envelope' : 'bx-info-circle' }}"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="mb-0 {{ !$notification->is_read ? 'fw-bold' : '' }}">
                                                {{ $notification->title }}
                                                @if(!$notification->is_read)
                                                    <span class="badge bg-primary ms-2">{{ __('New') }}</span>
                                                @endif
                                            </h6>
                                            <small class="text-body-secondary">{{ $notification->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-2 text-muted">{{ $notification->message }}</p>
                                        @if($notification->data && isset($notification->data['name']))
                                            <div class="small text-muted">
                                                <i class="bx bx-user me-1"></i>{{ $notification->data['name'] }}
                                                @if(isset($notification->data['email']))
                                                    <span class="ms-2"><i class="bx bx-envelope me-1"></i>{{ $notification->data['email'] }}</span>
                                                @endif
                                                @if(isset($notification->data['phone']))
                                                    <span class="ms-2"><i class="bx bx-phone me-1"></i>{{ $notification->data['phone'] }}</span>
                                                @endif
                                            </div>
                                        @endif
                                        <div class="mt-2">
                                            <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $notification->type)) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-shrink-0 ms-3">
                                    <div class="btn-group-vertical btn-group-sm">
                                        <a href="{{ route('dashboard.notifications.show', $notification) }}" class="btn btn-outline-primary">
                                            <i class="bx bx-show"></i> {{ __('View') }}
                                        </a>
                                        <form action="{{ route('dashboard.notifications.destroy', $notification) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this notification?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">
                                                <i class="bx bx-trash"></i> {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $notifications->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bx bx-bell-off fs-1 text-muted"></i>
                    <p class="text-muted mt-3">{{ __('No notifications found') }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection

