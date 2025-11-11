<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ url('') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <span class="text-primary">
                    @php
                        $sidebarDims = dashboard_logo_dimensions('sidebar');
                    @endphp
                    <img src="{{ dashboard_logo('sidebar') }}" alt="Logo" width="{{ $sidebarDims['width'] }}" height="{{ $sidebarDims['height'] }}">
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
        <li class="menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <a href="{{ route('dashboard.home') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate">{{ __('Dashboard') }}</div>
            </a>
        </li>
        <!-- Users -->
        @can('users.view')
            <li class="menu-item {{ request()->routeIs('users.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div class="text-truncate">{{ __('Users') }}</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
                        <a href="{{ route('dashboard.users.index') }}" class="menu-link">
                            <div class="text-truncate">{{ __('Users') }}</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan
        <!-- Roles & Permissions -->
        @canany(['roles.view', 'permissions.view'])
            <li
                class="menu-item {{ request()->routeIs('roles.*') || request()->routeIs('permissions.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-shield"></i>
                    <div class="text-truncate">{{ __('Roles & Permissions') }}</div>
                </a>
                <ul class="menu-sub">
                    @can('roles.view')
                        <li class="menu-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.roles.index') }}" class="menu-link">
                                <div class="text-truncate">{{ __('Roles') }}</div>
                            </a>
                        </li>
                    @endcan
                    @can('permissions.view')
                        <li class="menu-item {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.permissions.index') }}" class="menu-link">
                                <div class="text-truncate">{{ __('Permissions') }}</div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany
        <!-- Settings (Super Admin Only) -->
        @if(auth()->user()->hasRole('super_admin'))
            <li class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <a href="{{ route('dashboard.settings.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-cog"></i>
                    <div class="text-truncate">{{ __('Settings') }}</div>
                </a>
            </li>
        @endif
    </ul>
</aside>
<!-- / Menu -->
