<!doctype html>
<html lang="en" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
@include('admin.partiels.head')


<body class="vertical  light @if (LaravelLocalization::getCurrentLocale() == 'ar') rtl @endif" >

    <div class="wrapper">
        @include('admin.partiels.navbar')
        @if (Auth::user()->role == "admin")
            @include('admin.partiels.sidebar')
        @else 
            @include('cashier.partiels.sidebar')
        @endif

        <main role="main" class="main-content">
            @yield('content')
        </main>
        <!-- main -->
    </div> <!-- .wrapper -->
    @include('admin.partiels.scripts')
    @include('admin.partiels.notiftication')
    @stack('scripts')

</body>

</html>
