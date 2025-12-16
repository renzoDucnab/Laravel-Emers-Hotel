<!-- navbar horizontal -->
<!-- navbar -->
<div class="navbar-horizontal nav-dashboard">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg navbar-default navbar-dropdown p-0 py-lg-2">
            <div class="d-flex d-lg-block justify-content-between align-items-center w-100 w-lg-0 py-2 px-4 px-md-2 px-lg-0">
                <span class="d-lg-none">Menu</span>
                <!-- Button -->
                <button class="navbar-toggler collapsed ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-default" aria-controls="navbar-default" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="icon-bar top-bar mt-0"></span>
                    <span class="icon-bar middle-bar"></span>
                    <span class="icon-bar bottom-bar"></span>
                </button>
            </div>
            <!-- Collapse -->
            <div class="collapse navbar-collapse px-6 px-lg-0" id="navbar-default">

                <ul class="navbar-nav">

                   <li class="nav-item">
                        <a class="nav-link" href="{{ url('/employee-dashboard') }}">
                            <span style="position:relative;top:1.2px;">Attendance</span></a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbar" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti-control-forward"></i>
                            Hote Booking
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbar">
                            <li>
                                <a class="dropdown-item" href="{{ url('/employee-dashboard/room_booking') }}">Room Booking</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/employee-dashboard/event_booking') }}">Event Booking</a>
                            </li>
                        </ul>
                    </li>
                
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/employee-dashboard/store-counter') }}">
                            <span style="position:relative;top:1.2px;">Store</span></a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/employee-dashboard/payments') }}">
                            <span style="position:relative;top:1.2px;">Room Payments</span></a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbar" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti-control-forward"></i>
                            Inventory
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbar">
                            <li>
                                <a class="dropdown-item" href="{{ url('/employee-dashboard/linen') }}">Linen</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/employee-dashboard/store_item') }}">Store Item</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/employee-dashboard/restaurant_item') }}">Restaurant Item</a>
                            </li>
                        </ul>
                    </li>


                </ul>

            </div>
        </nav>
    </div>
</div>