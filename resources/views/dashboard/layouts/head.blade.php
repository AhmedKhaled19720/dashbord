<meta charset="utf-8" />
<meta
  name="viewport"
  content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>Demo: Dashboard - Analytics | Sneat - Bootstrap Dashboard FREE</title>

<meta name="description" content="" />

<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
  href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
  rel="stylesheet" />
@if(isRTL())
<link
  href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700&display=swap"
  rel="stylesheet" />
@endif

<link rel="stylesheet" href="{{asset('vendor/fonts/iconify-icons.css')}}" />

<!-- Core CSS -->
<!-- build:css assets/vendor/css/theme.css  -->

<link rel="stylesheet" href="{{asset('vendor/css/core.css')}}" />
<link rel="stylesheet" href="{{asset('css/demo.css')}}" />
<link rel="stylesheet" href="{{asset('css/dark-theme.css')}}" />
<link rel="stylesheet" href="{{asset('css/notifications.css')}}" />
@if(isRTL())
<link rel="stylesheet" href="{{asset('css/rtl.css')}}" />
@endif

<!-- Vendors CSS -->

<link rel="stylesheet" href="{{asset('vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />

<!-- endbuild -->

<link rel="stylesheet" href="{{asset('vendor/libs/apex-charts/apex-charts.css')}}" />

<!-- Page CSS -->

<!-- Helpers -->
<script src="{{asset('vendor/js/helpers.js')}}"></script>
<!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

<!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->

<script src="{{asset('js/config.js')}}"></script>

@stack('styles')
