@extends('layouts.front')

@section('content')
<div class="hero-wrap" style="background-image: url('{{ asset('assets/front/images/bg_3.jpg') }}');">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text d-flex align-itemd-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center d-flex align-items-end justify-content-center">
                <div class="text">
                    <p class="breadcrumbs mb-2"><span class="mr-2"><a href="{{ url('/') }}">Home</a></span> <span>Events</span></p>
                    <h1 class="mb-4 bread">EmersHotel Events</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section ftco-degree-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 ftco-animate">

                <h1 class="mb-0">Upcoming Events</h1>
                <p class="mb-5">All future events being hosted in our hotel</p>

                @php
                $upcomingEvents = $events->filter(function ($event) {
                return $event->date >= today()->format('Y-m-d');
                });
                @endphp

                <table>
                    @if($upcomingEvents->isEmpty())
                    <tr>
                        <td colspan="2">
                            <p>No upcoming events</p>
                        </td>
                    </tr>
                    @else
                    @foreach($upcomingEvents as $event)
                    {!! Form::open(array('url' => 'event/'.$event->id.'/book', 'class' => 'col s12')) !!}
                    {{ Form::hidden('_method', 'POST') }}
                    @csrf
                    <!--EVENT-->
                    <tr>
                        <td colspan="2"><img src="{{ ('storage/events/'. $event->image) }}" alt="" class="img-fluid w-100" /></td>
                    </tr>
                    <tr>
                        <td class="p-1">
                            <h3>{{ $event->name }}</h3>
                            <p>{{ $event->description }}</p>
                            <p>Event Price: {{ $event->price }}</p>
                        </td>
                        <td class="p-0 text-right">
                            <div class="form-group">
                                <label>Number of tickets</label>
                                <input style="margin-bottom: 10px; height: 40px;" type="text" name="number_of_tickets">
                                @if ($errors->has('number_of_tickets'))
                                <div class="col-md-12 alert alert-danger">
                                    <strong>Sorry!</strong> {{ $errors->first('number_of_tickets') }}
                                </div>
                                @endif
                            </div>
                            <input id="register-button" type="submit" value="Register" class="waves-effect waves-light event-regi">
                        </td>
                    </tr>
                    <!--END EVENT-->
                    {!! Form::close() !!}
                    @endforeach
                    @endif
                </table>
                

            </div> <!-- .col-md-8 -->
            <div class="col-lg-4 sidebar ftco-animate pl-md-5">
                <div class="sidebar-box ftco-animate">
                    <div class="categories">
                        <h3 class="mb-0">Past Events</h3>
                        <small class="mb-3">All past events hosted in our hotel</small>
                        <div class="mt-2 mb-3"></div>
                        @foreach($events as $event)
                        @continue($event->date > today()->format('Y-m-d') || $event->date == today()->format('Y-m-d'))


                        <li>
                        <a href="#"><small><b class="text-dark">{{ $event->name }}</b>
                         <br><br>
                        <img src="{{ ('storage/events/'. $event->image) }}" alt="" style="height: 50px;width:50px;" />
                         <br>
                         {{ $event->description }}
                        </small> <span><small>Price: {{ $event->price }}</small></span></a></li>

                
                        @endforeach

                      
                    </div>
                </div>
            </div>

        </div>
    </div>
</section> <!-- .section -->
@endsection