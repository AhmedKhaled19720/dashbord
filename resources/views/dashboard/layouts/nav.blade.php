<nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0">
        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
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
                <ul class="dropdown-menu dropdown-menu-end" style="min-width: auto; width: auto;">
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
            <li class="nav-item navbar-dropdown dropdown-notifications dropdown">
                <a class="nav-link dropdown-toggle hide-arrow p-2 rounded-circle border d-flex align-items-center justify-content-center position-relative" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="icon-base bx bx-bell icon-md"></i>
                    <span class="badge rounded-pill badge-notifications bg-danger">5</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end py-0" style="width: 25rem;">
                    <li class="dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex align-items-center py-3">
                            <h5 class="text-body mb-0 me-auto">{{ __('Notifications') }}</h5>
                            <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Mark all as read') }}">
                                <i class="bx fs-4 bx-envelope-open"></i>
                            </a>
                        </div>
                    </li>
                    <li class="dropdown-notifications-list scrollable-container">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-primary">
                                                <i class="bx bx-user"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ __('New User Registered') }}</h6>
                                        <p class="mb-0">{{ __('A new user has registered in the system') }}</p>
                                        <small class="text-body-secondary">{{ __('2 minutes ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-archive">
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive-icon">
                                            <i class="bx bx-x"></i>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-success">
                                                <i class="bx bx-check-circle"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ __('Order Completed') }}</h6>
                                        <p class="mb-0">{{ __('Your order #12345 has been completed') }}</p>
                                        <small class="text-body-secondary">{{ __('5 minutes ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-archive">
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive-icon">
                                            <i class="bx bx-x"></i>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-warning">
                                                <i class="bx bx-error"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ __('System Alert') }}</h6>
                                        <p class="mb-0">{{ __('High CPU usage detected on server') }}</p>
                                        <small class="text-body-secondary">{{ __('10 minutes ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-archive">
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive-icon">
                                            <i class="bx bx-x"></i>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-info">
                                                <i class="bx bx-info-circle"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ __('New Message') }}</h6>
                                        <p class="mb-0">{{ __('You have received a new message from John Doe') }}</p>
                                        <small class="text-body-secondary">{{ __('1 hour ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-archive">
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive-icon">
                                            <i class="bx bx-x"></i>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-danger">
                                                <i class="bx bx-error-circle"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ __('Payment Failed') }}</h6>
                                        <p class="mb-0">{{ __('Payment for invoice #67890 has failed') }}</p>
                                        <small class="text-body-secondary">{{ __('2 hours ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-archive">
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive-icon">
                                            <i class="bx bx-x"></i>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown-menu-footer border-top">
                        <a href="javascript:void(0)" class="dropdown-item d-flex justify-content-center p-3">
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
                            <i class="icon-base bx bx-user icon-md me-3"></i><span>My Profile</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="icon-base bx bx-cog icon-md me-3"></i><span>Settings</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <span class="d-flex align-items-center align-middle">
                                <i class="flex-shrink-0 icon-base bx bx-credit-card icon-md me-3"></i><span
                                    class="flex-grow-1 align-middle">Billing Plan</span>
                                <span class="flex-shrink-0 badge rounded-pill bg-danger">4</span>
                            </span>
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
                                <span>Log Out</span>
                            </button>
                        </form>

                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>
</nav>
