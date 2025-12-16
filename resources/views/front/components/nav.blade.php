<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light {{ Request::is('login') || Request::is('register') ||  Route::is('password.request') || Route::is('password.reset') ? 'd-none' : ''}}" id="ftco-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
        <img src="{{ asset(config('app.logo')) }}" alt="Image" width="100" />
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="oi oi-menu"></span> Menu
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="ftco-nav">
            <ul class="navbar-nav">
                <li class="nav-item {{ Request::path() == '/' ? 'active' : '' }}"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
                <li class="nav-item {{ Request::path() == 'room_type' ? 'active' : '' }}"><a href="{{ url('/room_type') }}#navigateroom" class="nav-link">Our Rooms</a></li>
                <li class="nav-item {{ Request::path() == 'food' ? 'active' : '' }}"><a href="{{ url('/food') }}" class="nav-link">Restaurant</a></li>
                <li class="nav-item {{ Request::path() == 'event' ? 'active' : '' }}"><a href="{{ url('/event') }}" class="nav-link">Events</a></li>
                @if(count(\App\Model\Page::where('status', true)->get()) > 0)
                <li class="nav-item {{ Request::path() == 'about' ? 'active' : '' }}"><a href="{{ url('/about') }}" class="nav-link">About Us</a></li>
                @endif
                <li class="nav-item {{ Request::path() == 'contact' ? 'active' : '' }}"><a href="{{ url('/contact') }}" class="nav-link">Contact</a></li>
            </ul>
            <ul class="navbar-nav ml-auto">
                @guest
                <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Login</a></li>
                <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Register</a></li>
                @else
                <li class="nav-item dropdown">
                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{ Auth::user()->first_name }} {{ Auth::user()->last_name }} <span class="caret"></span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown" style="font-size:12px;">

                        @if(Auth::user()->role == "admin")
                        <a class='dropdown-item' href="{{ url('/admin') }}">Admin Panel</a>
                        @endif

                        @if(Auth::user()->role == "user")
                        <a class='dropdown-item' href='{{ url('/user-dashboard') }}'>User Dashboard</a>

                        <a href="{{ url('/dashboard/room/booking') }}" class='dropdown-item'> My Room Bookings</a>

                        <a href="{{ url('/dashboard/event/booking') }}" class='dropdown-item'>My Event Bookings</a>
                        @endif

                        @if(Auth::user()->role == "employee")
                        <a class='dropdown-item' href='{{ url('/employee-dashboard') }}'>Employee Dashboard</a>
                        @endif

                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                     document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
<!-- END nav -->