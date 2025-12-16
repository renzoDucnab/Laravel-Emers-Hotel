<!Doctype html>
<html lang="{{ config('app.locale') }}" data-layout="horizontal">

<head>
    <meta charset="utf-8" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/brand/logo/logohere.webp') }}" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Dashboard')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="viewport" content="width=device-width" />

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Color modes -->
    <script src="{{asset('assets/js/vendors/color-modes.js') }}"></script>

    <!-- Libs CSS -->
    <link href="{{asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{asset('assets/libs/%40mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet" />
    <link href="{{asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />
    <link href="{{asset('assets/libs/datatables/dataTables.dataTables.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/theme.min.css') }}">

    <style>
        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-17px);
            }

            60% {
                transform: translateY(-15px);
            }
        }

        .animate__infinite {
            animation: bounce 2s infinite;
        }
    </style>

</head>

<body>
    @if(Auth::check() && Auth::user()->role === 'employee')
    @include('employee.components.header')
    @include('employee.components.navbar')
    @else
    @include('user.components.header')
    @include('user.components.navbar')
    @endif

    <main id="main-wrapper" class="main-wrapper">
        <div id="app-content">
            <div class="app-content-area pt-0 ">
                <div class="bg-primary pt-12 pb-21 "></div>
                <div class="container-fluid mt-n22 ">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    <script src="{{asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{asset('assets/libs/datatables/dataTables.min.js') }}"></script>
    <script src="{{asset('assets/libs/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{asset('assets/libs/moment/moment.min.js') }}"></script>
    <script src="{{asset('assets/libs/swal2/sweetalert2.js') }}"></script>
    <script src="{{asset('assets/libs/feather-icons/dist/feather.min.js') }}"></script>
    <script src="{{asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>


    <!-- Theme JS -->
    <script src="{{asset('assets/js/theme.min.js') }}"></script>

    <script src="{{asset('assets/libs/jsvectormap/dist/js/jsvectormap.min.js') }}"></script>
    <script src="{{asset('assets/libs/jsvectormap/dist/maps/world.js') }}"></script>
    <script src="{{asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{asset('assets/js/vendors/chart.js') }}"></script>

    @stack('scripts')

    @if(count($errors) > 0)
    @foreach($errors->all() as $error)
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ $error }}',
            position: 'center',
            timer: 3000,
            showConfirmButton: false,
            toast: true
        });
    </script>
    @endforeach
    @endif

    @if(Session::has('flash_message'))
    <script>
        const title_msg = "{{ Session::get('flash_title') }}";
        const body_msg = "{{ Session::get('flash_message') }}";

        Swal.fire({
            icon: 'success',
            title: title_msg,
            text: body_msg,
            position: 'center',
            timer: 3000,
            showConfirmButton: false,
            toast: true
        });
    </script>
    @endif

</body>

</html>