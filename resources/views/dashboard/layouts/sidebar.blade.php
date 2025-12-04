<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ url('') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <span class="text-primary">
                    @php
                        $sidebarDims = dashboard_logo_dimensions('sidebar');
                    @endphp
                    <img src="{{ dashboard_logo('sidebar') }}" alt="Logo" width="{{ $sidebarDims['width'] }}"
                        height="{{ $sidebarDims['height'] }}">
                </span>
            </span>

        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
        </a>
    </div>

    <div class="menu-divider mt-0"></div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('dashboard.home') ? 'active' : '' }}">
            <a href="{{ route('dashboard.home') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate">{{ __('Dashboard') }}</div>
            </a>
        </li>

        <!-- Content Management Section -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ __('Content Management') }}</span>
        </li>

        <!-- Services -->
        <li class="menu-item {{ request()->routeIs('dashboard.services.*') || request()->routeIs('dashboard.projects.*') || request()->routeIs('dashboard.blogs.*') || request()->routeIs('dashboard.faqs.*') || request()->routeIs('dashboard.service-outputs.*') || request()->routeIs('dashboard.service-methodology.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div class="text-truncate">{{ __('Services') }}</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('dashboard.services.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.services.index') }}" class="menu-link">
                        <div class="text-truncate">{{ __('Services') }}</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.projects.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.projects.index') }}" class="menu-link">
                        <div class="text-truncate">{{ __('Projects') }}</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.service-outputs.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.service-outputs.index') }}" class="menu-link">
                        <div class="text-truncate">{{ __('Service Outputs') }}</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.service-methodology.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.service-methodology.index') }}" class="menu-link">
                        <div class="text-truncate">{{ __('Service Methodology') }}</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Projects -->
        <li class="menu-item {{ request()->routeIs('dashboard.projects.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.projects.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-briefcase"></i>
                <div class="text-truncate">{{ __('Projects') }}</div>
            </a>
        </li>

        <!-- Blogs -->
        <li class="menu-item {{ request()->routeIs('dashboard.blogs.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.blogs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div class="text-truncate">{{ __('Blogs') }}</div>
            </a>
        </li>

        <!-- FAQs -->
        <li class="menu-item {{ request()->routeIs('dashboard.faqs.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.faqs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-help-circle"></i>
                <div class="text-truncate">{{ __('FAQs') }}</div>
            </a>
        </li>

        <!-- Pages -->
        <li class="menu-item {{ request()->routeIs('dashboard.pages.*') || request()->routeIs('dashboard.page-sections.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div class="text-truncate">{{ __('Pages') }}</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('dashboard.pages.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.pages.index') }}" class="menu-link">
                        <div class="text-truncate">{{ __('Pages') }}</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.page-sections.*') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.page-sections.index') }}" class="menu-link">
                        <div class="text-truncate">{{ __('Page Sections') }}</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Partners -->
        @can('master-data.view')
            <li class="menu-item {{ request()->routeIs('dashboard.master-data.*') && request()->route('key') == 'partners' ? 'active' : '' }}">
                <a href="{{ route('dashboard.master-data.index', 'partners') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-group"></i>
                    <div class="text-truncate">{{ __('Partners') }}</div>
                </a>
            </li>
        @endcan

        <!-- System Management Section -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ __('System Management') }}</span>
        </li>

        <!-- Users -->
        @can('users.view')
            <li class="menu-item {{ request()->routeIs('dashboard.users.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div class="text-truncate">{{ __('Users') }}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('dashboard.users.index') ? 'active' : '' }}">
                        <a href="{{ route('dashboard.users.index') }}" class="menu-link">
                            <div class="text-truncate">{{ __('Users') }}</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan

        <!-- Roles & Permissions -->
        @canany(['roles.view', 'permissions.view'])
            <li class="menu-item {{ request()->routeIs('dashboard.roles.*') || request()->routeIs('dashboard.permissions.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-shield"></i>
                    <div class="text-truncate">{{ __('Roles & Permissions') }}</div>
                </a>
                <ul class="menu-sub">
                    @can('roles.view')
                        <li class="menu-item {{ request()->routeIs('dashboard.roles.*') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.roles.index') }}" class="menu-link">
                                <div class="text-truncate">{{ __('Roles') }}</div>
                            </a>
                        </li>
                    @endcan
                    @can('permissions.view')
                        <li class="menu-item {{ request()->routeIs('dashboard.permissions.*') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.permissions.index') }}" class="menu-link">
                                <div class="text-truncate">{{ __('Permissions') }}</div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

        <!-- Monitoring Section -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ __('Monitoring') }}</span>
        </li>

        <!-- Notifications -->
        <li class="menu-item {{ request()->routeIs('dashboard.notifications.*') ? 'active' : '' }}">
            <a href="{{ route('dashboard.notifications.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bell"></i>
                <div class="text-truncate">{{ __('Notifications') }}</div>
                @php
                    $unreadCount = \App\Models\Notification::unread()->count();
                @endphp
                @if ($unreadCount > 0)
                    <span class="badge bg-danger rounded-pill ms-auto">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                @endif
            </a>
        </li>

        <!-- Visitors (Super Admin Only) -->
        @if (auth()->user()->hasRole('super_admin'))
            <li class="menu-item {{ request()->routeIs('dashboard.visitors.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.visitors.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user-check"></i>
                    <div class="text-truncate">{{ __('Visitors') }}</div>
                </a>
            </li>
        @endif

        <!-- Activity Logs (Super Admin Only) -->
        @if (auth()->user()->hasRole('super_admin'))
            <li class="menu-item {{ request()->routeIs('dashboard.activity-logs.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.activity-logs.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-history"></i>
                    <div class="text-truncate">{{ __('Activity Logs') }}</div>
                </a>
            </li>
        @endif

        <!-- Configuration Section -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ __('Configuration') }}</span>
        </li>

        <!-- Social Media (Super Admin Only) -->
        @if (auth()->user()->hasRole('super_admin'))
            <li class="menu-item {{ request()->routeIs('dashboard.social-media.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.social-media.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-share-alt"></i>
                    <div class="text-truncate">{{ __('Social Media') }}</div>
                </a>
            </li>
        @endif

        <!-- Settings (Super Admin Only) -->
        @if (auth()->user()->hasRole('super_admin'))
            <li class="menu-item {{ request()->routeIs('dashboard.settings.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.settings.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-cog"></i>
                    <div class="text-truncate">{{ __('Settings') }}</div>
                </a>
            </li>
        @endif
    </ul>
</aside>
<!-- / Menu -->
