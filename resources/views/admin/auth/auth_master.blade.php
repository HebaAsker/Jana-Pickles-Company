<!doctype html>
<html lang="en">
@php
    $dir = LaravelLocalization::getCurrentLocale() == 'ar' ? 'admin-rtl' : 'admin';
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="favicon.ico">
    <title>{{ __('keywords.dashboard') }} - @yield('title')</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/{{ $dir }}/css/simplebar.css">
    <!-- Fonts CSS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/{{ $dir }}/css/feather.css">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/{{ $dir }}/css/daterangepicker.css">
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/{{ $dir }}/css/app-dark.css" id="darkTheme" >
    <style type="text/css">
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body class="light @if (LaravelLocalization::getCurrentLocale() == 'ar') rtl @endif ">
    <nav class="topnav navbar navbar-light fixed-top">
        <ul class="nav">
            <li class="nav-item">
                @include('admin.partiels.lang')
            </li>
        </ul>
    </nav>
    @yield('content')
    <script src="{{ asset('assets') }}/{{ $dir }}/js/jquery.min.js"></script>
    <script src="{{ asset('assets') }}/{{ $dir }}/js/popper.min.js"></script>
    <script src="{{ asset('assets') }}/{{ $dir }}/js/moment.min.js"></script>
    <script src="{{ asset('assets') }}/{{ $dir }}/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets') }}/{{ $dir }}/js/simplebar.min.js"></script>
    <script src='{{ asset('assets') }}/{{ $dir }}/js/daterangepicker.js'></script>
    <script src='{{ asset('assets') }}/{{ $dir }}/js/jquery.stickOnScroll.js'></script>
    <script src="{{ asset('assets') }}/{{ $dir }}/js/tinycolor-min.js"></script>
    <script src="{{ asset('assets') }}/{{ $dir }}/js/config.js"></script>
    <script src="{{ asset('assets') }}/{{ $dir }}/js/apps.js"></script>
</body>
</html>
