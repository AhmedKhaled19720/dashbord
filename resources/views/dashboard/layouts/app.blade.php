<!doctype html>

<html lang="{{ getCurrentLocale() }}" dir="{{ getDirection() }}" class="layout-menu-fixed layout-compact" data-template="vertical-menu-template-free">

<head>
    @include('dashboard.layouts.head')
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar layout-without-menu">
        <div class="layout-container">
            <!-- Layout page -->
            <div class="layout-page">
                <!-- Navbar -->
                @include('dashboard.layouts.nav')
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('breadcrumb')
                        @yield('content')
                    </div>
                    @include('dashboard.layouts.footer')

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>
    </div>
    <!-- / Layout wrapper -->



    @include('dashboard.layouts.scripts')

</body>

</html>
