<nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0">
        <a id="sidebar-toggle" class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)" role="button" aria-controls="layout-menu" aria-expanded="true">
            <i class="icon-base bx bx-menu icon-md"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <div class="flex-grow-1"></div>
        <ul class="navbar-nav align-items-center gap-2 {{ getDirection() === 'rtl' ? '' : 'flex-row' }}" {{ getDirection() === 'rtl' ? 'style="flex-direction:row-reverse"' : '' }}>
            <!-- Language Switcher -->
            <li class="nav-item navbar-dropdown dropdown-language dropdown">
                <a class="nav-link dropdown-toggle hide-arrow px-3 py-1 rounded-pill border d-flex align-items-center gap-2" href="javascript:void(0);" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <span class="fw-medium">{{ getCurrentLocale() === 'en' ? __('English') : __('Arabic') }}</span>
                    <span class="vr"></span>
                    <i class="bx bx-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item d-flex align-items-center {{ getCurrentLocale() === 'en' ? 'active' : '' }}"
                            href="{{ route('dashboard.language.switch', 'en') }}"
                            style="padding: 0.5rem 1rem; white-space: nowrap;">
                            <i class="bx bx-flag me-2"></i>
                            <span>{{ __('English') }}</span>
                            @if (getCurrentLocale() === 'en')
                                <i class="bx bx-check ms-2"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center {{ getCurrentLocale() === 'ar' ? 'active' : '' }}"
                            href="{{ route('dashboard.language.switch', 'ar') }}"
                            style="padding: 0.5rem 1rem; white-space: nowrap;">
                            <i class="bx bx-flag me-2"></i>
                            <span>{{ __('Arabic') }}</span>
                            @if (getCurrentLocale() === 'ar')
                                <i class="bx bx-check ms-2"></i>
                            @endif
                        </a>
                    </li>
                </ul>
            </li>
            <!--/ Language Switcher -->

            <!-- Theme toggle -->
            <li class="nav-item">
                <a class="nav-link p-2 rounded-circle border d-flex align-items-center justify-content-center" href="javascript:void(0);" id="theme-toggle" role="button" aria-label="Toggle theme">
                    <i class="icon-base bx bx-moon icon-md"></i>
                </a>
            </li>
            <!--/ Theme toggle -->

            <!-- Notifications -->
            @php
                $unreadNotifications = \App\Models\Notification::unread()->orderBy('created_at', 'desc')->limit(10)->get();
                $unreadCount = \App\Models\Notification::unread()->count();
            @endphp
            <li class="nav-item navbar-dropdown dropdown-notifications dropdown">
                <a class="nav-link dropdown-toggle hide-arrow p-2 rounded-circle border d-flex align-items-center justify-content-center position-relative" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="icon-base bx bx-bell icon-md"></i>
                    @if($unreadCount > 0)
                        <span class="badge rounded-pill badge-notifications bg-danger" id="notification-badge">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end py-0" style="width: 350px;">
                    <li class="dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex align-items-center py-3">
                            <h5 class="text-body mb-0 me-auto">{{ __('Notifications') }}</h5>
                            @if($unreadCount > 0)
                                <form action="{{ route('dashboard.notifications.mark-all-read') }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-link text-body p-0 border-0" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Mark all as read') }}">
                                        <i class="bx fs-4 bx-envelope-open"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </li>
                    <li class="dropdown-notifications-list scrollable-container">
                        <ul class="list-group list-group-flush">
                            @if($unreadNotifications->count() > 0)
                                @foreach($unreadNotifications as $notification)
                                    <li class="list-group-item list-group-item-action dropdown-notifications-item {{ !$notification->is_read ? 'bg-light' : '' }}">
                                        <a href="{{ route('dashboard.notifications.show', $notification) }}" class="text-decoration-none text-body">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar">
                                                        <span class="avatar-initial rounded-circle {{ $notification->type === 'contact_form' ? 'bg-label-primary' : 'bg-label-info' }}">
                                                            <i class="bx {{ $notification->type === 'contact_form' ? 'bx-envelope' : 'bx-info-circle' }}"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 {{ !$notification->is_read ? 'fw-bold' : '' }}">{{ $notification->title }}</h6>
                                                    <p class="mb-0 text-muted small">{{ Str::limit($notification->message, 50) }}</p>
                                                    <small class="text-body-secondary">{{ $notification->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li class="list-group-item">
                                    <div class="text-center py-3">
                                        <i class="bx bx-bell-off fs-4 text-muted"></i>
                                        <p class="text-muted mb-0 mt-2">{{ __('No new notifications') }}</p>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </li>
                    <li class="dropdown-menu-footer border-top">
                        <a href="{{ route('dashboard.notifications.index') }}" class="dropdown-item d-flex justify-content-center p-3">
                            {{ __('View all notifications') }}
                        </a>
                    </li>
                </ul>
            </li>
            <!--/ Notifications -->

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow d-flex align-items-center gap-2 px-2" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        <span class="avatar-initial rounded-circle bg-label-primary"
                            style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 600;">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </span>
                    </div>
                    <span class="d-none d-sm-inline fw-medium">{{ auth()->user()->name }}</span>
                    <i class="bx bx-chevron-down"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online">
                                        <span class="avatar-initial rounded-circle bg-label-primary"
                                            style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 600;">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                    <small class="text-body-secondary">{{ auth()->user()->email }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('dashboard.users.profile') }}">
                            <i class="icon-base bx bx-user icon-md me-3"></i><span>{{ __('My Profile') }}</span>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                        <form action="{{ route('dashboard.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="icon-base bx bx-power-off icon-md me-3"></i>
                                <span>{{ __('Log Out') }}</span>
                            </button>
                        </form>

                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>
</nav>
