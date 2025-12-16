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
                       @if($admin_nav)
                       @foreach($admin_nav as $item)
                       @if(array_key_exists('add', $item['actions']))
                       <li class="nav-item dropdown @if (Request::is('admin/'.strtolower($item['name']).'/create*') || Request::is('admin/'.strtolower($item['name']))) active @endif">
                           <a class="nav-link dropdown-toggle" href="#" id="navbar{{ $item['name'] }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                               <i class="{{$item['icon']}}"></i>
                               {{$item['name']}}
                           </a>
                           <ul class="dropdown-menu" aria-labelledby="navbar{{ $item['name'] }}">
                               <li @if (Request::is('admin/'.strtolower($item['name']).'/create*')) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['add']) }}">Add</a>
                               </li>
                               <li @if (Request::is('admin/'.strtolower($item['name']))) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['view']) }}">View</a>
                               </li>
                           </ul>
                       </li>
                       @elseif(array_key_exists('room_booking', $item['actions']) || array_key_exists('event_booking', $item['actions']))
                       <li class="nav-item dropdown @if (Request::is('admin/'.strtolower($item['name']).'/*')) active @endif">
                           <a class="nav-link dropdown-toggle" href="#" id="navbar{{ $item['name'] }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                               <i class="{{$item['icon']}}"></i>
                               {{$item['name']}}
                           </a>
                           <ul class="dropdown-menu" aria-labelledby="navbar{{ $item['name'] }}">
                               <li @if (Request::is('admin/'.strtolower($item['name']).'/room_booking')) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['room_booking']) }}">Room Bookings</a>
                               </li>
                               <li @if (Request::is('admin/'.strtolower($item['name']).'/event_booking')) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['event_booking']) }}">Event Bookings</a>
                               </li>
                           </ul>
                       </li>

                       @elseif(array_key_exists('linen', $item['actions']) || array_key_exists('store_item', $item['actions']) || array_key_exists('restaurant_item', $item['actions']))
                       <li class="nav-item dropdown @if (Request::is('admin/'.strtolower($item['name']).'/*')) active @endif">
                           <a class="nav-link dropdown-toggle" href="#" id="navbar{{ $item['name'] }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                               <i class="{{$item['icon']}}"></i>
                               {{$item['name']}}
                           </a>
                           <ul class="dropdown-menu" aria-labelledby="navbar{{ $item['name'] }}">
                               <li @if (Request::is('admin/'.strtolower($item['name']).'/linen')) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['linen']) }}">Linen</a>
                               </li>
                               <li @if (Request::is('admin/'.strtolower($item['name']).'/store_item')) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['store_item']) }}">Store Item</a>
                               </li>
                               <li @if (Request::is('admin/'.strtolower($item['name']).'/restaurant_item')) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['restaurant_item']) }}">Restaurant Item</a>
                               </li>
                           </ul>
                       </li>

                       @elseif(array_key_exists('company_settings', $item['actions']) || array_key_exists('cancellation_policy', $item['actions']))
                       <li class="nav-item dropdown @if (Request::is('admin/'.strtolower($item['name']).'/*')) active @endif">
                           <a class="nav-link dropdown-toggle" href="#" id="navbar{{ $item['name'] }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                               <i class="{{$item['icon']}}"></i>
                               {{$item['name']}}
                           </a>
                           <ul class="dropdown-menu" aria-labelledby="navbar{{ $item['name'] }}">
                               <li @if (Request::is('admin/'.strtolower($item['name']).'/settings')) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['company_settings']) }}">Company Settings</a>
                               </li>
                               <li @if (Request::is('admin/'.strtolower($item['name']).'/cancellation_policy')) class="active" @endif>
                                   <a class="dropdown-item" href="{{ url($item['actions']['cancellation_policy']) }}">Cancellation Policy</a>
                               </li>
                           </ul>
                       </li>

                       @else
                     
                       <li class="nav-item @if (Request::is('admin/'.strtolower($item['name']).'/*')) active @endif">
                           <a class="nav-link" href="{{ url($item['actions']['view']) }}">
                               <i class="{{$item['icon']}}"></i>
                               {{$item['name']}}
                           </a>
                       </li>
                       @endif
                       @endforeach
                       @else
                       @endif

                   </ul>
               </div>
           </nav>
       </div>
   </div>