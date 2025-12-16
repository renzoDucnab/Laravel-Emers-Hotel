<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>
    <title>{{ config('app.name', "Emer's Hotel") }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,600,700&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('assets/front/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset('assets/front/css/animate.css') }}">

    <link rel="stylesheet" href="{{asset('assets/front/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{asset('assets/front/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{asset('assets/front/css/magnific-popup.css') }}">

    <link rel="stylesheet" href="{{asset('assets/front/css/aos.css') }}">

    <link rel="stylesheet" href="{{asset('assets/front/css/ionicons.min.css') }}">

    <link rel="stylesheet" href="{{asset('assets/front/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{asset('assets/front/css/jquery.timepicker.css') }}">


    <link rel="stylesheet" href="{{asset('assets/front/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{asset('assets/front/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{asset('assets/front/css/style.css') }}">
    @if (Request::is('login') || Request::is('register') || Route::is('password.request') || Route::is('password.reset') )
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/logins/login-9/assets/css/login-9.css">
    @endif
</head>

<body class="{{ Request::is('login') || Request::is('register') ||  Route::is('password.request') || Route::is('password.reset') ? 'bg-primary' : ''}}">
    @include('front.components.nav')

    @yield('content')

    @include('front.components.footer')

    @include('front.components.loader')

    <script src="{{asset('assets/front/js/jquery.min.js') }}"></script>
    <script src="{{asset('assets/front/js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{asset('assets/libs/swal2/sweetalert2.js') }}"></script>
    <script src="{{asset('assets/front/js/popper.min.js') }}"></script>
    <script src="{{asset('assets/front/js/bootstrap.min.js') }}"></script>
    <script src="{{asset('assets/front/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{asset('assets/front/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{asset('assets/front/js/jquery.stellar.min.js') }}"></script>
    <script src="{{asset('assets/front/js/owl.carousel.min.js') }}"></script>
    <script src="{{asset('assets/front/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{asset('assets/front/js/aos.js') }}"></script>
    <script src="{{asset('assets/front/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{asset('assets/front/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{asset('assets/front/js/scrollax.min.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&amp;sensor=false"></script>
    <script src="{{asset('assets/front/js/google-map.js') }}"></script>
    <script src="{{asset('assets/front/js/main.js') }}"></script>

    @stack('scripts')
</body>

</html>